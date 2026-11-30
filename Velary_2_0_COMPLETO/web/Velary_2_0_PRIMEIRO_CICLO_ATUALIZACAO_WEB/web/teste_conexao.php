<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/app.php';
header('Content-Type: text/html; charset=utf-8');

$checks = [];
$add = static function (string $label, bool $ok, string $detail = '') use (&$checks): void {
    $checks[] = ['label' => $label, 'ok' => $ok, 'detail' => $detail];
};

$add('Extensão PDO MySQL habilitada no PHP do XAMPP', extension_loaded('pdo_mysql'), extension_loaded('pdo_mysql') ? '' : 'No XAMPP, habilite pdo_mysql no php.ini e reinicie o Apache.');

try {
    $pdo = velaryPdo();
    $schema = (string) $pdo->query('SELECT DATABASE()')->fetchColumn();
    $version = (string) $pdo->query('SELECT VERSION()')->fetchColumn();
    $add('Conexão PHP/PDO com MySQL', true, 'Servidor: ' . $version);
    $add('Banco selecionado: velary', strcasecmp($schema, 'velary') === 0, 'Banco atual: ' . $schema);

    foreach (['usuario', 'perfil_saude', 'ciclo_menstrual', 'sintomas', 'humor', 'diario_emocional'] as $table) {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?');
        $stmt->execute([$table]);
        $add('Tabela ' . $table, (int) $stmt->fetchColumn() === 1);
    }

    foreach (['ciclo_menstrual', 'sintomas', 'humor', 'diario_emocional'] as $table) {
        $add($table . '.Chave (vínculo da conta)', hasColumn($pdo, $table, 'Chave'), 'Cada registro deve guardar o identificador da usuária.');
    }
    $phaseReady = hasColumn($pdo, 'perfil_saude', 'fase_vida');
    $add('perfil_saude.fase_vida (acesso por fase de vida)', $phaseReady, $phaseReady ? '' : 'Execute database/00_PREPARAR_BANCO_VELARY_2_0.sql uma vez no Workbench, no schema velary.');

    foreach (['velary_gestacao', 'velary_parceria', 'velary_consulta_agendada'] as $table) {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?');
        $stmt->execute([$table]);
        $add('Tabela ' . $table . ' (módulos 2.0)', (int) $stmt->fetchColumn() === 1, 'Criada pela migração database/00_PREPARAR_BANCO_VELARY_2_0.sql.');
    }

    $usuarios = (int) $pdo->query('SELECT COUNT(*) FROM usuario')->fetchColumn();
    $add('Tabela de contas acessível', true, 'Contas cadastradas: ' . $usuarios . '. Nenhum e-mail ou hash é exibido aqui.');
} catch (Throwable $e) {
    error_log('[Velary diagnóstico] ' . $e->getMessage());
    http_response_code(500);
    $add('Conexão com o banco', false, 'Confira config/database.local.php, serviço MySQL80 e extensão pdo_mysql. O detalhe técnico foi registrado no log do servidor.');
}

$passed = count(array_filter($checks, static fn(array $item): bool => $item['ok']));
$total = count($checks);
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Diagnóstico técnico | Velary</title>
<style>:root{--pink:#a92059;--pale:#fff0f6;--ink:#30232a;--muted:#75656d;--line:#eadde3}*{box-sizing:border-box}body{margin:0;padding:28px 16px;background:#fff9fb;color:var(--ink);font:16px/1.5 Arial,sans-serif}main{max-width:800px;margin:auto;background:#fff;border:1px solid var(--line);border-radius:18px;padding:26px;box-shadow:0 12px 36px #5d20300d}h1{margin:0;color:var(--pink);font-family:Georgia,serif}.summary{background:var(--pale);border-radius:12px;padding:14px;margin:20px 0}ul{list-style:none;padding:0;margin:0}li{display:flex;gap:12px;padding:12px 0;border-bottom:1px solid var(--line)}.status{font-weight:bold;min-width:30px}.ok{color:#18794e}.fail{color:#b42318}.detail{display:block;color:var(--muted);font-size:13px;margin-top:3px}a{color:var(--pink);font-weight:bold;text-decoration:none}footer{margin-top:22px;display:flex;gap:18px;flex-wrap:wrap}</style></head>
<body><main><h1>Velary · Diagnóstico técnico</h1><p style="color:var(--muted)">Verificação local do PHP, PDO e estrutura do MySQL.</p><div class="summary"><strong><?= $passed ?> de <?= $total ?> verificações aprovadas</strong></div><ul><?php foreach($checks as $item): ?><li><span class="status <?= $item['ok'] ? 'ok' : 'fail' ?>"><?= $item['ok'] ? 'OK' : '!' ?></span><span><?= h($item['label']) ?><?php if($item['detail'] !== ''): ?><span class="detail"><?= h($item['detail']) ?></span><?php endif; ?></span></li><?php endforeach; ?></ul><footer><a href="cadastro.php?criar=1">Abrir cadastro de teste</a><a href="index.php">Voltar ao Velary</a></footer></main></body></html>
