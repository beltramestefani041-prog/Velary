<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/app.php';
$pdo = velaryPdo();
$user = requirePhase($pdo, 'gestacao', 'gestação');
$flash = takeFlash();
$erro = '';
$hojeLocal = (new DateTimeImmutable('today', new DateTimeZone('America/Sao_Paulo')))->format('Y-m-d');
$ready = (int) $pdo->query("SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='velary_gestacao'")->fetchColumn() === 1;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    if (!$ready) {
        $erro = 'A estrutura do acompanhamento gestacional ainda não foi criada. Execute database/03_velary20_gestacao_parceria_consultas.sql no banco velary.';
    } else {
        try {
            $dumRaw = trim((string) ($_POST['data_ultima_menstruacao'] ?? ''));
            $dum = validDateOrNull($dumRaw);
            $obs = trim((string) ($_POST['observacoes'] ?? ''));
            if ($dum === null) throw new RuntimeException('Informe uma data válida para o primeiro dia da última menstruação.');
            if ($dum > $hojeLocal) throw new RuntimeException('A data não pode estar no futuro.');
            if (textLength($obs) > 3000) throw new RuntimeException('As observações devem ter até 3.000 caracteres.');
            $pdo->beginTransaction();
            $deactivate = $pdo->prepare('UPDATE velary_gestacao SET ativa=0 WHERE id_usuario=? AND ativa=1');
            $deactivate->execute([(int) $user['Chave']]);
            $insert = $pdo->prepare('INSERT INTO velary_gestacao (id_usuario,data_ultima_menstruacao,observacoes,ativa) VALUES (?,?,?,1)');
            $insert->execute([(int) $user['Chave'], $dum, $obs !== '' ? $obs : null]);
            $pdo->commit();
            flash('Início da gestação salvo. A semana é calculada a partir da data informada; confirme a datação no pré-natal.');
            redirectTo('gravidez-acompanhamento.php');
        } catch (RuntimeException $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $erro = $e->getMessage();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            error_log('[Velary gestação] ' . $e->getMessage());
            $erro = 'Não foi possível salvar os dados. Confira se a migração 03 foi executada no banco velary.';
        }
    }
}
$gestacao = null;
if ($ready) {
    $stmt = $pdo->prepare('SELECT * FROM velary_gestacao WHERE id_usuario=? AND ativa=1 ORDER BY id_gestacao DESC LIMIT 1');
    $stmt->execute([(int) $user['Chave']]);
    $gestacao = $stmt->fetch() ?: null;
}
$week = 0; $dayPart = 0; $dpp = null; $progress = 0;
if ($gestacao) {
    $tz = new DateTimeZone('America/Sao_Paulo');
    $dumDate = new DateTimeImmutable((string) $gestacao['data_ultima_menstruacao'], $tz);
    $today = new DateTimeImmutable('today', $tz);
    $elapsed = max(0, (int) $dumDate->diff($today)->days);
    $week = intdiv($elapsed, 7);
    $dayPart = $elapsed % 7;
    $dpp = $dumDate->modify('+280 days')->format('d/m/Y');
    $progress = min(100, (int) round(($week * 7 + $dayPart) / 280 * 100));
}
$flash = $flash ?: takeFlash();
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#fff8fb"><title>Meu bebê semana a semana | Velary</title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Nunito+Sans:wght@400;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="css/velary-2.css"></head>
<body class="v2-page"><header class="v2-header"><div class="v2-nav"><a class="v2-brand" href="index.php">Velary</a><nav class="v2-links"><a href="gestacao.php">Gestação</a><a href="consultas.php">Minhas consultas</a><a href="parceiro.php">Meu parceiro(a)</a><a href="saude.php">Onde buscar ajuda</a><a href="perfil.php">Meu perfil</a></nav></div></header>
<main class="v2-main"><section class="v2-hero"><span class="v2-eyebrow">Uma semana de cada vez</span><h1 class="v2-title">Acompanhe a jornada do bebê.</h1><p class="v2-lead">Registre a data da última menstruação e explore uma demonstração visual do desenvolvimento por semana. As comparações de tamanho são aproximadas e educativas — não substituem ultrassom nem avaliação do pré-natal.</p><div class="v2-actions"><a class="v2-btn" href="consultas.php">Organizar consultas</a><a class="v2-btn ghost" href="parceiro.php">Convidar parceiro(a)</a></div></section>
<?php if($flash): ?><div class="v2-success" role="status"><?= h($flash['message']) ?></div><?php endif; ?><?php if($erro!==''): ?><div class="v2-error" role="alert"><?= h($erro) ?></div><?php endif; ?>
<?php if(!$ready): ?><div class="v2-note"><strong>Falta uma etapa no banco.</strong> Execute uma vez o arquivo <code>database/03_velary20_gestacao_parceria_consultas.sql</code> no schema <code>velary</code>. Ele cria somente tabelas novas e não apaga seus registros.</div><?php endif; ?>
<section class="v2-grid two"><article class="v2-card"><span class="v2-tag">Seu registro</span><h2>Data de referência</h2><p>Use o primeiro dia da última menstruação (DUM). A equipe do pré-natal pode ajustar a idade gestacional conforme a avaliação e o ultrassom.</p><form class="v2-form" method="post" action="gravidez-acompanhamento.php"><?= csrfField() ?><label for="dum">Primeiro dia da última menstruação</label><input id="dum" name="data_ultima_menstruacao" type="date" max="<?= h($hojeLocal) ?>" value="<?= h($gestacao['data_ultima_menstruacao'] ?? '') ?>" required><label for="obs-gestacao">Observações (opcional)</label><textarea id="obs-gestacao" name="observacoes" maxlength="3000" placeholder="Anote dúvidas para levar à consulta."><?= h($gestacao['observacoes'] ?? '') ?></textarea><button class="v2-btn" type="submit" <?= !$ready?'disabled':'' ?>>Salvar acompanhamento</button></form></article>
<article class="v2-card"><span class="v2-tag">Sua linha do tempo</span><h2>Idade gestacional</h2><?php if($gestacao): ?><div class="v2-stat"><?= $week ?> semanas e <?= $dayPart ?> dias</div><p>Data provável do parto estimada: <strong><?= h($dpp) ?></strong></p><div class="v2-progress" aria-label="Progresso ilustrativo de 40 semanas"><span style="width:<?= $progress ?>%"></span></div><p class="v2-muted">O cálculo é aproximado a partir da DUM. A datação pode ser ajustada pela equipe de saúde.</p><?php else: ?><div class="v2-stat">Vamos começar</div><p>Salve a DUM ao lado para ver a semana estimada e a linha do tempo.</p><?php endif; ?></article></section>
<section class="v2-card" style="margin-top:20px"><span class="v2-tag">Demonstração interativa · semana a semana</span><h2>Veja como o bebê cresce</h2><p>Arraste o controle para navegar pela gestação. As frutas são comparações aproximadas usadas para ajudar a visualizar a escala, não medidas exatas.</p><div class="v2-grid two"><div><div class="v2-baby-display"><div class="v2-week-number" id="week-label"><?= $week ?> semanas</div><svg class="v2-anatomy" viewBox="0 0 280 190" role="img" aria-label="Ilustração simbólica do bebê em desenvolvimento, não em escala real" style="max-width:280px;height:180px"><defs><radialGradient id="wombGlow"><stop stop-color="#fff"/><stop offset="1" stop-color="#f8dce8"/></radialGradient></defs><circle cx="140" cy="95" r="82" fill="url(#wombGlow)"/><path d="M63 111 C56 47 109 18 152 28 C211 41 226 115 190 156" fill="none" stroke="#e7a2bd" stroke-width="8" stroke-linecap="round" opacity=".6"/><g id="baby-figure" transform="translate(140 95) scale(.18)"><path d="M-4 -19 C31 -43 62 -14 56 14 C51 42 28 59 0 48 C-25 39 -36 11 -24 -12 C-18 -22 -10 -25 -4 -19Z" fill="#b74d79"/><circle cx="-7" cy="-39" r="25" fill="#e49ab8" stroke="#9c3c66" stroke-width="5"/><path d="M-18 -4 Q-53 12 -40 40 M18 1 Q48 15 35 38 M-6 36 Q-21 60 -8 74" fill="none" stroke="#9c3c66" stroke-width="9" stroke-linecap="round"/><path d="M-1 12 Q18 27 5 43" fill="none" stroke="#f7d6e3" stroke-width="5" stroke-linecap="round"/></g></svg><div class="v2-fruit" id="fruit-emoji" aria-hidden="true">🌾</div><h3 id="fruit-label">Grão de arroz</h3><p id="fruit-description">Até quatro semanas, o bebê é muito pequeno, com tamanho aproximado ao de um grão de arroz.</p></div><label for="week-slider" style="display:block;margin-top:18px;font-weight:900;color:var(--v-deep)">Explorar a semana: <output id="week-output"><?= $week ?></output></label><input class="v2-range" id="week-slider" type="range" min="0" max="42" step="1" value="<?= min(42,$week) ?>"><div style="display:flex;justify-content:space-between" class="v2-muted"><span>Início</span><span>40 semanas</span><span>42+</span></div></div><div class="v2-card" style="background:#fff8fb"><h3 id="baby-stage-title">O que está acontecendo?</h3><p id="baby-stage-detail">No começo, o desenvolvimento está em fase muito inicial. O pré-natal acompanha a saúde da gestante e o desenvolvimento do bebê.</p><p class="v2-note" style="margin-bottom:0">A figura do bebê e as frutas são ilustrações educativas e não estão em escala real. O crescimento varia e é acompanhado pela equipe e pelos exames indicados.</p></div></div></section>
<section class="v2-grid two" style="margin-top:20px"><article class="v2-card"><span class="v2-card-icon">♡</span><h2>Consultas e exames</h2><p>Guarde datas, profissionais, especialidades, local e observações para levar ao pré-natal.</p><a class="v2-btn" href="consultas.php">Abrir agenda de consultas</a></article><article class="v2-card"><span class="v2-card-icon">✧</span><h2>Compartilhe essa jornada</h2><p>Convide seu parceiro ou parceira para acompanhar as consultas que você escolher compartilhar.</p><a class="v2-btn ghost" href="parceiro.php">Configurar parceria</a></article></section>
<div class="v2-note"><strong>Quando buscar ajuda:</strong> sangramento vaginal, dor forte, febre, perda de líquido, dor de cabeça intensa, alterações visuais ou redução dos movimentos do bebê em fases em que eles já são percebidos precisam de orientação imediata da equipe ou serviço de saúde. Em emergência, ligue 192.</div>
<footer class="v2-footer">Referência de desenvolvimento e comparações de tamanho: <a href="https://www.gov.br/saude/pt-br/assuntos/saude-de-a-a-z/s/saude-da-mulher/publicacoes/caderneta-brasileira-da-gestante.pdf/view" target="_blank" rel="noopener noreferrer">Caderneta Brasileira da Gestante — Ministério da Saúde</a>. O acompanhamento digital não substitui o pré-natal.</footer>
</main><script>
(()=>{const data=[
{min:0,max:4,fruit:'🌾',label:'Grão de arroz',desc:'Até quatro semanas, a Caderneta Brasileira da Gestante compara o tamanho a um grão de arroz.',title:'Início do desenvolvimento',detail:'A idade gestacional é contada a partir do primeiro dia da última menstruação. Nas primeiras semanas, a fecundação e a implantação acontecem nesse período inicial.'},
{min:5,max:13,fruit:'🍋',label:'Limão (comparação ao fim do 3º mês)',desc:'Ao final do terceiro mês, o tamanho é descrito como semelhante ao de um limão.',title:'Formação e mudanças rápidas',detail:'Estruturas e órgãos estão em desenvolvimento. Ao fim do terceiro mês, o bebê já pode realizar movimentos, ainda que a gestante geralmente não os perceba.'},
{min:14,max:16,fruit:'🍊',label:'Laranja',desc:'A partir de 14 semanas, a Caderneta usa a comparação com uma laranja.',title:'Movimentos observáveis no ultrassom',detail:'Os movimentos corporais já podem ser observados no ultrassom. O acompanhamento verifica a evolução da gestação.'},
{min:17,max:18,fruit:'🥭',label:'Manga',desc:'Entre 17 e 18 semanas: cerca de 17 a 20 cm e 200 a 250 gramas, aproximadamente.',title:'Crescimento em curso',detail:'O bebê cresce e os movimentos seguem se desenvolvendo. As medidas são referências médias, não previsão individual.'},
{min:19,max:24,fruit:'🍈',label:'Mamão pequeno',desc:'Entre 20 e 24 semanas, a Caderneta indica cerca de 26 cm e aproximadamente 500 gramas.',title:'Movimentos e períodos de descanso',detail:'Os movimentos podem ficar mais perceptíveis ao longo dessa fase, com períodos de atividade e descanso.'},
{min:25,max:32,fruit:'🍍',label:'Abacaxi',desc:'Entre 25 e 32 semanas: aproximadamente 34 a 43 cm e 1 a 2 kg.',title:'Ganho de peso e amadurecimento',detail:'O bebê ganha peso, o cérebro e os pulmões continuam se desenvolvendo e há acúmulo de gordura que ajuda na regulação da temperatura após o nascimento.'},
{min:33,max:36,fruit:'🍈',label:'Melão',desc:'Entre 33 e 36 semanas: cerca de 44 a 48 cm e 2,3 a 2,8 kg.',title:'Preparação para o nascimento',detail:'Os órgãos estão próximos da maturidade funcional. A posição do bebê e o plano de parto devem ser conversados com a equipe.'},
{min:37,max:42,fruit:'🍉',label:'Melancia',desc:'Entre 37 e 42 semanas: cerca de 48 a 52 cm e 3 a 4 kg.',title:'Reta final',detail:'As referências da Caderneta indicam essa faixa de tamanho ao final da gestação. O momento e a via do parto dependem da avaliação profissional.'}
];const range=document.getElementById('week-slider');if(!range)return;const $=id=>document.getElementById(id);function update(){const w=Number(range.value),s=data.find(x=>w>=x.min&&w<=x.max)||data[0];$('week-output').textContent=w;$('week-label').textContent=`${w} ${w===1?'semana':'semanas'}`;$('fruit-emoji').textContent=s.fruit;$('fruit-label').textContent=s.label;$('fruit-description').textContent=s.desc;$('baby-stage-title').textContent=s.title;$('baby-stage-detail').textContent=s.detail;const scale=Math.min(.96,Math.max(.16,.18+(w/42)*.78));$('baby-figure').setAttribute('transform',`translate(140 95) scale(${scale.toFixed(2)})`);}range.addEventListener('input',update);update();})();
</script></body></html>
