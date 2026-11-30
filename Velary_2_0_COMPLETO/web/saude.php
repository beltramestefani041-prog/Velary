<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/app.php';
$user = contentViewer();
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#fff8fb"><meta name="description" content="Encontre UBS, postos de saúde, UPAs 24 horas e canais de apoio."><title>Saúde e serviços | Velary</title><link rel="stylesheet" href="css/marca-dagua.css"><link rel="stylesheet" href="css/velary-bootstrap-compat.css">
<style>
:root{--pink:#d63378;--deep:#791a43;--muted:#796773;--line:#f0dce5;--bg:#fff8fb}*{box-sizing:border-box}body{margin:0;background:var(--bg);color:#45353c;font:16px/1.65 'Nunito Sans',Arial,sans-serif}header{display:flex;align-items:center;justify-content:space-between;gap:18px;flex-wrap:wrap;padding:16px max(20px,calc((100% - 1120px)/2));background:#fff;border-bottom:1px solid var(--line)}a{color:var(--deep)}.brand{font:800 1.7rem Georgia,serif;text-decoration:none}nav{display:flex;gap:16px;flex-wrap:wrap}nav a{text-decoration:none;font-weight:800}main{width:min(1120px,calc(100% - 36px));margin:42px auto 70px}.hero{padding:clamp(24px,5vw,44px);border:1px solid #efd0de;border-radius:24px;background:linear-gradient(130deg,#fff 0%,#fff0f6 100%);box-shadow:0 12px 28px #a9205910}.eyebrow{color:var(--deep);font-size:.78rem;font-weight:900;letter-spacing:.12em;text-transform:uppercase}h1,h2,h3{color:var(--deep);font-family:Georgia,serif;line-height:1.2}h1{font-size:clamp(2.3rem,5vw,3.6rem);margin:8px 0}.hero p{max-width:760px;color:var(--muted)}.emergency{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin:20px 0}.emergency a{display:flex;flex-direction:column;gap:5px;padding:18px;border:1px solid var(--line);border-radius:16px;background:#fff;text-decoration:none;min-height:120px}.emergency strong{font-size:1.55rem;color:var(--deep)}.emergency span{font-size:.9rem;color:var(--muted)}.emergency .important{border-color:#e6a4a4;background:#fff8f8}.panel{padding:24px;border:1px solid var(--line);border-radius:20px;background:#fff;box-shadow:0 8px 24px #6d27400a;margin-top:20px}.panel h2{font-size:1.8rem;margin:0 0 8px}.panel p{color:var(--muted)}.form-grid{display:grid;grid-template-columns:2fr 1fr 2fr;gap:12px;align-items:end}.field{display:grid;gap:6px}.field label{font-weight:800;color:#55424b;font-size:.9rem}.field input,.field select{width:100%;min-height:46px;border:1px solid #dec6d1;border-radius:10px;padding:10px 12px;background:#fff;color:#45353c;font:inherit}.btn{display:inline-flex;align-items:center;justify-content:center;min-height:46px;padding:10px 17px;border:0;border-radius:999px;background:var(--pink);color:#fff;font-weight:900;text-decoration:none;cursor:pointer}.btn:hover{background:var(--deep);color:#fff}.services{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-top:18px}.service{display:flex;flex-direction:column;gap:8px;padding:18px;border:1px solid var(--line);border-radius:16px;background:#fff}.service strong{color:var(--deep);font-size:1.05rem}.service span{color:var(--muted);font-size:.9rem}.service a{margin-top:auto;align-self:flex-start;font-weight:900}.note{margin-top:18px;padding:15px 18px;border-left:4px solid var(--pink);border-radius:10px;background:#fff0f6;color:#665760}.muted{font-size:.85rem;color:var(--muted)}.footer-links{display:flex;flex-wrap:wrap;gap:14px;margin-top:22px}.footer-links a{font-weight:800}
@media(max-width:800px){.form-grid{grid-template-columns:1fr 1fr}.form-grid .field:first-child{grid-column:1/-1}.services{grid-template-columns:1fr 1fr}}@media(max-width:560px){header{align-items:flex-start;flex-direction:column}main{margin-top:28px}.emergency,.services,.form-grid{grid-template-columns:1fr}.form-grid .field:first-child{grid-column:auto}}
</style></head>
<body><header><a class="brand" href="index.php">Velary</a><nav aria-label="Navegação principal"><a href="index.php">Início</a><a href="temas.php">Temas</a><a href="noticias.php">Artigos</a><a href="videos.php">Vídeos</a><?php if($user): ?><a href="acompanhamento.php">Acompanhamento</a><a href="perfil.php">Meu perfil</a><?php else: ?><a href="cadastro.php?login=1">Entrar</a><?php endif; ?></nav></header>
<main>
<section class="hero"><span class="eyebrow">Você não precisa procurar sozinha</span><h1>Onde encontrar cuidado</h1><p>Use esta área para localizar UBS, postos de saúde, UPAs 24 horas, hospitais e serviços de apoio na sua região. A busca abre os resultados em um serviço de mapas; confira endereço, telefone e horário diretamente com a unidade antes de sair.</p></section>
<section class="emergency" aria-label="Canais de urgência e apoio">
<a class="important" href="tel:192"><strong>192 · SAMU</strong><span>Urgência e emergência em saúde. Gratuito, 24 horas, todos os dias.</span></a>
<a href="tel:180"><strong>180 · Ligue 180</strong><span>Orientação e rede de atendimento à mulher. Gratuito, 24 horas.</span></a>
<a href="tel:190"><strong>190 · Polícia Militar</strong><span>Em caso de violência em andamento ou risco imediato.</span></a>
</section>
<section class="panel" aria-labelledby="titulo-busca"><h2 id="titulo-busca">Encontre serviços perto de você</h2><p>Informe a cidade e, se souber, o estado e o bairro. O Velary não salva essa informação: ela é usada apenas para montar o link de busca que você escolher abrir.</p>
<form id="form-local" class="form-grid"><div class="field"><label for="cidade">Cidade</label><input id="cidade" name="cidade" type="text" maxlength="100" placeholder="Ex.: Ponta Grossa" required autocomplete="address-level2"></div><div class="field"><label for="uf">UF</label><select id="uf" name="uf"><option value="">Selecione</option><?php foreach(['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'] as $uf): ?><option value="<?= h($uf) ?>"><?= h($uf) ?></option><?php endforeach; ?></select></div><div class="field"><label for="bairro">Bairro ou endereço (opcional)</label><input id="bairro" name="bairro" type="text" maxlength="150" placeholder="Ex.: Centro" autocomplete="street-address"></div><button class="btn" type="submit">Aplicar região</button></form>
<p class="muted" id="local-status" aria-live="polite">Digite a cidade para habilitar as buscas. Nenhuma localização será armazenada.</p>
<div class="services" aria-label="Categorias de serviços"><article class="service"><strong>UBS e postos de saúde</strong><span>Consultas, prevenção, vacinação e acompanhamento.</span><a data-map="UBS ou posto de saúde" href="#" aria-disabled="true" tabindex="-1">Buscar UBS ↗</a></article>
<article class="service"><strong>UPA 24 horas</strong><span>Serviços de pronto atendimento; confirme a unidade e a classificação de risco.</span><a data-map="UPA 24 horas" href="#" aria-disabled="true" tabindex="-1">Buscar UPA 24h ↗</a></article>
<article class="service"><strong>Hospitais e pronto-socorros</strong><span>Para localizar serviços hospitalares da região.</span><a data-map="hospital pronto-socorro" href="#" aria-disabled="true" tabindex="-1">Buscar hospital ↗</a></article>
<article class="service"><strong>CAPS</strong><span>Centros de Atenção Psicossocial e apoio em saúde mental.</span><a data-map="CAPS centro de atenção psicossocial" href="#" aria-disabled="true" tabindex="-1">Buscar CAPS ↗</a></article>
<article class="service"><strong>Farmácias públicas</strong><span>Busque farmácias municipais e unidades de dispensação do SUS.</span><a data-map="farmácia municipal SUS" href="#" aria-disabled="true" tabindex="-1">Buscar farmácia ↗</a></article>
<article class="service"><strong>Rede de atendimento à mulher</strong><span>Delegacias especializadas, centros de referência e serviços de acolhimento.</span><a href="https://www.gov.br/mulheres/pt-br/ligue180" target="_blank" rel="noopener noreferrer">Consultar rede oficial ↗</a></article></div>
</section>
<section class="panel"><h2>Informação importante</h2><p>O Velary não confirma vagas, plantões ou disponibilidade em tempo real. Uma busca por “UPA 24 horas” não garante que o resultado esteja aberto: confirme o funcionamento no canal oficial da unidade ou da prefeitura. Em emergência de saúde, ligue 192.</p><p>O SAMU 192 funciona 24 horas por dia, todos os dias, conforme o Ministério da Saúde. O Ligue 180 também funciona 24 horas e oferece orientação sobre a rede de atendimento à mulher. <a href="https://www.gov.br/saude/pt-br/composicao/saes/samu-192/" target="_blank" rel="noopener noreferrer">Fonte: Ministério da Saúde</a> · <a href="https://www.gov.br/mulheres/pt-br/ligue180" target="_blank" rel="noopener noreferrer">Fonte: Ministério das Mulheres</a>.</p></section>
<div class="footer-links"><a href="noticias.php">Artigos educativos</a><a href="videos.php">Vídeos educativos</a><a href="temas.php">Temas</a></div>
</main>
<script>
(() => {
  const form = document.getElementById('form-local');
  const city = document.getElementById('cidade');
  const uf = document.getElementById('uf');
  const district = document.getElementById('bairro');
  const status = document.getElementById('local-status');
  const links = [...document.querySelectorAll('[data-map]')];
  let appliedRegion = '';
  const updateLinks = () => {
    const cityValue = city.value.trim();
    if (!cityValue) { appliedRegion = ''; }
    const region = [district.value.trim(), cityValue, uf.value, 'Brasil'].filter(Boolean).join(', ');
    links.forEach(link => {
      if (!appliedRegion) { link.href = '#'; link.setAttribute('aria-disabled','true'); link.tabIndex = -1; return; }
      const url = new URL('https://www.google.com/maps/search/');
      url.searchParams.set('api','1');
      url.searchParams.set('query', `${link.dataset.map} ${region}`);
      link.href = url.toString(); link.setAttribute('aria-disabled','false'); link.tabIndex = 0;
    });
  };
  form.addEventListener('submit', event => {
    event.preventDefault();
    if (!city.value.trim()) { status.textContent = 'Informe uma cidade para habilitar as buscas.'; return; }
    appliedRegion = [city.value.trim(),uf.value].filter(Boolean).join(' - ');
    updateLinks();
    status.textContent = `Região aplicada: ${appliedRegion}. Os dados ficam somente nesta página e não são enviados ao Velary.`;
  });
  [city,uf,district].forEach(el=>el.addEventListener('input',()=>{if(appliedRegion){appliedRegion='';updateLinks();status.textContent='A região mudou. Clique em “Aplicar região” para atualizar os links.';}}));
  updateLinks();
})();
</script></body></html>
