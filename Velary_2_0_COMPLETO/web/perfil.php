<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/app.php';

$pdo = velaryPdo();
$user = requireLogin($pdo);
$erro = '';
$flash = takeFlash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $acao = (string) ($_POST['acao'] ?? 'atualizar_perfil');
    try {
        if ($acao === 'alterar_senha') {
            $atual = (string) ($_POST['senha_atual'] ?? '');
            $nova = (string) ($_POST['senha_nova'] ?? '');
            $confirmar = (string) ($_POST['senha_confirmar'] ?? '');
            $stmt = $pdo->prepare('SELECT senha FROM usuario WHERE Chave = ? LIMIT 1');
            $stmt->execute([(int) $user['Chave']]);
            $hashAtual = (string) ($stmt->fetchColumn() ?: '');
            if ($atual === '' || !password_verify($atual, $hashAtual)) {
                throw new RuntimeException('A senha atual não confere.');
            }
            if (strlen($nova) < 8 || strlen($nova) > 72) {
                throw new RuntimeException('A nova senha deve ter entre 8 e 72 caracteres.');
            }
            if (!hash_equals($nova, $confirmar)) {
                throw new RuntimeException('A confirmação da nova senha não confere.');
            }
            $update = $pdo->prepare('UPDATE usuario SET senha = ? WHERE Chave = ?');
            $update->execute([password_hash($nova, PASSWORD_BCRYPT), (int) $user['Chave']]);
            session_regenerate_id(true);
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
            flash('Senha alterada com sucesso.');
            redirectTo('perfil.php');
        }

        if ($acao !== 'atualizar_perfil') {
            throw new RuntimeException('Ação não reconhecida.');
        }
        requirePhaseMigration($pdo);

        $nome = trim((string) ($_POST['nome'] ?? ''));
        $nascimentoRaw = trim((string) ($_POST['data_nascimento'] ?? ''));
        $nascimento = validDateOrNull($nascimentoRaw);
        $faseVidaRaw = (string) ($_POST['fase_vida'] ?? '');
        if (!array_key_exists($faseVidaRaw, phaseOptions())) {
            throw new RuntimeException('Selecione uma fase de vida válida.');
        }
        $faseVida = normalizePhase($faseVidaRaw);
        $alturaRaw = str_replace(',', '.', trim((string) ($_POST['altura'] ?? '')));
        $pesoRaw = str_replace(',', '.', trim((string) ($_POST['peso'] ?? '')));
        $altura = $alturaRaw === '' ? null : filter_var($alturaRaw, FILTER_VALIDATE_FLOAT);
        $peso = $pesoRaw === '' ? null : filter_var($pesoRaw, FILTER_VALIDATE_FLOAT);
        $observacao = trim((string) ($_POST['observacao'] ?? ''));

        if ($nome === '' || textLength($nome) > 150) throw new RuntimeException('Informe um nome válido.');
        if ($nascimentoRaw !== '' && $nascimento === null) throw new RuntimeException('Confira a data de nascimento.');
        if ($nascimento !== null && $nascimento > date('Y-m-d')) throw new RuntimeException('A data não pode estar no futuro.');
        if ($alturaRaw !== '' && ($altura === false || $altura < 0.5 || $altura > 2.5)) throw new RuntimeException('Altura deve estar entre 0,50 m e 2,50 m.');
        if ($pesoRaw !== '' && ($peso === false || $peso < 1 || $peso > 400)) throw new RuntimeException('Peso deve estar entre 1 e 400 kg.');
        if (textLength($observacao) > 5000) throw new RuntimeException('A observação deve ter até 5.000 caracteres.');

        $imc = ($altura && $peso) ? round($peso / ($altura * $altura), 2) : null;
        $pdo->beginTransaction();
        $perfilId = (int) ($user['idperfil_saude'] ?? 0);
        if ($perfilId <= 0) {
            $newProfile = $pdo->prepare('INSERT INTO perfil_saude (altura,peso,observacao,IMC,fase_vida) VALUES (?,?,?,?,?)');
            $newProfile->execute([$altura, $peso, $observacao !== '' ? $observacao : null, $imc, $faseVida]);
            $perfilId = (int) $pdo->lastInsertId();
            $link = $pdo->prepare('UPDATE usuario SET idperfil_saude = ? WHERE Chave = ?');
            $link->execute([$perfilId, (int) $user['Chave']]);
        } else {
            $p = $pdo->prepare('UPDATE perfil_saude SET fase_vida = ?, altura = ?, peso = ?, observacao = ?, IMC = ? WHERE id_perfil = ?');
            $p->execute([$faseVida, $altura, $peso, $observacao !== '' ? $observacao : null, $imc, $perfilId]);
        }
        $u = $pdo->prepare('UPDATE usuario SET Nome = ?, Data_nascimento = ? WHERE Chave = ?');
        $u->execute([$nome, $nascimento, (int) $user['Chave']]);
        $pdo->commit();
        flash('Perfil atualizado e salvo no MySQL.');
        redirectTo('perfil.php');
    } catch (RuntimeException $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $erro = $e->getMessage();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        error_log('[Velary perfil] ' . $e->getMessage());
        $erro = 'Não foi possível salvar as alterações. Confira o banco e a conexão local.';
    }
}

