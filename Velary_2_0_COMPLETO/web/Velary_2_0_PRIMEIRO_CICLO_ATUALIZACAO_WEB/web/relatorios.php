<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/app.php';

$pdo = velaryPdo();
$user = requireLogin($pdo);
requireOwnershipMigration($pdo);

$hoje = new DateTimeImmutable('today');
$inicioPadrao = $hoje->modify('-29 days');
$inicioRaw = trim((string) ($_GET['inicio'] ?? $inicioPadrao->format('Y-m-d')));
$fimRaw = trim((string) ($_GET['fim'] ?? $hoje->format('Y-m-d')));
$inicio = validDateOrNull($inicioRaw) ?? $inicioPadrao->format('Y-m-d');
$fim = validDateOrNull($fimRaw) ?? $hoje->format('Y-m-d');
$erroFiltro = '';

if ($inicioRaw !== '' && validDateOrNull($inicioRaw) === null) {
    $erroFiltro = 'A data inicial não é válida. Foi utilizado o período padrão.';
}
if ($fimRaw !== '' && validDateOrNull($fimRaw) === null) {
    $erroFiltro = 'A data final não é válida. Foi utilizado o período padrão.';
}
if ($inicio > $fim) {
    $inicio = $inicioPadrao->format('Y-m-d');
    $fim = $hoje->format('Y-m-d');
    $erroFiltro = 'A data inicial não pode ser posterior à data final. Foi utilizado o período padrão.';
}

$incluirHumor = (($_GET['incluir_humor'] ?? '') === '1');
$userId = (int) $user['Chave'];

$baseParams = [
    ':usuario' => $userId,
    ':inicio' => $inicio,
    ':fim' => $fim,
];

