<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/app.php';

if (!empty($_SESSION['usuario_id']) && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('acompanhamento.php');
}

$erro = '';
$abaInicial = isset($_GET['criar']) ? 'criar' : 'entrar';
if (isset($_GET['login'])) $abaInicial = 'entrar';

function salvarFotoPerfil(array $arquivo): ?string
{
    if (($arquivo['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if (($arquivo['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Não foi possível receber a foto. Tente novamente.');
    }
    if (($arquivo['size'] ?? 0) > 2 * 1024 * 1024) {
        throw new RuntimeException('A foto deve ter no máximo 2 MB.');
    }
    $tmp = (string) ($arquivo['tmp_name'] ?? '');
    if (!is_uploaded_file($tmp)) throw new RuntimeException('Arquivo de foto inválido.');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
    $extensoes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($extensoes[$mime])) throw new RuntimeException('Use uma imagem JPG, PNG ou WEBP.');

    $dir = __DIR__ . '/uploads/perfis';
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        throw new RuntimeException('Não foi possível preparar o armazenamento da foto.');
    }
    $nome = bin2hex(random_bytes(16)) . '.' . $extensoes[$mime];
    if (!move_uploaded_file($tmp, $dir . '/' . $nome)) throw new RuntimeException('Não foi possível salvar a foto.');
    return 'uploads/perfis/' . $nome;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $acao = (string) ($_POST['acao'] ?? '');
    $foto = null;
    try {
        $pdo = velaryPdo();
        requireOwnershipMigration($pdo);

        if ($acao === 'registrar') {
            requirePhaseMigration($pdo);
            $nome = trim((string) ($_POST['nome'] ?? ''));
            $email = strtolower(trim((string) ($_POST['email'] ?? '')));
            $senha = (string) ($_POST['senha'] ?? '');
            $confirmacaoSenha = (string) ($_POST['confirmar_senha'] ?? '');
            $nascimentoRaw = trim((string) ($_POST['data_nascimento'] ?? ''));
            $nascimento = validDateOrNull($nascimentoRaw);
            $faseVida = normalizePhase((string) ($_POST['fase_vida'] ?? ''));
            if (!array_key_exists((string) ($_POST['fase_vida'] ?? ''), phaseOptions())) {
                throw new RuntimeException('Selecione a fase que melhor representa seu momento.');
            }

            if ($nome === '' || textLength($nome) > 150) throw new RuntimeException('Informe seu nome (até 150 caracteres).');
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) throw new RuntimeException('Informe um e-mail válido.');
            if (strlen($senha) < 8 || strlen($senha) > 72) throw new RuntimeException('A senha deve ter entre 8 e 72 caracteres.');
            if (!hash_equals($senha, $confirmacaoSenha)) throw new RuntimeException('A confirmação da senha não confere.');
            if ($nascimentoRaw !== '' && $nascimento === null) throw new RuntimeException('Confira a data de nascimento.');
            if ($nascimento !== null && $nascimento > date('Y-m-d')) throw new RuntimeException('A data de nascimento não pode estar no futuro.');

            $foto = salvarFotoPerfil($_FILES['foto'] ?? []);
            try {
                $pdo->beginTransaction();
                $perfil = $pdo->prepare('INSERT INTO perfil_saude (altura, peso, observacao, IMC, fase_vida) VALUES (NULL, NULL, NULL, NULL, ?)');
                $perfil->execute([$faseVida]);
                $idPerfil = (int) $pdo->lastInsertId();
                $stmt = $pdo->prepare(
                    'INSERT INTO usuario (idperfil_saude, Nome, email, senha, Data_nascimento, foto_perfil)
                     VALUES (?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([$idPerfil, $nome, $email, password_hash($senha, PASSWORD_BCRYPT), $nascimento, $foto]);
                $idUsuario = (int) $pdo->lastInsertId();
                $pdo->commit();
            } catch (Throwable $e) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                if ($foto !== null) @unlink(__DIR__ . '/' . $foto);
                throw $e;
            }
            session_regenerate_id(true);
            $_SESSION['usuario_id'] = $idUsuario;
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
            flash('Conta criada e conectada ao banco de dados. Bem-vinda ao Velary!');
            redirectTo('acompanhamento.php');
        }

        if ($acao === 'entrar') {
            $email = strtolower(trim((string) ($_POST['email'] ?? '')));
            $senha = (string) ($_POST['senha'] ?? '');
            $stmt = $pdo->prepare('SELECT Chave, senha FROM usuario WHERE email = ? LIMIT 1');
            $stmt->execute([$email]);
            $conta = $stmt->fetch();
            if (!$conta || !password_verify($senha, (string) $conta['senha'])) {
                throw new RuntimeException('E-mail ou senha não conferem.');
            }
            if (password_needs_rehash((string) $conta['senha'], PASSWORD_BCRYPT)) {
                $up = $pdo->prepare('UPDATE usuario SET senha = ? WHERE Chave = ?');
                $up->execute([password_hash($senha, PASSWORD_BCRYPT), (int) $conta['Chave']]);
            }
            session_regenerate_id(true);
            $_SESSION['usuario_id'] = (int) $conta['Chave'];
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
            flash('Acesso realizado com sucesso.');
            redirectTo('acompanhamento.php');
        }
        throw new RuntimeException('Ação não reconhecida. Atualize a página.');
    } catch (RuntimeException $e) {
        $erro = $e->getMessage();
        $abaInicial = $acao === 'registrar' ? 'criar' : 'entrar';
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            $erro = 'Este e-mail já possui cadastro. Entre com sua conta.';
            $abaInicial = 'criar';
        } else {
            error_log('[Velary cadastro/login] ' . $e->getMessage());
            $erro = 'Não foi possível acessar o banco. Confira a configuração em config/database.local.php.';
        }
    } catch (Throwable $e) {
        error_log('[Velary cadastro/login] ' . $e->getMessage());
        $erro = 'Não foi possível concluir a operação. Verifique os dados e tente novamente.';
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#fff8fb">
  <title>Acesso | Velary</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="css/acompanhamento.css">
  <link rel="stylesheet" href="css/login-entrada.css">
  <link rel="stylesheet" href="css/velary-bootstrap-compat.css">
  <style>.mensagem-backend{max-width:620px;margin:0 auto 1rem;padding:.85rem 1rem;border-radius:12px;background:#fff0f4;color:#84234c;border:1px solid #f1bfd0}.auth-card input{max-width:100%}.nota-backend{font-size:.88rem;color:#6e5b64;line-height:1.55;margin-top:1rem}</style>
  <script>if(new URLSearchParams(location.search).get('login')==='1'){document.documentElement.classList.add('velary-login-gate')}</script>
</head>
<body class="acompanhamento pagina-cadastro">
  <main class="auth-card"><div class="login-panel">
    <div class="login-emblema" aria-hidden="true"><svg viewBox="160 105 420 420"><defs><linearGradient id="flor-acesso" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ea76a2"/><stop offset="1" stop-color="#d63378"/></linearGradient></defs><g fill="url(#flor-acesso)"><path d="M376 286C326 242 334 174 379 122c48 58 47 126 9 165Z"/><path d="M340 294c-64-4-104-39-125-83 63-5 113 18 145 70Z"/><path d="M401 281c30-59 79-86 137-77-24 58-68 91-126 101Z"/><path d="M414 312c63-29 119-13 157 31-51 36-108 32-159 5Z"/><path d="M405 349c55 31 80 81 69 137-57-26-88-71-91-127Z"/><path d="M352 353c-46 44-66 98-47 151 52-36 78-83 74-139Z"/><path d="M334 330c-57 39-113 37-159 12 38-50 94-66 155-39Z"/><path d="M376 285c-20 0-40 23-40 54 0 30 20 50 40 50s40-20 40-50c0-31-20-54-40-54Z" fill="#a92059"/></g></svg></div>
    <a class="marca" href="index.php">Velary</a><p class="etiqueta">Seu espaço de cuidado</p><h1>Entre no seu espaço</h1>
    <?php if ($erro !== ''): ?><div class="mensagem-backend" role="alert"><?= h($erro) ?></div><?php endif; ?>
    <div class="abas-conta" role="tablist" aria-label="Acesso">
      <button class="aba-conta <?= $abaInicial === 'criar' ? 'selecionada' : '' ?>" id="aba-criar" type="button" role="tab" aria-selected="<?= $abaInicial === 'criar' ? 'true' : 'false' ?>" aria-controls="painel-criar">Criar conta</button>
      <button class="aba-conta <?= $abaInicial !== 'criar' ? 'selecionada' : '' ?>" id="aba-entrar" type="button" role="tab" aria-selected="<?= $abaInicial !== 'criar' ? 'true' : 'false' ?>" aria-controls="painel-entrar">Entrar</button>
    </div>
    <section id="painel-criar" role="tabpanel" aria-labelledby="aba-criar" <?= $abaInicial !== 'criar' ? 'hidden' : '' ?>>
      <form class="formulario" id="form-criar" method="post" enctype="multipart/form-data" action="cadastro.php">
        <?= csrfField() ?><input type="hidden" name="acao" value="registrar">
        <label for="nome">Como podemos chamar você?</label><input id="nome" name="nome" type="text" autocomplete="name" maxlength="150" placeholder="Seu nome" required>
        <label for="data-nascimento">Data de nascimento <span class="opcional">(opcional)</span></label><input id="data-nascimento" name="data_nascimento" type="date" max="<?= date('Y-m-d') ?>">
        <label for="foto">Foto de perfil <span class="opcional">(opcional · JPG, PNG ou WEBP até 2 MB)</span></label><input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp"><img id="previa-foto" class="foto-previa" alt="Prévia da foto escolhida" hidden>
        <label for="fase-vida">Qual fase representa melhor seu momento?</label><select id="fase-vida" name="fase_vida" required><option value="">Selecione sua fase</option><option value="primeira_menstruacao">Primeira menstruação — quero aprender sobre meu corpo e meu primeiro ciclo</option><option value="ciclo">Ciclo menstrual e autocuidado</option><option value="saude_integral">Saúde feminina e prevenção</option><option value="tentantes">Tentantes e fertilidade</option><option value="gestacao">Gestação</option><option value="menopausa">Climatério e menopausa</option><option value="maturidade">Maturidade e bem-estar</option></select><small class="nota-backend">Você pode atualizar essa escolha depois no seu perfil. Os conteúdos educativos gerais e os serviços de saúde continuam acessíveis.</small>
        <label for="email-criar">E-mail</label><input id="email-criar" name="email" type="email" autocomplete="email" maxlength="150" placeholder="voce@exemplo.com" required>
        <label for="senha-criar">Senha</label><div class="senha-campo"><input id="senha-criar" name="senha" type="password" autocomplete="new-password" minlength="8" maxlength="72" placeholder="Pelo menos 8 caracteres" required><button class="mostrar-senha" type="button" data-toggle-password="senha-criar" aria-label="Mostrar senha" title="Mostrar senha"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"></path><circle cx="12" cy="12" r="3"></circle></svg></button></div>
        <label for="senha-confirmar">Confirmar senha</label><div class="senha-campo"><input id="senha-confirmar" name="confirmar_senha" type="password" autocomplete="new-password" minlength="8" maxlength="72" placeholder="Digite a senha novamente" required><button class="mostrar-senha" type="button" data-toggle-password="senha-confirmar" aria-label="Mostrar confirmação da senha" title="Mostrar senha"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"></path><circle cx="12" cy="12" r="3"></circle></svg></button></div>
        <button class="botao" type="submit">Criar minha conta</button>
      </form>
    </section>
    <section id="painel-entrar" role="tabpanel" aria-labelledby="aba-entrar" <?= $abaInicial === 'criar' ? 'hidden' : '' ?>>
      <form class="formulario" id="form-entrar" method="post" action="cadastro.php">
        <?= csrfField() ?><input type="hidden" name="acao" value="entrar">
        <label for="email-entrar">E-mail</label><input id="email-entrar" name="email" type="email" autocomplete="email" maxlength="150" placeholder="voce@exemplo.com" required>
        <label for="senha-entrar">Senha</label><div class="senha-campo"><input id="senha-entrar" name="senha" type="password" autocomplete="current-password" required><button class="mostrar-senha" type="button" data-toggle-password="senha-entrar" aria-label="Mostrar senha" title="Mostrar senha"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"></path><circle cx="12" cy="12" r="3"></circle></svg></button></div>
        <button class="botao" type="submit">Entrar</button>
      </form>
    </section>
    <p class="nota-backend">Sua senha é armazenada com hash seguro, nunca em texto aberto. Use dados fictícios nesta demonstração acadêmica.</p>
    <a class="voltar" href="index.php">Voltar ao início</a>
  </div></main>
<script>
document.querySelectorAll('[data-toggle-password]').forEach(btn=>btn.addEventListener('click',()=>{const input=document.getElementById(btn.dataset.togglePassword);const show=input.type==='password';input.type=show?'text':'password';btn.setAttribute('aria-label',show?'Ocultar senha':'Mostrar senha');btn.title=show?'Ocultar senha':'Mostrar senha';}));
const tabs=document.querySelectorAll('.aba-conta');const panels={criar:document.getElementById('painel-criar'),entrar:document.getElementById('painel-entrar')};function showTab(name){for(const key of Object.keys(panels))panels[key].hidden=key!==name;for(const tab of tabs){const active=tab.id==='aba-'+name;tab.classList.toggle('selecionada',active);tab.setAttribute('aria-selected',String(active));}}document.getElementById('aba-criar').addEventListener('click',()=>showTab('criar'));document.getElementById('aba-entrar').addEventListener('click',()=>showTab('entrar'));
document.getElementById('form-criar')?.addEventListener('submit',event=>{const a=document.getElementById('senha-criar');const b=document.getElementById('senha-confirmar');if(a&&b&&a.value!==b.value){event.preventDefault();b.setCustomValidity('A confirmação da senha não confere.');b.reportValidity();}else if(b){b.setCustomValidity('');}});
document.getElementById('senha-confirmar')?.addEventListener('input',()=>document.getElementById('senha-confirmar').setCustomValidity(''));
document.getElementById('foto')?.addEventListener('change',e=>{const file=e.target.files?.[0];const img=document.getElementById('previa-foto');if(!file){img.hidden=true;img.removeAttribute('src');return;}img.src=URL.createObjectURL(file);img.hidden=false;});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/velary-media-fallback.js" defer></script>
</body></html>
