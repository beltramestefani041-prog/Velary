<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/app.php';
$pdo = velaryPdo();
$user = requireLogin($pdo);
requireOwnershipMigration($pdo);
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $acao = (string) ($_POST['acao'] ?? '');
    $userId = (int) $user['Chave'];
    try {
        if ($acao === 'salvar_sintoma') {
            $tipo = trim((string) ($_POST['tipo_sintoma'] ?? ''));
            $intensidade = trim((string) ($_POST['intensidade'] ?? ''));
            $data = validDateOrNull((string) ($_POST['data_registro'] ?? ''));
            if ($tipo === '' || textLength($tipo) > 100) throw new RuntimeException('Informe um sintoma válido.');
            if (!in_array($intensidade, ['Leve', 'Moderada', 'Intensa'], true)) throw new RuntimeException('Selecione uma intensidade válida.');
            if ($data === null) throw new RuntimeException('Informe uma data válida para o sintoma.');
            $stmt = $pdo->prepare('INSERT INTO sintomas (Chave, tipo_sintoma, intensidade, data_registro) VALUES (?, ?, ?, ?)');
            $stmt->execute([$userId, $tipo, $intensidade, $data]);
            flash('Sintoma registrado no seu acompanhamento.');
        } elseif ($acao === 'salvar_humor') {
            $tipo = trim((string) ($_POST['tipo_humor'] ?? ''));
            $nivel = filter_var($_POST['nivel_humor'] ?? null, FILTER_VALIDATE_INT);
            $data = validDateOrNull((string) ($_POST['data_registro'] ?? ''));
            if ($tipo === '' || textLength($tipo) > 100) throw new RuntimeException('Informe como você está se sentindo.');
            if ($nivel === false || $nivel < 1 || $nivel > 5) throw new RuntimeException('Selecione um nível de humor entre 1 e 5.');
            if ($data === null) throw new RuntimeException('Informe uma data válida.');
            $stmt = $pdo->prepare('INSERT INTO humor (Chave, tipo_humor, nivel_humor, data_registro) VALUES (?, ?, ?, ?)');
            $stmt->execute([$userId, $tipo, $nivel, $data]);
            flash('Seu registro de humor foi atualizado.');
        } elseif ($acao === 'salvar_diario') {
            $data = validDateOrNull((string) ($_POST['data_registro'] ?? ''));
            $humor = trim((string) ($_POST['humor'] ?? ''));
            $desabafo = trim((string) ($_POST['desabafo'] ?? ''));
            $gratidao = trim((string) ($_POST['gratidao'] ?? ''));
            $energiaRaw = trim((string) ($_POST['energia'] ?? ''));
            $energia = $energiaRaw === '' ? null : filter_var($energiaRaw, FILTER_VALIDATE_INT);
            $observacao = trim((string) ($_POST['observacao'] ?? ''));
            if ($data === null) throw new RuntimeException('Informe uma data válida para o diário.');
            if ($energiaRaw !== '' && ($energia === false || $energia < 1 || $energia > 5)) throw new RuntimeException('Energia deve ser um número de 1 a 5.');
            if (textLength($humor) > 50 || textLength($desabafo) > 20000 || textLength($gratidao) > 5000 || textLength($observacao) > 5000) throw new RuntimeException('Um dos campos do diário ultrapassou o limite permitido.');
            if ($humor === '' && $desabafo === '' && $gratidao === '' && $energia === null && $observacao === '') throw new RuntimeException('Preencha pelo menos um campo do diário.');
            $stmt = $pdo->prepare('INSERT INTO diario_emocional (Chave, humor, desabafo, data_registro, gratidao, energia, observacao) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$userId, $humor !== '' ? $humor : null, $desabafo !== '' ? $desabafo : null, $data, $gratidao !== '' ? $gratidao : null, $energia, $observacao !== '' ? $observacao : null]);
            flash('Sua anotação foi guardada no diário emocional.');
        } elseif ($acao === 'salvar_ciclo') {
            $inicio = validDateOrNull((string) ($_POST['data_inicio'] ?? ''));
            $fimRaw = trim((string) ($_POST['data_fim'] ?? ''));
            $fim = validDateOrNull($fimRaw);
            $duracaoRaw = trim((string) ($_POST['duracao_ciclo'] ?? ''));
            $duracao = $duracaoRaw === '' ? null : filter_var($duracaoRaw, FILTER_VALIDATE_INT);
            $fluxo = trim((string) ($_POST['fluxo'] ?? ''));
            $observacao = trim((string) ($_POST['observacaoes'] ?? ''));
            if ($inicio === null) throw new RuntimeException('Informe a data de início do ciclo.');
            if ($fimRaw !== '' && $fim === null) throw new RuntimeException('Confira a data final do ciclo.');
            if ($fim !== null && $fim < $inicio) throw new RuntimeException('A data final não pode ser anterior ao início.');
            if ($duracaoRaw !== '' && ($duracao === false || $duracao < 1 || $duracao > 90)) throw new RuntimeException('A duração deve estar entre 1 e 90 dias.');
            if (textLength($fluxo) > 50 || textLength($observacao) > 10000) throw new RuntimeException('Confira o tamanho dos campos do ciclo.');
            $stmt = $pdo->prepare('INSERT INTO ciclo_menstrual (Chave, data_inicio, data_fim, duracao_ciclo, fluxo, observacaoes) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$userId, $inicio, $fim, $duracao, $fluxo !== '' ? $fluxo : null, $observacao !== '' ? $observacao : null]);
            flash('Seu ciclo foi registrado com sucesso.');
        } else {
            throw new RuntimeException('Ação não reconhecida. Atualize a página.');
        }
        redirectTo('acompanhamento.php');
    } catch (RuntimeException $e) {
        $erro = $e->getMessage();
    } catch (Throwable $e) {
        error_log('[Velary acompanhamento] ' . $e->getMessage());
        $erro = 'Não foi possível salvar o registro. Confira a conexão e se a migração SQL foi aplicada.';
    }
}

$user = currentUser($pdo) ?? $user;
$flash = takeFlash();
$userId = (int) $user['Chave'];
$buscar = static function (PDO $pdo, string $sql, int $id): array {
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetchAll();
};
$sintomas = $buscar($pdo, 'SELECT id_sintoma, tipo_sintoma, intensidade, data_registro FROM sintomas WHERE Chave = ? ORDER BY data_registro DESC, id_sintoma DESC LIMIT 10', $userId);
$humores = $buscar($pdo, 'SELECT id_humor, tipo_humor, nivel_humor, data_registro FROM humor WHERE Chave = ? ORDER BY data_registro DESC, id_humor DESC LIMIT 10', $userId);
$diarios = $buscar($pdo, 'SELECT id_diario, humor, desabafo, data_registro, gratidao, energia, observacao FROM diario_emocional WHERE Chave = ? ORDER BY data_registro DESC, id_diario DESC LIMIT 10', $userId);
$ciclos = $buscar($pdo, 'SELECT id_ciclo, data_inicio, data_fim, duracao_ciclo, fluxo, observacaoes FROM ciclo_menstrual WHERE Chave = ? ORDER BY data_inicio DESC, id_ciclo DESC LIMIT 10', $userId);
$ultimoCiclo = $ciclos[0] ?? null;
$diaDoCiclo = null;
if ($ultimoCiclo) {
    $inicioCiclo = new DateTimeImmutable((string) $ultimoCiclo['data_inicio']);
    $hoje = new DateTimeImmutable('today');
    if ($inicioCiclo <= $hoje) $diaDoCiclo = (int) $inicioCiclo->diff($hoje)->days + 1;
}
function dataPt(?string $date): string
{
    if (!$date) return 'Data não informada';
    $parsed = DateTime::createFromFormat('!Y-m-d', $date);
    return $parsed ? $parsed->format('d/m/Y') : $date;
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#fff8fb">
  <title>Meu acompanhamento | Velary</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="css/acompanhamento.css"><link rel="stylesheet" href="css/velary-intro.css"><link rel="stylesheet" href="css/velary-bootstrap-compat.css"><link rel="stylesheet" href="css/velary-glass-mobile.css">
  <script src="velary-intro.js" defer></script>
  <style>.backend-alert{margin:1rem 0;padding:.85rem 1rem;border-radius:12px;background:#fff0f4;color:#84234c;border:1px solid #f1bfd0}.backend-alert.ok{background:#eef8f2;color:#245b3b;border-color:#bfdfca}.lista-registros .registro-vazio{color:#806d76}.lista-registros p{margin:.25rem 0}.campo-completo{grid-column:1/-1}.formulario textarea{width:100%}.selo-conectado{display:inline-block;padding:.2rem .65rem;border-radius:20px;background:#e7f5eb;color:#28613b;font-size:.82rem}.acoes-conta{display:flex;align-items:center;gap:1rem;flex-wrap:wrap}</style>
</head>
<body class="acompanhamento pagina-dashboard">
  <dialog class="velary-intro" id="velary-intro" aria-labelledby="velary-intro-title" aria-describedby="velary-intro-description" hidden>
    <h2 class="velary-intro__sr-only" id="velary-intro-title">Velary — cuidando de você em cada fase</h2><p class="velary-intro__sr-only" id="velary-intro-description">Animação de abertura. A flor se abre e revela a marca Velary.</p><button class="velary-intro__skip" type="button" autofocus>Pular animação</button>
    <div class="velary-intro__stage" aria-hidden="true"><svg class="velary-intro__art" viewBox="0 0 1774 887" role="presentation" focusable="false"><defs><linearGradient id="velary-petal" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#f16b9d"/><stop offset="1" stop-color="#d63378"/></linearGradient></defs>
      <g class="velary-intro__petal petal-top"><path d="M376 286C326 242 334 174 379 122c48 58 47 126 9 165Z"/></g><g class="velary-intro__petal petal-upper-left"><path d="M340 294c-64-4-104-39-125-83 63-5 113 18 145 70Z"/></g><g class="velary-intro__petal petal-upper-right"><path d="M401 281c30-59 79-86 137-77-24 58-68 91-126 101Z"/></g><g class="velary-intro__petal petal-right"><path d="M414 312c63-29 119-13 157 31-51 36-108 32-159 5Z"/></g><g class="velary-intro__petal petal-lower-right"><path d="M405 349c55 31 80 81 69 137-57-26-88-71-91-127Z"/></g><g class="velary-intro__petal petal-lower-left"><path d="M352 353c-46 44-66 98-47 151 52-36 78-83 74-139Z"/></g><g class="velary-intro__petal petal-left"><path d="M334 330c-57 39-113 37-159 12 38-50 94-66 155-39Z"/></g>
      <path class="velary-intro__core" d="M376 285c-20 0-40 23-40 54 0 30 20 50 40 50s40-20 40-50c0-31-20-54-40-54Z"/><path class="velary-intro__stem" d="M378 386c8 62 48 107 29 184-10 43-42 75-50 125"/><g class="velary-intro__arm arm-left"><path d="M392 548c-64-55-137-80-199-68 25 62 101 91 199 68Z"/><path class="velary-intro__vein" d="M389 546c-55-31-111-52-177-64"/></g><g class="velary-intro__arm arm-right"><path d="M393 548c61-58 127-87 195-78-21 65-96 99-195 78Z"/><path class="velary-intro__vein" d="M396 546c47-36 106-60 172-74"/></g><text class="velary-intro__wordmark" x="610" y="506">VELARY</text><path class="velary-intro__rule" d="M610 565h402m94 0h402"/><path class="velary-intro__heart" d="M1060 583c-24-20-42-43-42-59 0-20 27-29 42-8 15-21 42-12 42 8 0 16-18 39-42 59Z"/><text class="velary-intro__tagline" x="1110" y="647" text-anchor="middle">Cuidando de você em cada fase</text></svg></div>
  </dialog>
  <header class="barra-app"><div class="marca-perfil"><a class="marca" href="index.php">Velary</a><a href="perfil.php">Meu perfil</a></div><nav aria-label="Navegação principal"><a href="relatorios.php">Meus relatórios</a><a href="atendimento.php">Consulta preventiva</a><a href="privacidade.php">Privacidade</a><a href="index.php">Início</a><form method="post" action="sair.php" style="display:inline"><?= csrfField() ?><button class="link-simples" type="submit" style="border:0;background:none;cursor:pointer">Sair</button></form></nav></header>
  <main class="conteudo-app">
    <section class="cabecalho-app"><div class="cabecalho-app__texto"><p class="etiqueta">Seu espaço de cuidado</p><h1>Olá, <?= h((string) $user['Nome']) ?>!</h1><p class="texto-suave">Seu ciclo, seus sintomas e suas anotações ficam organizados em um só lugar.</p><div class="acoes-conta"><a class="link-simples" href="perfil.php">Editar meu perfil</a><a class="botao" href="relatorios.php">Ver meus relatórios</a></div></div><img class="cabecalho-app__avatar" src="img/avatars/velary-avatar-primeiro-ciclo.png" alt="Personagem ilustrada do Velary segurando uma flor" width="190" height="360"></section>
    <?php if ($flash): ?><div class="backend-alert ok" role="status"><?= h($flash['message']) ?></div><?php endif; ?><?php if ($erro !== ''): ?><div class="backend-alert" role="alert"><?= h($erro) ?></div><?php endif; ?>
    <div class="aviso-privacidade nota-demo"><strong>Privacidade:</strong> os registros desta tela são filtrados pelo identificador da sua conta. Para a apresentação, utilize somente dados fictícios.</div>
    <section class="duas-colunas cartoes-resumo" aria-label="Resumo do ciclo"><article class="painel cartao-ciclo"><p class="etiqueta">Último ciclo registrado</p><?php if ($ultimoCiclo): ?><h2><?= $diaDoCiclo !== null ? 'Dia ' . $diaDoCiclo : 'Ciclo registrado' ?></h2><p>Início: <strong><?= h(dataPt((string) $ultimoCiclo['data_inicio'])) ?></strong></p><?php if (!empty($ultimoCiclo['data_fim'])): ?><p>Fim: <strong><?= h(dataPt((string) $ultimoCiclo['data_fim'])) ?></strong></p><?php endif; ?><?php if (!empty($ultimoCiclo['duracao_ciclo'])): ?><p>Duração informada: <?= h((string) $ultimoCiclo['duracao_ciclo']) ?> dias</p><?php endif; ?><?php else: ?><h2>Nenhum ciclo cadastrado</h2><p>Use o formulário abaixo para registrar o início de um ciclo.</p><?php endif; ?><small>O cálculo do dia é apenas a diferença entre a data de início e hoje; não é diagnóstico ou previsão clínica.</small></article><article class="painel cartao-ciclo cartao-previsao"><p class="etiqueta">Seus registros</p><h2><?= count($sintomas) + count($humores) + count($diarios) ?></h2><p>Registros recentes carregados do banco para esta conta.</p><small>As listas mostram até dez itens de cada categoria.</small></article></section>

    <section class="duas-colunas">
      <article class="painel"><div class="linha-titulo"><h2>Como você está?</h2><span class="selo-exemplo">Registro pessoal</span></div><p>Registre um sintoma e sua intensidade.</p>
        <form class="formulario" id="form-sintoma" method="post" action="acompanhamento.php"><?= csrfField() ?><input type="hidden" name="acao" value="salvar_sintoma"><label for="tipo-sintoma">Sintoma</label><select id="tipo-sintoma" name="tipo_sintoma" required><option value="">Escolha uma opção</option><option>Cólica</option><option>Dor de cabeça</option><option>Cansaço</option><option>Alteração de humor</option><option>Fluxo menstrual</option><option>Inchaço</option><option>Outro</option></select><label for="intensidade">Intensidade</label><select id="intensidade" name="intensidade" required><option value="">Selecione</option><option value="Leve">Leve</option><option value="Moderada">Moderada</option><option value="Intensa">Intensa</option></select><label for="data-sintoma">Data</label><input id="data-sintoma" name="data_registro" type="date" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required><button class="botao" type="submit">Salvar sintoma</button></form>
      </article>
      <article class="painel"><h2>Registros recentes</h2><ul class="lista-registros" id="lista-sintomas"><?php if (!$sintomas): ?><li class="registro-vazio">Nenhum sintoma registrado nesta conta ainda.</li><?php else: foreach ($sintomas as $item): ?><li><span><strong><?= h($item['tipo_sintoma']) ?></strong><small class="detalhe-registro">Intensidade <?= h($item['intensidade']) ?></small></span><time datetime="<?= h($item['data_registro']) ?>"><?= h(dataPt((string) $item['data_registro'])) ?></time></li><?php endforeach; endif; ?></ul></article>
    </section>

    <section class="duas-colunas modulos-humor" id="humor">
      <article class="painel"><h2>Humor</h2><p>Registre como você se sente ao longo do tempo.</p><form class="formulario" id="form-humor" method="post" action="acompanhamento.php"><?= csrfField() ?><input type="hidden" name="acao" value="salvar_humor"><label for="tipo-humor">Como está seu humor?</label><select id="tipo-humor" name="tipo_humor" required><option value="">Selecione</option><option>Tranquila</option><option>Animada</option><option>Ansiosa</option><option>Triste</option><option>Irritada</option><option>Outro</option></select><label for="nivel-humor">Intensidade</label><select id="nivel-humor" name="nivel_humor" required><option value="">Selecione</option><option value="1">1 — Leve</option><option value="2">2</option><option value="3">3 — Moderada</option><option value="4">4</option><option value="5">5 — Intensa</option></select><label for="data-humor">Data do registro</label><input id="data-humor" name="data_registro" type="date" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required><button class="botao" type="submit">Salvar humor</button></form><ul class="lista-registros" id="lista-humor"><?php if (!$humores): ?><li class="registro-vazio">Nenhum registro de humor nesta conta.</li><?php else: foreach ($humores as $item): ?><li><span><strong><?= h($item['tipo_humor']) ?></strong><small class="detalhe-registro">Nível <?= h((string) $item['nivel_humor']) ?>/5</small></span><time datetime="<?= h($item['data_registro']) ?>"><?= h(dataPt((string) $item['data_registro'])) ?></time></li><?php endforeach; endif; ?></ul></article>
      <article class="painel"><h2>Diário emocional</h2><p>Registre algo do seu dia, sua gratidão e energia.</p><form class="formulario" id="form-diario" method="post" action="acompanhamento.php"><?= csrfField() ?><input type="hidden" name="acao" value="salvar_diario"><label for="data-diario">Data</label><input id="data-diario" name="data_registro" type="date" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required><label for="humor-diario">Humor (opcional)</label><input id="humor-diario" name="humor" type="text" maxlength="50" placeholder="Ex.: tranquila"><label for="desafio-diario">Desafio do dia (opcional)</label><textarea id="desafio-diario" name="desabafo" rows="2" maxlength="20000"></textarea><label for="gratidao-diario">Algo pelo qual sente gratidão (opcional)</label><textarea id="gratidao-diario" name="gratidao" rows="2" maxlength="5000"></textarea><label for="energia-diario">Energia (opcional)</label><select id="energia-diario" name="energia"><option value="">Selecione</option><option value="1">1 — Baixa</option><option value="2">2</option><option value="3">3 — Média</option><option value="4">4</option><option value="5">5 — Alta</option></select><label for="obs-diario">Observações (opcional)</label><textarea id="obs-diario" name="observacao" rows="2" maxlength="5000"></textarea><button class="botao" type="submit">Salvar no diário</button></form><ul class="lista-registros" id="lista-diario"><?php if (!$diarios): ?><li class="registro-vazio">Nenhum registro no diário desta conta.</li><?php else: foreach ($diarios as $item): ?><li><span><strong><?= h($item['humor'] ?: 'Diário emocional') ?></strong><small class="detalhe-registro"><?= h($item['desabafo'] ?: $item['gratidao'] ?: $item['observacao'] ?: 'Registro salvo') ?></small></span><time datetime="<?= h($item['data_registro']) ?>"><?= h(dataPt((string) $item['data_registro'])) ?></time></li><?php endforeach; endif; ?></ul></article>
    </section>

    <section class="duas-colunas"><article class="painel"><h2>Registrar ciclo menstrual</h2><p>Informe as datas conhecidas. Campos opcionais podem ser preenchidos depois.</p><form class="formulario" method="post" action="acompanhamento.php"><?= csrfField() ?><input type="hidden" name="acao" value="salvar_ciclo"><label for="inicio-ciclo">Data de início</label><input id="inicio-ciclo" name="data_inicio" type="date" max="<?= date('Y-m-d') ?>" required><label for="fim-ciclo">Data de fim (opcional)</label><input id="fim-ciclo" name="data_fim" type="date" max="<?= date('Y-m-d') ?>"><label for="duracao-ciclo">Duração do ciclo em dias (opcional)</label><input id="duracao-ciclo" name="duracao_ciclo" type="number" min="1" max="90"><label for="fluxo-ciclo">Fluxo (opcional)</label><select id="fluxo-ciclo" name="fluxo"><option value="">Selecione</option><option>Leve</option><option>Moderado</option><option>Intenso</option><option>Variável</option></select><label for="obs-ciclo">Observações (opcional)</label><textarea id="obs-ciclo" name="observacaoes" rows="3" maxlength="10000"></textarea><button class="botao" type="submit">Salvar ciclo</button></form></article><article class="painel"><h2>Histórico de ciclos</h2><ul class="lista-registros"><?php if (!$ciclos): ?><li class="registro-vazio">Nenhum ciclo cadastrado nesta conta.</li><?php else: foreach ($ciclos as $item): ?><li><span><strong>Início: <?= h(dataPt((string) $item['data_inicio'])) ?></strong><small class="detalhe-registro"><?= !empty($item['data_fim']) ? 'Fim: ' . h(dataPt((string) $item['data_fim'])) : 'Ciclo em acompanhamento' ?><?= !empty($item['fluxo']) ? ' · Fluxo ' . h($item['fluxo']) : '' ?></small></span><time><?= !empty($item['duracao_ciclo']) ? h((string) $item['duracao_ciclo']) . ' dias' : '—' ?></time></li><?php endforeach; endif; ?></ul></article></section>
    <footer class="rodape-app"><a href="privacidade.php">Privacidade e uso de dados</a></footer>
  </main>
  <nav class="velary-mobile-nav" aria-label="Navegação principal do aplicativo">
    <a href="index.php"><span aria-hidden="true">⌂</span><small>Início</small></a>
    <a class="is-active" href="acompanhamento.php"><span aria-hidden="true">♡</span><small>Meu ciclo</small></a>
    <a href="noticias.php"><span aria-hidden="true">▤</span><small>Aprender</small></a>
    <a href="saude.php"><span aria-hidden="true">＋</span><small>Saúde</small></a>
    <a href="perfil.php"><span aria-hidden="true">◯</span><small>Perfil</small></a>
  </nav>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><script src="js/velary-media-fallback.js" defer></script><script src="js/velary-mobile.js" defer></script>
</body></html>
