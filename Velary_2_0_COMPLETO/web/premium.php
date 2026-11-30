<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/app.php';
enforcePhaseAccess('premium');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Conheça ideias em estudo para recursos complementares do Velary Premium.">
  <title>Ideias para o Velary Premium | Velary</title>
  <link rel="stylesheet" href="css/marca-dagua.css">
  <link rel="stylesheet" href="css/pagina-tema.css">
  <style>
    .etiqueta { display:inline-block; margin-bottom:10px; color:#a92059; font-size:.82rem; font-weight:800; letter-spacing:.07em; text-transform:uppercase; }
    .premium-intro,.premium-card,.premium-free,.premium-note { padding:clamp(22px,4vw,34px); border:1px solid #f0dce5; border-radius:20px; background:rgba(255,255,255,.96); box-shadow:0 8px 24px rgba(109,39,64,.05); margin-bottom:20px; }
    .premium-intro { background:linear-gradient(125deg,#fff,#fff0f6); }
    .premium-intro h1 { margin:0 0 12px; color:#a92059; font:700 clamp(2.2rem,5vw,3.2rem)/1.12 'Cormorant Garamond',Georgia,serif; }
    .premium-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(225px,1fr)); gap:16px; }
    .premium-card h2,.premium-free h2 { margin:0 0 10px; color:#a92059; font:700 1.45rem 'Cormorant Garamond',Georgia,serif; }
    .premium-card p,.premium-free p,.premium-note p { margin:0; color:#665760; }
    .premium-free { border-left:5px solid #4e8d70; }
    .premium-free ul { margin-bottom:0; }
    .premium-note { background:#fff6f9; }
    .premium-links { display:flex; flex-wrap:wrap; gap:12px; margin-top:22px; }
    .premium-links a { display:inline-flex; align-items:center; border-radius:999px; padding:10px 16px; background:#a92059; color:white !important; font-weight:800; text-decoration:none !important; }
    .premium-links a.secondary { background:#fff; border:1px solid #e8c6d3; color:#a92059 !important; }
  </style>
  <link rel="stylesheet" href="css/velary-bootstrap-compat.css">
</head>
<body class="pagina-tema">
  <header class="tema-cabecalho">
    <div class="tema-cabecalho-interno">
      <a href="index.php" class="tema-marca">Velary</a>
      <nav class="tema-nav" aria-label="Navegação da página">
        <a href="temas.php">Todos os temas</a>
        <a href="index.php">Início</a>
      </nav>
    </div>
  </header>
  <main class="tema-conteudo">
    <section class="premium-intro">
      <span class="etiqueta">Ideias em estudo • sem cobrança</span>
      <h1>Um Velary Premium para facilitar sua rotina</h1>
      <p>Estamos estudando recursos opcionais para ajudar a organizar informações e conteúdos. Esta página apresenta possibilidades: não há plano ativo, pagamento, conta ou serviço Premium disponível neste protótipo.</p>
    </section>

    <section class="premium-free">
      <h2>O essencial continua acessível</h2>
      <p>A proposta do Velary é manter gratuitas e acessíveis as informações educativas, os conteúdos de prevenção, as orientações para encontrar atendimento no SUS e os avisos de urgência.</p>
      <ul>
        <li>Páginas educativas sobre os temas do Velary;</li>
        <li>informações de prevenção e acesso a serviços públicos;</li>
        <li>artigos, notícias e vídeos com fontes;</li>
        <li>orientações para procurar ajuda em situações urgentes.</li>
      </ul>
    </section>

    <section class="premium-grid" aria-label="Possíveis recursos futuros">
      <article class="premium-card">
        <h2>Favoritos e trilhas de leitura</h2>
        <p>Salvar conteúdos para ler depois e seguir caminhos organizados por tema, fase da vida ou dúvida.</p>
      </article>
      <article class="premium-card">
        <h2>Caderno pessoal de autocuidado</h2>
        <p>Organizar anotações e observações escolhidas pela própria pessoa, com opção clara de editar e apagar registros.</p>
      </article>
      <article class="premium-card">
        <h2>Preparar uma consulta</h2>
        <p>Reunir perguntas e notas pessoais em um resumo para levar à consulta. O material não seria diagnóstico nem relatório clínico.</p>
      </article>
      <article class="premium-card">
        <h2>Lembretes configuráveis</h2>
        <p>Criar lembretes definidos pela própria pessoa para consultas ou rotinas. O Velary não definiria tratamento, dose ou conduta.</p>
      </article>
    </section>

    <section class="premium-note">
      <h2>Privacidade e cuidado vêm primeiro</h2>
      <p>Antes de lançar qualquer recurso que guarde ou sincronize informações de saúde, o projeto precisa definir proteção adequada, consentimento claro, controle de exclusão e transparência sobre o uso dos dados. O Velary não oferece diagnóstico automatizado nem recomendações clínicas por inteligência artificial.</p>
    </section>

    <div class="premium-links">
      <a href="temas.php">Explorar temas</a>
      <a class="secondary" href="index.php">Voltar ao início</a>
    </div>
  </main>
  <footer class="rodape-tema">
    <a href="index.php">Início</a>
    <a href="temas.php">Todos os temas</a>
    <a href="noticias.php">Artigos e notícias</a>
    <a href="videos.php">Vídeos</a>
    <a href="premium.php" aria-current="page">Ideias Premium</a>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/velary-media-fallback.js" defer></script>
</body>
</html>
