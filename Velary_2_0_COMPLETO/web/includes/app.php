<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('VELARYSESSID');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: SAMEORIGIN');
header('Permissions-Policy: geolocation=(self)');

function h(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function textLength(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

function csrfToken(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return (string) $_SESSION['_csrf'];
}

function csrfField(): string
{
    return '<input type="hidden" name="_csrf" value="' . h(csrfToken()) . '">';
}

function verifyCsrf(): void
{
    $sent = (string) ($_POST['_csrf'] ?? '');
    $known = (string) ($_SESSION['_csrf'] ?? '');
    if ($sent === '' || $known === '' || !hash_equals($known, $sent)) {
        http_response_code(419);
        exit('Sua sessão expirou. Atualize a página e tente novamente.');
    }
}

function redirectTo(string $url): never
{
    header('Location: ' . $url, true, 303);
    exit;
}

function flash(string $message, string $type = 'success'): void
{
    $_SESSION['_flash'] = ['message' => $message, 'type' => $type];
}

function takeFlash(): ?array
{
    $value = $_SESSION['_flash'] ?? null;
    unset($_SESSION['_flash']);
    return is_array($value) ? $value : null;
}

function hasColumn(PDO $pdo, string $table, string $column): bool
{
    $allowedTables = [
        'usuario', 'perfil_saude', 'ciclo_menstrual', 'sintomas', 'humor', 'diario_emocional',
    ];
    if (!in_array($table, $allowedTables, true)) {
        throw new InvalidArgumentException('Tabela não permitida na verificação de estrutura.');
    }
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?'
    );
    $stmt->execute([$table, $column]);
    return (int) $stmt->fetchColumn() === 1;
}

function requireOwnershipMigration(PDO $pdo): void
{
    foreach (['ciclo_menstrual', 'sintomas', 'humor', 'diario_emocional'] as $table) {
        if (!hasColumn($pdo, $table, 'Chave')) {
            throw new RuntimeException(
                'O banco ainda não está preparado para separar os registros por usuária. ' .
                'A coluna Chave está ausente em ' . $table . '. Revise a migração de vínculo antes de cadastrar.'
            );
        }
    }
}

function requirePhaseMigration(PDO $pdo): void
{
    if (!hasColumn($pdo, 'perfil_saude', 'fase_vida')) {
        throw new RuntimeException(
            'Falta preparar a fase de vida no perfil. No pacote Velary 2.0, abra database/00_PREPARAR_BANCO_VELARY_2_0.sql, ' .
            'selecione o banco velary no Workbench e execute esse script aditivo. Ele não apaga dados.'
        );
    }
}

function phaseOptions(): array
{
    return [
        'primeira_menstruacao' => 'Primeira menstruação',
        'ciclo' => 'Ciclo menstrual e autocuidado',
        'saude_integral' => 'Saúde feminina e prevenção',
        'tentantes' => 'Tentantes e fertilidade',
        'gestacao' => 'Gestação',
        'menopausa' => 'Climatério e menopausa',
        'maturidade' => 'Maturidade e bem-estar',
    ];
}

function normalizePhase(string $phase): string
{
    return array_key_exists($phase, phaseOptions()) ? $phase : 'ciclo';
}

function currentUser(PDO $pdo): ?array
{
    $id = filter_var($_SESSION['usuario_id'] ?? null, FILTER_VALIDATE_INT);
    if (!$id) {
        return null;
    }

    $phaseField = hasColumn($pdo, 'perfil_saude', 'fase_vida')
        ? 'p.fase_vida'
        : "'ciclo' AS fase_vida";

    $stmt = $pdo->prepare(
        'SELECT u.Chave, u.Nome, u.email, u.Data_nascimento, u.foto_perfil,
                u.idperfil_saude, p.altura, p.peso, p.IMC, p.observacao, ' . $phaseField . '
         FROM usuario u
         LEFT JOIN perfil_saude p ON p.id_perfil = u.idperfil_saude
         WHERE u.Chave = :id LIMIT 1'
    );
    $stmt->execute(['id' => $id]);
    $user = $stmt->fetch();
    if (!$user) {
        unset($_SESSION['usuario_id']);
        return null;
    }
    $user['fase_vida'] = normalizePhase((string) ($user['fase_vida'] ?? 'ciclo'));
    return $user;
}

function requireLogin(PDO $pdo): array
{
    $user = currentUser($pdo);
    if (!$user) {
        redirectTo('cadastro.php?login=1');
    }
    return $user;
}

function isFirstMenstruation(?array $user): bool
{
    return ($user['fase_vida'] ?? '') === 'primeira_menstruacao';
}

function requirePhase(PDO $pdo, string $phase, string $label): array
{
    $user = requireLogin($pdo);
    if (($user['fase_vida'] ?? '') !== $phase) {
        flash('Para acessar o acompanhamento de ' . $label . ', atualize sua fase de vida em Meu perfil. Você pode voltar a qualquer momento.');
        redirectTo('perfil.php');
    }
    return $user;
}

/**
 * Conteúdos especializados exigem conta e são bloqueados para o perfil Primeira menstruação.
 * Artigos gerais, vídeos educativos de menarca, acompanhamento básico e serviços de saúde continuam liberados.
 */
function enforcePhaseAccess(string $slug): void
{
    $restricted = [
        'endometriose', 'sop', 'tentantes', 'gestacao', 'menopausa', 'maturidade', 'premium', 'vida-sexual',
    ];
    if (!in_array($slug, $restricted, true)) {
        return;
    }

    $pdo = velaryPdo();
    $user = requireLogin($pdo);
    if (isFirstMenstruation($user)) {
        flash('Este conteúdo especializado não faz parte do seu espaço atual. Você continua com acesso aos artigos, vídeos educativos e serviços de saúde.');
        redirectTo('temas.php?restrito=1');
    }
}

function contentViewer(): ?array
{
    if (empty($_SESSION['usuario_id'])) {
        return null;
    }
    try {
        return currentUser(velaryPdo());
    } catch (Throwable $e) {
        error_log('[Velary conteúdo] ' . $e->getMessage());
        return null;
    }
}

function validDateOrNull(string $value): ?string
{
    if ($value === '') return null;
    $date = DateTime::createFromFormat('!Y-m-d', $value);
    return $date && $date->format('Y-m-d') === $value ? $value : null;
}
