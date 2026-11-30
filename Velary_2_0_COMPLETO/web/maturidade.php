<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/app.php';
enforcePhaseAccess('maturidade');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maturidade | Velary</title>
    <link rel="stylesheet" href="home.css">
    <style>
        .conteudo-detalhado {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.02);
        }
        .btn-voltar {
            display: inline-block;
            margin-bottom: 30px;
            text-decoration: none;
            color: #d15b7d;
            font-weight: bold;
            font-size: 1rem;
            transition: transform 0.2s;
        }
        .btn-voltar:hover {
            transform: translateX(-5px);
        }
        .banner-fase {
            text-align: center;
            padding: 40px 20px;
            background: linear-gradient(135deg, #f5f5f5 0%, #ececec 100%);
            border-radius: 15px;
            margin-bottom: 40px;
        }
        .banner-fase h1 {
            color: #4a4a4a;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        .artigo-secao {
            margin-bottom: 40px;
        }
        .artigo-secao h2 {
            color: #d15b7d;
            font-size: 1.6rem;
            margin-bottom: 20px;
            border-left: 4px solid #FCC1D6;
            padding-left: 15px;
        }
        .artigo-secao p {
            font-size: 1.05rem;
            line-height: 1.8;
            color: #555;
            margin-bottom: 15px;
        }
        .box-plenitude {
            background-color: #f9f9f9;
            padding: 25px;
            border-radius: 15px;
            border: 1px solid #eeeeee;
            margin: 20px 0;
        }
        .box-plenitude h3 {
            color: #d15b7d;
            margin-bottom: 10px;
        }
    </style>
    <link rel="stylesheet" href="css/marca-dagua.css">
    <link rel="stylesheet" href="css/pagina-tema.css">
  <link rel="stylesheet" href="css/velary-bootstrap-compat.css">
</head>
<body class="pagina-tema">

    <header class="tema-cabecalho">
  <div class="tema-cabecalho-interno">
    <a href="index.php" class="tema-marca">Velary</a>
    <nav class="tema-nav" aria-label="Navegação da página temática">
      <a href="temas.php">Todos os temas</a>
      <a href="index.php">Início</a>
    </nav>
  </div>
</header>

    <main class="conteudo-detalhado">
        
        <a href="index.php" class="btn-voltar">← Voltar para a Página Inicial</a>

        <div class="banner-fase">
            <h1>Maturidade</h1>
            <p>Informações gerais sobre bem-estar e autocuidado ao longo da maturidade.</p>
        </div>

        <section class="artigo-secao">
            <h2>Saúde e bem-estar ao longo da maturidade</h2>
            <p>As necessidades e experiências podem variar conforme a história, a rotina e a etapa de vida de cada pessoa. Esta página reúne informações gerais sobre prevenção, qualidade de vida e autocuidado.</p>
            <p>Para conteúdos específicos sobre climatério e menopausa, acesse a página <a href="menopausa.php">Climatério e menopausa</a>.</p>
        </section>

        <section class="artigo-secao">
            <h2>Informação para suas escolhas</h2>
            <div class="box-plenitude">
                <h3>Conheça as informações disponíveis</h3>
                <p>Use os conteúdos como ponto de partida para organizar dúvidas e conversar com profissionais de saúde sobre suas necessidades.</p>
            </div>
        </section>

        <section class="artigo-secao">
            <h2>Autocuidado e acompanhamento</h2>
            <p>O autocuidado pode incluir atenção à saúde física e emocional, relações de apoio e acompanhamento profissional quando necessário. As orientações devem considerar a realidade e as necessidades de cada pessoa.</p>
            <p>O Velary reúne informações para apoiar o conhecimento e o autocuidado. Para sintomas ou dúvidas individuais, converse com um profissional de saúde.</p>
        </section>

    </main>

    <a href="https://wa.me/5542998178060?text=Olá!%20Gostaria%20de%20saber%20mais%20sobre%20o%20Velary." class="whatsapp-flutuante" target="_blank">
        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp Velary" style="width: 35px; height: 35px; display: block;">
    </a>

  <aside class="aviso-educativo-padrao" role="note"><strong>Informação importante:</strong> este conteúdo é educativo e não substitui consulta, diagnóstico ou tratamento individual. Para orientações sobre o seu caso, converse com um profissional de saúde.</aside>
  <footer class="rodape-tema" aria-label="Links do Velary">
    <a href="index.php">Início</a>
    <a href="temas.php">Todos os temas</a>
    <a href="noticias.php">Artigos e notícias</a>
    <a href="videos.php">Vídeos</a>
    <a href="premium.php">Ideias Premium</a>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/velary-media-fallback.js" defer></script>
</body>
</html>