$user = currentUser($pdo) ?? $user;
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="theme-color" content="#fff8fb"><title>Meu perfil | Velary</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="css/acompanhamento.css"><link rel="stylesheet" href="css/velary-bootstrap-compat.css">
  <style>
    .backend-alert{margin:1rem 0;padding:.85rem 1rem;border-radius:12px;background:#fff0f4;color:#84234c;border:1px solid #f1bfd0}
    .backend-alert.ok{background:#eef8f2;color:#245b3b;border-color:#bfdfca}
    .perfil-form{max-width:820px}.perfil-form input,.perfil-form textarea,.perfil-form select{width:100%}
    .perfil-meta{color:#765e6a;font-size:.9rem}.perfil-grade{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
    .perfil-form .painel{margin:18px 0 0}.perfil-form h2{margin-bottom:8px;color:#791a43}
    @media(max-width:650px){.perfil-grade{grid-template-columns:1fr}}
  </style>
</head>
<body class="acompanhamento pagina-dashboard">
<header class="barra-app"><div class="marca-perfil"><a class="marca" href="index.php">Velary</a><a href="perfil.php" aria-current="page">Meu perfil</a></div>
<nav aria-label="Navegação principal"><a href="acompanhamento.php">Acompanhamento</a><a href="temas.php">Conteúdos</a><a href="saude.php">Saúde e serviços</a><form method="post" action="sair.php" style="display:inline"><?= csrfField() ?><button class="link-simples" type="submit" style="border:0;background:none;cursor:pointer">Sair</button></form></nav></header>
<main class="conteudo-app">
  <p class="etiqueta">Sua conta</p><h1>Meu perfil</h1><p class="texto-suave">Seus dados e a fase de vida escolhida para organizar sua experiência no Velary.</p>
  <?php if ($flash): ?><div class="backend-alert ok" role="status"><?= h($flash['message']) ?></div><?php endif; ?>
  <?php if ($erro !== ''): ?><div class="backend-alert" role="alert"><?= h($erro) ?></div><?php endif; ?>
  <section class="painel perfil-form">
    <?php if (!empty($user['foto_perfil'])): ?><p><img src="<?= h($user['foto_perfil']) ?>" alt="Foto de perfil" style="width:84px;height:84px;object-fit:cover;border-radius:50%"></p><?php endif; ?>
    <form class="formulario" method="post" action="perfil.php">
      <?= csrfField() ?><input type="hidden" name="acao" value="atualizar_perfil">
      <label for="nome">Nome</label><input id="nome" name="nome" type="text" maxlength="150" value="<?= h($user['Nome']) ?>" required>
      <label for="email">E-mail</label><input id="email" type="email" value="<?= h($user['email']) ?>" disabled><small class="perfil-meta">O e-mail é usado para entrar e não pode ser alterado nesta tela.</small>
      <label for="data_nascimento">Data de nascimento</label><input id="data_nascimento" name="data_nascimento" type="date" max="<?= date('Y-m-d') ?>" value="<?= h($user['Data_nascimento']) ?>">
      <label for="fase_vida">Minha fase de vida</label><select id="fase_vida" name="fase_vida" required>
        <?php foreach (phaseOptions() as $value => $label): ?><option value="<?= h($value) ?>" <?= ($user['fase_vida'] ?? 'ciclo') === $value ? 'selected' : '' ?>><?= h($label) ?></option><?php endforeach; ?>
      </select>
      <small class="perfil-meta">Na fase “Primeira menstruação”, áreas aprofundadas como endometriose, SOP, tentantes, gestação e menopausa ficam restritas. Artigos, vídeos educativos adequados e serviços de saúde continuam disponíveis.</small>
      <div class="perfil-grade">
        <div><label for="altura">Altura em metros (opcional)</label><input id="altura" name="altura" type="number" min="0.50" max="2.50" step="0.01" value="<?= h($user['altura']) ?>"></div>
        <div><label for="peso">Peso em kg (opcional)</label><input id="peso" name="peso" type="number" min="1" max="400" step="0.1" value="<?= h($user['peso']) ?>"></div>
      </div>
      <label for="observacao">Observações de saúde (opcional)</label><textarea id="observacao" name="observacao" rows="4" maxlength="5000"><?= h($user['observacao']) ?></textarea>
      <?php if (!empty($user['IMC'])): ?><p class="perfil-meta">IMC calculado: <strong><?= h(number_format((float) $user['IMC'], 2, ',', '.')) ?></strong>. Esse indicador isolado não realiza avaliação clínica.</p><?php endif; ?>
      <button class="botao" type="submit">Salvar alterações</button>
    </form>
  </section>
  <section class="painel perfil-form">
    <h2>Alterar senha</h2><p class="perfil-meta">A senha nunca é exibida. Informe a senha atual para criar uma nova.</p>
    <form class="formulario" method="post" action="perfil.php">
      <?= csrfField() ?><input type="hidden" name="acao" value="alterar_senha">
      <label for="senha_atual">Senha atual</label><input id="senha_atual" name="senha_atual" type="password" autocomplete="current-password" required>
      <label for="senha_nova">Nova senha</label><input id="senha_nova" name="senha_nova" type="password" autocomplete="new-password" minlength="8" maxlength="72" required>
      <label for="senha_confirmar">Confirmar nova senha</label><input id="senha_confirmar" name="senha_confirmar" type="password" autocomplete="new-password" minlength="8" maxlength="72" required>
      <button class="botao" type="submit">Atualizar senha</button>
    </form>
  </section>
  <p class="perfil-meta">Use somente dados fictícios na demonstração acadêmica. O sistema não substitui avaliação profissional.</p>
</main>
<script>
document.querySelectorAll('form').forEach(form=>form.addEventListener('submit',event=>{const a=form.querySelector('#senha_nova');const b=form.querySelector('#senha_confirmar');if(a&&b&&a.value!==b.value){event.preventDefault();b.setCustomValidity('As senhas não conferem.');b.reportValidity();}else if(b){b.setCustomValidity('');}}));
</script>
</body></html>
