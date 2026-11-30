<!doctype html>
<html lang="pt-BR">
<head>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#fff8fb">
  <title>Privacidade | Velary</title>
  <link rel="stylesheet" href="css/acompanhamento.css">
  <link rel="stylesheet" href="css/velary-bootstrap-compat.css">
</head>
<body class="acompanhamento">
  <main class="auth-card pagina-privacidade">
    <a class="marca" href="index.php">Velary</a>
    <p class="etiqueta">Privacidade</p>
    <h1>Sobre os dados nesta demonstração</h1>
    <div class="aviso-privacidade nota-demo">
      <strong>Esta versão é uma demonstração acadêmica local.</strong> O cadastro, a autenticação, o perfil e os registros de acompanhamento desta entrega são persistidos no banco MySQL local <code>velary</code>. A foto de perfil é armazenada como arquivo em <code>uploads/perfis</code>, e somente o caminho é registrado na tabela <code>usuario</code>. Algumas experiências educativas e elementos de interface continuam usando o armazenamento do próprio navegador. Use exclusivamente dados fictícios durante a apresentação.
    </div>

    <h2>O que aparece nas telas</h2>
    <p>O cadastro guarda nome, e-mail, data de nascimento e hash da senha; a senha não é armazenada em texto puro. O módulo de acompanhamento conectado grava ciclos, sintomas, humor e diário emocional, vinculados à conta autenticada. O perfil guarda informações opcionais como altura, peso e observações. As demais telas educativas não passam automaticamente a persistir todos os seus formulários nesta entrega.</p>
    <p>O filtro por estado e município usa as listas oficiais do IBGE. As buscas nos mapas ficam bloqueadas até que uma região seja aplicada ou a localização atual seja autorizada. A opção “Lembrar minha região e endereço neste navegador” salva essa escolha somente neste navegador e pode ser desmarcada ou removida. No jogo da primeira menstruação, as respostas individuais não são armazenadas; o avatar, as roupinhas desbloqueadas e os pontos semanais ficam apenas no navegador e podem ser apagados pelo controle do avatar. O ranking atual é demonstrativo e não publica os resultados. Se você escolher “Usar localização atual”, o navegador pede autorização; as coordenadas ficam apenas na página e nunca são salvas pelo Velary. O endereço ou as coordenadas só são compartilhados com o Google Maps quando você abre um mapa. Os resultados precisam ser confirmados com o serviço antes do deslocamento.</p>

    <h2>Cuidados e limites desta demonstração</h2>
    <p>Datas do ciclo e sintomas dizem respeito à saúde. A LGPD classifica dados referentes à saúde como dados pessoais sensíveis, que exigem cuidado especial. Esta entrega é destinada a demonstração local com dados fictícios; antes de qualquer uso real, deverão ser definidos finalidade, hipótese legal, política de retenção, controles de acesso, backup e procedimentos de consulta e exclusão.</p>
    <p>Se o localizador for incorporado a um produto real, o Velary deverá explicar com clareza o uso da localização, pedir autorização antes de acessá-la, limitar a coleta ao necessário e permitir a busca sem salvar a região. Nesta demonstração, o endereço lembrado fica no armazenamento local do navegador, separado dos dados do perfil.</p>

    <p class="links-legais">
      <a href="https://www.gov.br/anpd/pt-br/documentos-e-publicacoes/glossario-anpd" target="_blank" rel="noopener noreferrer">Glossário da ANPD</a>
      ·
      <a href="https://www.gov.br/mdr/pt-br/acesso-a-informacao/perguntas-frequentes/perguntas-e-respostas-frequentes-sobre-lgpd/quais-principios-devem-nortear-o" target="_blank" rel="noopener noreferrer">Princípios da LGPD</a>
    </p>
    <p><a href="cadastro.php">Voltar ao acesso</a> · <a href="index.php">Início</a></p>
  </main>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/velary-media-fallback.js" defer></script>
</body>
</html>
