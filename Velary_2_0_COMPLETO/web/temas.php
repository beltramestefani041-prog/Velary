<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/app.php';
$user = contentViewer();
$primeiraMenstruacao = isFirstMenstruation($user);
$flash = takeFlash();
$temas = [
    ['primeiro-ciclo.php', 'Primeiro ciclo e menarca', 'Puberdade, primeira menstruação, higiene, ciclo e mudanças do corpo.', '✿', true],
    ['corpo.php', 'Conheça seu corpo', 'Anatomia reprodutiva, útero, endométrio e variações anatômicas em demonstrações.', '♡', true],
    ['prevencao.php', 'Prevenção e exames', 'Vacina HPV, prevenção do câncer do colo do útero e das mamas.', '＋', true],
    ['saude-integral.php', 'Saúde integral', 'Prevenção, autocuidado, saúde íntima e bem-estar.', '♡', true],
    ['vida-sexual.php', 'Saúde sexual e consentimento', 'Informação sobre prevenção, métodos e cuidado individual.', '☼', false],
    ['endometriose.php', 'Endometriose', 'Informações sobre sintomas, investigação e acompanhamento profissional.', '＋', false],
    ['sop.php', 'SOP', 'Conheça a síndrome dos ovários policísticos e a avaliação profissional.', '✧', false],
    ['tentantes.php', 'Tentantes e fertilidade', 'Fertilidade, planejamento reprodutivo e cuidados antes da gestação.', '♡', false],
    ['gestacao.php', 'Gestação', 'Pré-natal, gravidez e cuidado durante essa fase.', '❀', false],
    ['menopausa.php', 'Climatério e menopausa', 'Mudanças, sintomas e cuidados durante essa etapa da vida.', '☾', false],
    ['maturidade.php', 'Maturidade', 'Saúde, qualidade de vida e autocuidado ao longo do tempo.', '❋', false],
];
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#fff8fb">
  <title>Temas | Velary</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Nunito+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/marca-dagua.css"><link rel="stylesheet" href="css/velary-bootstrap-compat.css">
  <style>
    :root{--pink:#d63378;--deep:#791a43;--muted:#796773;--line:#f0dce5;--bg:#fff8fb}*{box-sizing:border-box}body{margin:0;background:var(--bg);color:#45353c;font-family:'Nunito Sans',Arial,sans-serif;line-height:1.65}
    header{background:#fff;border-bottom:1px solid var(--line)}.bar{width:min(1120px,calc(100% - 36px));min-height:76px;margin:auto;display:flex;align-items:center;justify-content:space-between;gap:18px;flex-wrap:wrap}.brand{font:800 1.6rem Georgia,serif;color:var(--deep);text-decoration:none}nav{display:flex;gap:16px;flex-wrap:wrap}nav a{color:#45353c;text-decoration:none;font-weight:800}
    main{width:min(1120px,calc(100% - 36px));margin:50px auto 70px}.eyebrow{color:var(--deep);font-size:.78rem;font-weight:900;letter-spacing:.12em;text-transform:uppercase}h1,h2{font-family:'Cormorant Garamond',Georgia,serif;color:var(--deep);line-height:1.1}h1{font-size:clamp(2.3rem,5vw,3.6rem);margin:.35rem 0}.intro{max-width:800px;margin-bottom:28px}.intro p{color:var(--muted)}
    .notice{padding:16px 18px;border:1px solid #efc5d7;border-radius:14px;background:#fff0f6;margin:18px 0;color:#6c2947}.flash{padding:12px 16px;border-radius:12px;background:#eef8f2;border:1px solid #bcdcc7;color:#245b3b;margin-bottom:16px}
    .grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}.topic{display:flex;flex-direction:column;min-height:210px;padding:22px;border:1px solid var(--line);border-radius:18px;background:#fff;color:inherit;text-decoration:none;box-shadow:0 8px 24px #6d27400a;transition:.2s}.topic:hover{transform:translateY(-3px);box-shadow:0 12px 30px #6d274018}.icon{font-size:28px;color:var(--pink)}.topic h2{font-size:1.6rem;margin:12px 0 6px}.topic p{color:var(--muted);margin:0 0 16px}.action{margin-top:auto;color:var(--pink);font-weight:900}
    .always{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-top:24px}.always a{background:#fff;border:1px solid var(--line);border-radius:16px;padding:18px;text-decoration:none;color:#45353c}.always strong{display:block;color:var(--deep);font-size:1.05rem}.always span{color:var(--muted);font-size:.9rem}
    @media(max-width:850px){.grid{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:560px){.bar{padding:14px 0;align-items:flex-start;flex-direction:column}main{margin-top:32px}.grid,.always{grid-template-columns:1fr}}
  </style>
</head>
<body>
<header><div class="bar"><a class="brand" href="index.php">Velary</a><nav aria-label="Navegação principal"><a href="index.php">Início</a><a href="noticias.php">Artigos educativos</a><a href="videos.php">Vídeos</a><a href="saude.php">Saúde e serviços</a><?php if($user): ?><a href="acompanhamento.php">Acompanhamento</a><a href="perfil.php">Meu perfil</a><?php else: ?><a href="cadastro.php?login=1">Entrar</a><?php endif; ?></nav></div></header>
<main>
  <?php if ($flash): ?><div class="flash" role="status"><?= h($flash['message']) ?></div><?php endif; ?>
  <section class="intro"><span class="eyebrow">Informação, acolhimento e autocuidado</span><h1>Temas para acompanhar você</h1><p>Explore conteúdos em páginas próprias. O Velary organiza os temas de acordo com a fase de vida escolhida no perfil, sem esconder orientações de saúde importantes.</p></section>
  <?php if($primeiraMenstruacao): ?><div class="notice"><strong>Seu espaço: primeira menstruação.</strong> Aqui você encontra conteúdos sobre puberdade, ciclo, autocuidado e saúde. Artigos, vídeos adequados e serviços de saúde seguem disponíveis. Temas especializados ficam reservados para outras fases do perfil.</div><?php endif; ?>
  <section class="grid" aria-label="Temas de saúde feminina">
    <?php foreach($temas as [$url,$titulo,$descricao,$icone,$permitido]): if($primeiraMenstruacao && !$permitido) continue; ?>
      <a class="topic" href="<?= h($url) ?>"><span class="icon" aria-hidden="true"><?= h($icone) ?></span><h2><?= h($titulo) ?></h2><p><?= h($descricao) ?></p><span class="action">Acessar página →</span></a>
    <?php endforeach; ?>
  </section>
  <?php if (($user['fase_vida'] ?? '') === 'gestacao'): ?><section class="always" aria-label="Ferramentas da gestação"><a href="gravidez-acompanhamento.php"><strong>Meu bebê semana a semana</strong><span>Registre a DUM e explore a linha do tempo da gestação.</span></a><a href="consultas.php"><strong>Minhas consultas</strong><span>Organize pré-natal, exames e retornos.</span></a><a href="parceiro.php"><strong>Integração com parceiro(a)</strong><span>Compartilhe consultas escolhidas com consentimento.</span></a></section><?php endif; ?>
  <section class="always" aria-label="Conteúdos e serviços disponíveis para todos"><a href="noticias.php"><strong>Artigos educativos</strong><span>Leia conteúdos organizados e acessíveis.</span></a><a href="videos.php"><strong>Vídeos educativos</strong><span>Aprenda com materiais audiovisuais.</span></a><a href="saude.php"><strong>Onde buscar atendimento</strong><span>Encontre UBS, UPA 24h, hospitais e canais de apoio.</span></a></section>
</main>
</body></html>
