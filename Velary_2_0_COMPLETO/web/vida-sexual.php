<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/app.php';
enforcePhaseAccess('vida-sexual');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Guia educativo sobre contracepção, prevenção de IST, PrEP, PEP e testagem gratuita pelo SUS.">
  <title>Vida sexual e cuidados | Velary</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    body { background:#fff8fa; color:#44363b; font-family:Arial,sans-serif; line-height:1.7; }
    main { max-width:900px; margin:36px auto; padding:24px; }
    header,.bloco { background:#fff; border:1px solid #f2dce4; border-radius:16px; padding:24px; margin-bottom:18px; }
    header { display:flex; justify-content:space-between; gap:16px; }
    a { color:#a92059; } h1,h2 { color:#a92059; }
    li { margin:8px 0; }

    .vida-sexual .atalhos { display:flex; flex-wrap:wrap; gap:10px; margin-top:20px; }
    .vida-sexual .atalhos a { display:inline-flex; padding:9px 14px; border:1px solid #f0cbd9; border-radius:999px; background:#fff7fa; font-weight:700; text-decoration:none; }
    .vida-sexual .cartoes { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:14px; margin:16px 0; }
    .vida-sexual .cartao { padding:18px; border:1px solid #f0dce5; border-radius:14px; background:#fff9fb; }
    .vida-sexual .cartao h3 { margin:0 0 8px; color:#a92059; }
    .vida-sexual .alerta-urgente { border-left:5px solid #bd3157; background:#fff2f4; }
    .vida-sexual .alerta-urgente h2 { margin-top:0; }
    .vida-sexual .rotulo { display:inline-block; margin-bottom:8px; padding:3px 9px; border-radius:999px; background:#fbe5ed; color:#8d1746; font-size:.82rem; font-weight:700; }
    .vida-sexual details { padding:14px 0; border-bottom:1px solid #f0dce5; }
    .vida-sexual details:last-child { border-bottom:0; }
    .vida-sexual summary { color:#8d1746; font-weight:700; cursor:pointer; }
    .vida-sexual .nota-local { color:#65545d; font-size:.95rem; }
    .vida-sexual .lista-metodos { columns:2; padding-left:22px; }
    @media(max-width:600px) { .vida-sexual .lista-metodos { columns:1; } }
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
  <main class="tema-conteudo vida-sexual">
    <section class="bloco">
      <span class="rotulo">Guia educativo • acesso pelo SUS</span>
      <h1>Vida sexual e cuidados</h1>
      <p>Informação, respeito aos limites e acesso à saúde ajudam cada pessoa a fazer escolhas com autonomia. Consentimento deve ser livre e contínuo: qualquer pessoa pode dizer não ou mudar de ideia a qualquer momento.</p>
      <p>Use os atalhos para encontrar um assunto. A UBS pode orientar sobre contracepção e prevenção; a rede local informa onde há testagem e atendimento.</p>
      <nav class="atalhos" aria-label="Atalhos desta página">
        <a href="#metodos">Métodos contraceptivos</a>
        <a href="#prevencao">Prevenção de IST</a>
        <a href="#prep-pep">PrEP e PEP</a>
        <a href="#testes">Testes rápidos</a>
        <a href="#emergencia">Pílula do dia seguinte</a>
        <a href="#duvidas">Perguntas frequentes</a>
      </nav>
    </section>

    <section class="bloco" id="metodos">
      <h2>Métodos contraceptivos disponíveis no SUS</h2>
      <p>A equipe de saúde pode explicar as opções, seus benefícios e limites, e ajudar você a escolher com autonomia. Na rede pública podem estar disponíveis:</p>
      <ul class="lista-metodos">
        <li>DIU de cobre;</li>
        <li>implante subdérmico;</li>
        <li>pílulas anticoncepcionais;</li>
        <li>anticoncepcionais injetáveis;</li>
        <li>preservativos internos e externos;</li>
        <li>contracepção oral de emergência;</li>
        <li>laqueadura e vasectomia, conforme critérios legais e avaliação.</li>
      </ul>
      <p>A oferta e o caminho de acesso podem variar entre os serviços. Procure a UBS para conversar sobre planejamento reprodutivo. Apenas preservativos ajudam também a reduzir o risco de IST; combinar camisinha com outro método contraceptivo oferece dupla proteção.</p>
      <p><a href="https://www.gov.br/saude/pt-br/assuntos/saude-de-a-a-z/s/saude-da-mulher/saude-sexual-e-reprodutiva/contracepcao" target="_blank" rel="noopener noreferrer">Ver a lista oficial de métodos contraceptivos do Ministério da Saúde</a>.</p>
    </section>

    <section class="bloco" id="prevencao">
      <h2>Prevenção de IST</h2>
      <div class="cartoes">
        <article class="cartao">
          <h3>Preservativos</h3>
          <p>As camisinhas externas e internas ajudam a prevenir várias IST e também podem evitar gravidez. São distribuídas gratuitamente em serviços públicos de saúde.</p>
        </article>
        <article class="cartao">
          <h3>Testagem e vacinação</h3>
          <p>Testes e vacinas fazem parte das estratégias de prevenção. A equipe de saúde pode orientar sobre quais são indicados e onde estão disponíveis.</p>
        </article>
        <article class="cartao">
          <h3>Prevenção combinada</h3>
          <p>É possível combinar diferentes estratégias conforme a necessidade de cada pessoa, incluindo preservativos, testagem, PrEP ou PEP com orientação profissional.</p>
        </article>
      </div>
      <p>Para saber onde retirar preservativos ou buscar orientação, pergunte na UBS ou ligue para o Disque Saúde 136.</p>
      <p><a href="https://www.gov.br/saude/pt-br/assuntos/saude-de-a-a-z/a/aids-hiv/prevencao" target="_blank" rel="noopener noreferrer">Saiba mais sobre prevenção combinada no SUS</a>.</p>
    </section>

    <section class="bloco" id="prep-pep">
      <h2>PrEP e PEP: qual é a diferença?</h2>
      <div class="cartoes">
        <article class="cartao">
          <span class="rotulo">Antes de uma possível exposição</span>
          <h3>PrEP</h3>
          <p>É uma estratégia com medicamentos para prevenir o HIV antes de uma possível exposição, após avaliação e acompanhamento por uma equipe de saúde. É oferecida gratuitamente pelo SUS para pessoas que possam se beneficiar.</p>
          <p><strong>A PrEP previne HIV, mas não evita gravidez nem protege contra outras IST.</strong></p>
          <a href="https://www.gov.br/saude/pt-br/assuntos/saude-de-a-a-z/a/aids-hiv/prep" target="_blank" rel="noopener noreferrer">Informações oficiais sobre PrEP</a>
        </article>
        <article class="cartao alerta-urgente">
          <span class="rotulo">Depois de uma possível exposição</span>
          <h3>PEP — atendimento urgente</h3>
          <p>A PEP é uma medida de emergência que precisa ser avaliada por profissionais de saúde. Deve começar o mais rápido possível e, no máximo, até 72 horas após a exposição.</p>
          <p><strong>Se isso aconteceu com você, procure atendimento agora; não espere sintomas.</strong></p>
          <a href="https://www.gov.br/saude/pt-br/assuntos/saude-de-a-a-z/a/aids-hiv/pep" target="_blank" rel="noopener noreferrer">Como buscar atendimento para PEP</a>
        </article>
      </div>
    </section>

    <section class="bloco" id="testes">
      <h2>Testes rápidos pelo SUS</h2>
      <p>O SUS oferece testes para HIV, sífilis e hepatites B e C. Eles podem ser encontrados em UBS, Centros de Testagem e Aconselhamento (CTA) e outros serviços da rede. A equipe pode orientar sobre o momento adequado para testar e os próximos passos.</p>
      <p>Se houve uma exposição recente, procure orientação mesmo sem sintomas. Um resultado reagente deve ser avaliado conforme o protocolo de confirmação do serviço.</p>
      <p class="nota-local">Não sabe onde ir? Consulte a rede local ou ligue para o Disque Saúde 136. A oferta de serviços pode variar conforme o município.</p>
      <p><a href="https://www.gov.br/aids/pt-br/assuntos/testes-rapidos-1/onde-encontrar" target="_blank" rel="noopener noreferrer">Consultar onde encontrar testes rápidos</a>.</p>
    </section>

    <section class="bloco" id="emergencia">
      <h2>Pílula do dia seguinte pelo SUS</h2>
      <p>A contracepção oral de emergência, conhecida como pílula do dia seguinte, faz parte dos métodos oferecidos pelo SUS. Pode ser considerada após relação sem proteção ou falha do método contraceptivo. Procure uma UBS ou outro serviço de saúde o quanto antes para receber orientação sobre a opção e a disponibilidade local.</p>
      <p>É um recurso de emergência: não substitui um método de uso regular e não protege contra IST. Se a situação envolveu violência sexual, procure atendimento de saúde com urgência e peça acolhimento.</p>
      <p><a href="https://www.gov.br/saude/pt-br/assuntos/saude-de-a-a-z/s/saude-da-mulher/saude-sexual-e-reprodutiva/contracepcao" target="_blank" rel="noopener noreferrer">Ler sobre contracepção de emergência no SUS</a>.</p>
    </section>

    <section class="bloco" id="duvidas">
      <h2>Perguntas frequentes</h2>
      <details>
        <summary>A PrEP evita gravidez ou outras IST?</summary>
        <p>Não. A PrEP é uma estratégia de prevenção ao HIV. Converse com a equipe de saúde sobre preservativos e métodos contraceptivos para outras necessidades.</p>
      </details>
      <details>
        <summary>A pílula do dia seguinte protege contra IST?</summary>
        <p>Não. Ela é contracepção de emergência para reduzir o risco de gravidez após uma relação sem proteção ou falha do método. Para prevenção de IST, busque orientação sobre preservativos, testagem e outras estratégias.</p>
      </details>
      <details>
        <summary>Onde posso fazer um teste rápido?</summary>
        <p>Procure uma UBS, CTA ou outro serviço da rede local. Se precisar localizar um serviço, ligue para o Disque Saúde 136.</p>
      </details>
      <details>
        <summary>O que fazer se a camisinha romper ou houver uma exposição de risco?</summary>
        <p>Procure atendimento de saúde o quanto antes para conversar sobre prevenção de gravidez e avaliar se a PEP é indicada. Para PEP contra HIV, o prazo máximo para iniciar é de 72 horas.</p>
      </details>
      <details>
        <summary>Como escolher um método contraceptivo?</summary>
        <p>Marque uma conversa na UBS. A equipe pode explicar opções e ajudar você a considerar suas preferências e necessidades individuais.</p>
      </details>
    </section>
  </main>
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
