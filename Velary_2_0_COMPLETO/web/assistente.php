<!doctype html>
<html lang="pt-BR">
<head>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#fff8fb">
  <meta name="description" content="Interface demonstrativa do futuro assistente Velary.">
  <title>Assistente Velary | Em preparação</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Nunito+Sans:wght@400;600;700;800&display=swap">
  <link rel="stylesheet" href="css/acompanhamento.css">
  <link rel="stylesheet" href="css/velary-bootstrap-compat.css">
</head>
<body class="acompanhamento">
  <main class="auth-card">
    <a class="marca" href="index.php" aria-label="Voltar ao início do Velary">Velary</a>
    <p class="etiqueta">Em preparação</p>
    <h1>Assistente Velary</h1>
    <p>Esta é uma prévia da interface. A conversa ainda não usa inteligência artificial e não recebe nem guarda mensagens.</p>

    <section class="painel" aria-labelledby="titulo-status-assistente">
      <h2 id="titulo-status-assistente">A conversa ainda não está ativa</h2>
      <p>Enquanto o assistente não estiver conectado, você pode consultar os conteúdos e serviços que já existem no Velary.</p>
      <div class="aviso-privacidade nota-demo" role="note">
        Quando estiver disponível, o assistente deverá oferecer informação educativa. Ele não substitui avaliação, diagnóstico ou tratamento de profissionais de saúde.
      </div>
      <fieldset class="formulario" disabled aria-describedby="aviso-campo-assistente">
        <label for="mensagem-assistente">Escreva sua pergunta</label>
        <textarea id="mensagem-assistente" rows="3" placeholder="A conversa estará disponível em uma etapa futura."></textarea>
        <button class="botao" type="button">Enviar pergunta</button>
        <small id="aviso-campo-assistente">Este campo está desativado; nenhuma mensagem será enviada.</small>
      </fieldset>
    </section>

    <section class="painel" aria-labelledby="titulo-links-assistente">
      <h2 id="titulo-links-assistente">Acessos úteis</h2>
      <ul>
        <li><a href="temas.php">Explorar temas e fases da jornada</a></li>
        <li><a href="atendimento.php">Preparar uma consulta</a></li>
        <li><a href="saude.php#direitos-e-protecao">Encontrar serviços, direitos e apoio</a></li>
        <li><a href="tentantes.php">Ver fertilidade e planejamento reprodutivo</a></li>
      </ul>
    </section>

    <p><a href="temas.php">Voltar aos temas</a> · <a href="index.php">Início</a></p>
  </main>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/velary-media-fallback.js" defer></script>
</body>
</html>