$stmt = $pdo->prepare(
    'SELECT COUNT(*) AS total,
            COUNT(DISTINCT data_registro) AS dias_com_registro,
            SUM(CASE WHEN intensidade = \'Leve\' THEN 1 ELSE 0 END) AS leves,
            SUM(CASE WHEN intensidade = \'Moderada\' THEN 1 ELSE 0 END) AS moderados,
            SUM(CASE WHEN intensidade = \'Intensa\' THEN 1 ELSE 0 END) AS intensos
     FROM sintomas
     WHERE Chave = :usuario AND data_registro BETWEEN :inicio AND :fim'
);
$stmt->execute($baseParams);
$resumo = $stmt->fetch() ?: [];
$totalSintomas = (int) ($resumo['total'] ?? 0);
$diasComRegistro = (int) ($resumo['dias_com_registro'] ?? 0);

$stmt = $pdo->prepare(
    'SELECT tipo_sintoma, COUNT(*) AS quantidade,
            SUM(CASE WHEN intensidade = \'Leve\' THEN 1 ELSE 0 END) AS leves,
            SUM(CASE WHEN intensidade = \'Moderada\' THEN 1 ELSE 0 END) AS moderados,
            SUM(CASE WHEN intensidade = \'Intensa\' THEN 1 ELSE 0 END) AS intensos
     FROM sintomas
     WHERE Chave = :usuario AND data_registro BETWEEN :inicio AND :fim
     GROUP BY tipo_sintoma
     ORDER BY quantidade DESC, tipo_sintoma ASC'
);
$stmt->execute($baseParams);
$porSintoma = $stmt->fetchAll();

$stmt = $pdo->prepare(
    'SELECT id_sintoma, tipo_sintoma, intensidade, data_registro
     FROM sintomas
     WHERE Chave = :usuario AND data_registro BETWEEN :inicio AND :fim
     ORDER BY data_registro DESC, id_sintoma DESC
     LIMIT 250'
);
$stmt->execute($baseParams);
$registrosSintomas = $stmt->fetchAll();

$humores = [];
$mediaHumor = null;
if ($incluirHumor) {
    $stmt = $pdo->prepare(
        'SELECT tipo_humor, nivel_humor, data_registro
         FROM humor
         WHERE Chave = :usuario AND data_registro BETWEEN :inicio AND :fim
         ORDER BY data_registro DESC, id_humor DESC
         LIMIT 250'
    );
    $stmt->execute($baseParams);
    $humores = $stmt->fetchAll();
    if ($humores) {
        $soma = 0;
        $validos = 0;
        foreach ($humores as $registroHumor) {
            if ($registroHumor['nivel_humor'] !== null) {
                $soma += (int) $registroHumor['nivel_humor'];
                $validos++;
            }
        }
        $mediaHumor = $validos > 0 ? round($soma / $validos, 1) : null;
    }
}

$nome = trim((string) ($user['Nome'] ?? 'Usuária Velary'));
$faixaPeriodo = (new DateTimeImmutable($inicio))->format('d/m/Y') . ' a ' . (new DateTimeImmutable($fim))->format('d/m/Y');
$maxSintoma = 1;
foreach ($porSintoma as $linha) {
    $maxSintoma = max($maxSintoma, (int) $linha['quantidade']);
}
function relatorioDataPt(?string $data): string
{
    if (!$data) return '—';
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $data);
    return $date ? $date->format('d/m/Y') : $data;
}

?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#fff6fa">
  <title>Meus relatórios | Velary</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Nunito+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/relatorios.css">
  <link rel="stylesheet" href="css/velary-glass-mobile.css">
</head>
<body class="velary-report-page">
<header class="report-header no-print">
  <a class="report-brand" href="index.php" aria-label="Velary, página inicial"><span class="brand-flower" aria-hidden="true">✿</span><span>Velary</span></a>
  <nav aria-label="Navegação principal">
    <a href="index.php">Início</a>
    <a href="acompanhamento.php">Meu acompanhamento</a>
    <a class="active" href="relatorios.php">Relatórios</a>
    <a href="perfil.php">Meu perfil</a>
  </nav>
</header>

<main class="report-shell">
  <section class="report-intro no-print">
    <p class="eyebrow">SEU HISTÓRICO, ORGANIZADO</p>
    <h1>Meus relatórios</h1>
    <p>Reúna seus registros para observar o histórico e, se desejar, conversar sobre eles em uma consulta.</p>
  </section>

  <section class="filter-card no-print" aria-labelledby="filter-title">
    <div class="card-heading">
      <span class="heading-icon" aria-hidden="true">♡</span>
      <div><h2 id="filter-title">Escolha o período</h2><p>O relatório é montado somente com os dados desta conta.</p></div>
    </div>
    <?php if ($erroFiltro !== ''): ?><p class="notice notice-warning" role="alert"><?= h($erroFiltro) ?></p><?php endif; ?>
    <form class="filter-form" method="get" action="relatorios.php">
      <label>Data inicial<input type="date" name="inicio" value="<?= h($inicio) ?>" max="<?= h($hoje->format('Y-m-d')) ?>" required></label>
      <label>Data final<input type="date" name="fim" value="<?= h($fim) ?>" max="<?= h($hoje->format('Y-m-d')) ?>" required></label>
      <label class="check-option"><input type="checkbox" name="incluir_humor" value="1" <?= $incluirHumor ? 'checked' : '' ?>> Incluir meus registros de humor</label>
      <button class="button button-primary" type="submit">Atualizar relatório</button>
    </form>
    <p class="privacy-note"><strong>Privacidade:</strong> o diário emocional não é incluído automaticamente. Você pode escolher se deseja incluir apenas os registros de humor.</p>
  </section>

  <section class="report-document" id="report-document" aria-labelledby="report-title">
    <div class="report-doc-header">
      <div>
        <p class="eyebrow">VELARY · SAÚDE FEMININA</p>
        <h2 id="report-title">Resumo dos sintomas</h2>
        <p class="report-subtitle">Relatório pessoal de <?= h($nome) ?> · Período: <?= h($faixaPeriodo) ?></p>
      </div>
      <div class="report-mark" aria-hidden="true">V</div>
    </div>

    <div class="metrics-grid">
      <article class="metric-card"><span>Total de registros</span><strong><?= $totalSintomas ?></strong><small>no período selecionado</small></article>
      <article class="metric-card"><span>Dias com registros</span><strong><?= $diasComRegistro ?></strong><small>dias diferentes</small></article>
      <article class="metric-card"><span>Intensos</span><strong><?= (int) ($resumo['intensos'] ?? 0) ?></strong><small>marcados como intensos</small></article>
    </div>

    <section class="report-section" aria-labelledby="symptom-summary-title">
      <div class="section-heading"><div><p class="eyebrow">VISÃO GERAL</p><h3 id="symptom-summary-title">Sintomas registrados</h3></div><span class="section-count"><?= $totalSintomas ?> <?= $totalSintomas === 1 ? 'registro' : 'registros' ?></span></div>
      <?php if (!$porSintoma): ?>
        <div class="empty-state"><span aria-hidden="true">🌷</span><strong>Nenhum sintoma registrado neste período.</strong><p>Quando você fizer registros no acompanhamento, eles aparecerão aqui.</p></div>
      <?php else: ?>
        <div class="chart-list">
          <?php foreach ($porSintoma as $linha): $quantidade = (int) $linha['quantidade']; $largura = max(4, (int) round(($quantidade / $maxSintoma) * 100)); ?>
            <div class="chart-row">
              <div class="chart-label"><strong><?= h((string) $linha['tipo_sintoma']) ?></strong><span><?= $quantidade ?> <?= $quantidade === 1 ? 'vez' : 'vezes' ?></span></div>
              <div class="chart-track" role="img" aria-label="<?= h((string) $linha['tipo_sintoma']) ?>: <?= $quantidade ?> registros"><span style="width: <?= $largura ?>%"></span></div>
              <small class="chart-detail">Leves: <?= (int) $linha['leves'] ?> · Moderados: <?= (int) $linha['moderados'] ?> · Intensos: <?= (int) $linha['intensos'] ?></small>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <section class="report-section" aria-labelledby="timeline-title">
      <div class="section-heading"><div><p class="eyebrow">LINHA DO TEMPO</p><h3 id="timeline-title">Detalhamento dos registros</h3></div></div>
      <?php if (!$registrosSintomas): ?>
        <p class="muted">Não há registros de sintomas para exibir neste período.</p>
      <?php else: ?>
        <div class="table-wrap"><table class="report-table"><thead><tr><th>Data</th><th>Sintoma</th><th>Intensidade informada</th></tr></thead><tbody>
          <?php foreach ($registrosSintomas as $registro): ?>
            <tr><td><?= h(relatorioDataPt((string) $registro['data_registro'])) ?></td><td><?= h((string) $registro['tipo_sintoma']) ?></td><td><span class="intensity-tag intensity-<?= strtolower(h((string) $registro['intensidade'])) ?>"><?= h((string) $registro['intensidade']) ?></span></td></tr>
          <?php endforeach; ?>
        </tbody></table></div>
        <?php if (count($registrosSintomas) >= 250): ?><p class="muted">Foram exibidos os 250 registros mais recentes do período. Reduza o intervalo para consultar uma parte menor do histórico.</p><?php endif; ?>
      <?php endif; ?>
    </section>

    <?php if ($incluirHumor): ?>
      <section class="report-section" aria-labelledby="mood-title">
        <div class="section-heading"><div><p class="eyebrow">OPCIONAL · SELECIONADO POR VOCÊ</p><h3 id="mood-title">Registros de humor</h3></div></div>
        <?php if (!$humores): ?><p class="muted">Nenhum registro de humor neste período.</p><?php else: ?>
          <p class="mood-summary">Média dos níveis informados: <strong><?= $mediaHumor !== null ? h((string) $mediaHumor) . ' de 5' : 'não disponível' ?></strong>. Esta média é apenas um resumo matemático dos registros, não uma avaliação de saúde mental.</p>
          <div class="table-wrap"><table class="report-table"><thead><tr><th>Data</th><th>Como se sentiu</th><th>Nível informado</th></tr></thead><tbody>
            <?php foreach ($humores as $humor): ?><tr><td><?= h(relatorioDataPt((string) $humor['data_registro'])) ?></td><td><?= h((string) $humor['tipo_humor']) ?></td><td><?= h((string) $humor['nivel_humor']) ?>/5</td></tr><?php endforeach; ?>
          </tbody></table></div>
        <?php endif; ?>
      </section>
    <?php endif; ?>

    <section class="report-section consultation-notes" aria-labelledby="notes-title">
      <p class="eyebrow">PARA SUA PRÓXIMA CONVERSA COM A EQUIPE DE SAÚDE</p>
      <h3 id="notes-title">Perguntas e observações que desejo levar</h3>
      <p class="muted">Este espaço é preenchido por você e será incluído apenas no PDF gerado nesta sessão. Não é salvo no banco.</p>
      <textarea class="consultation-text" id="consultation-notes" rows="4" maxlength="2000" placeholder="Ex.: quando os sintomas começaram? O que gostaria de perguntar na consulta?"></textarea>
      <div class="print-notes" id="print-notes" aria-live="polite"></div>
    </section>

    <footer class="report-disclaimer">
      <strong>Importante:</strong> este documento é um resumo dos registros feitos pela usuária no Velary. Não é laudo, diagnóstico ou prontuário médico. A intensidade corresponde à opção selecionada no momento do registro. Leve suas dúvidas a um profissional de saúde.
      <p>Gerado em <?= h($hoje->format('d/m/Y')) ?> · Velary — Saúde feminina em todas as fases da vida.</p>
    </footer>
  </section>

  <div class="report-actions no-print">
    <button class="button button-primary" type="button" id="print-report"><span aria-hidden="true">↓</span> Baixar / imprimir PDF</button>
    <a class="button button-secondary" href="acompanhamento.php">Voltar ao acompanhamento</a>
  </div>
</main>

<nav class="mobile-bottom-nav no-print" aria-label="Navegação inferior">
  <a href="index.php"><span aria-hidden="true">⌂</span><small>Início</small></a>
  <a href="acompanhamento.php"><span aria-hidden="true">♡</span><small>Meu ciclo</small></a>
  <a class="active" href="noticias.php"><span aria-hidden="true">▤</span><small>Aprender</small></a>
  <a href="saude.php"><span aria-hidden="true">＋</span><small>Saúde</small></a>
  <a href="perfil.php"><span aria-hidden="true">◯</span><small>Perfil</small></a>
</nav>

<script>
(() => {
  const button = document.getElementById('print-report');
  const textarea = document.getElementById('consultation-notes');
  const output = document.getElementById('print-notes');
  if (!button || !textarea || !output) return;
  button.addEventListener('click', () => {
    output.textContent = textarea.value.trim() || 'Nenhuma observação adicionada.';
    document.body.classList.add('printing-report');
    window.print();
  });
  window.addEventListener('afterprint', () => document.body.classList.remove('printing-report'));
})();
</script>
</body>
</html>
