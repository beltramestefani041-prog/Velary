<!DOCTYPE html>
<html lang="pt-br">
<head>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Primeiro ciclo e menarca | Velary</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background-color: #fff5f7; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333; padding-bottom: 60px; }
        .container { max-width: 1100px; margin: 0 auto; padding: 0 20px; }

        /* Cabeçalho */
        header { background-color: #ffffff; border-bottom: 1px solid #ffe3e8; padding: 15px 0; margin-bottom: 30px; box-shadow: 0 2px 8px rgba(201, 74, 112, 0.05); }
        .header-top { display: flex; align-items: center; justify-content: space-between; }
        .logo { font-size: 1.4rem; font-weight: bold; color: #c94a70; text-decoration: none; }
        .btn-voltar { color: #555; text-decoration: none; font-weight: 600; font-size: 0.9rem; }

        /* Banner Principal com Imagem Ampliada */
        .hero-banner { 
            background: linear-gradient(135deg, #ffffff, #fff0f3); 
            border: 1px solid #ffe3e8; 
            border-radius: 16px; 
            padding: 30px; 
            margin-bottom: 30px; 
            display: flex;
            align-items: center;
            gap: 25px;
            flex-wrap: wrap;
        }
        .hero-text { flex: 1; min-width: 280px; }
        .hero-banner h1 { color: #c94a70; font-size: 2rem; margin-bottom: 8px; }
        .hero-banner p { color: #666; font-size: 1rem; line-height: 1.5; }
        
        .img-expansivel { 
            cursor: pointer; 
            transition: transform 0.2s, box-shadow 0.2s; 
            border-radius: 10px;
            border: 1px solid #ffd0da;
        }
        .img-expansivel:hover { 
            transform: scale(1.02); 
            box-shadow: 0 8px 20px rgba(201, 74, 112, 0.2); 
        }

        .hero-img { width: 320px; max-width: 100%; height: auto; object-fit: contain; }

        /* Grid das Ferramentas Interativas */
        .interativo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .card-ferramenta { background: #ffffff; border: 1px solid #ffe3e8; border-radius: 12px; padding: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.02); }
        .card-ferramenta h2 { color: #c94a70; font-size: 1.2rem; margin-bottom: 15px; }

        /* Formulários e Inputs */
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 0.85rem; font-weight: bold; color: #555; margin-bottom: 5px; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 10px; border: 1px solid #ffd0da; border-radius: 8px; font-family: inherit; font-size: 0.9rem; outline: none; background-color: #fffcfd; }
        .form-group input:focus, .form-group textarea:focus { border-color: #c94a70; }
        .btn-salvar { background-color: #c94a70; color: white; border: none; padding: 10px 15px; border-radius: 8px; font-weight: bold; cursor: pointer; width: 100%; transition: background 0.2s; margin-bottom: 8px; }
        .btn-salvar:hover { background-color: #b03d5f; }
        .btn-secundario { background-color: #fff0f3; color: #c94a70; border: 1px solid #ffd0da; }
        .btn-secundario:hover { background-color: #ffe3e8; }

        /* Lista de Lembretes */
        .lista-consultas { list-style: none; margin-top: 10px; }
        .lista-consultas li { background: #fff0f3; padding: 8px 12px; border-radius: 6px; font-size: 0.85rem; margin-bottom: 6px; color: #444; border-left: 3px solid #c94a70; }

        /* Seções Educativas */
        .secao-guia { background: #ffffff; border: 1px solid #ffe3e8; border-radius: 12px; padding: 25px; margin-bottom: 25px; }
        .secao-guia h2 { color: #c94a70; font-size: 1.4rem; margin-bottom: 15px; border-bottom: 2px solid #fff0f3; padding-bottom: 8px; }
        
        .grid-dicas { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px; }
        .card-dica { background: #fffcfd; border: 1px solid #ffd0da; border-radius: 12px; padding: 20px; display: flex; flex-direction: column; }
        
        .card-dica img { 
            width: 100%; 
            height: auto; 
            max-height: 380px; 
            object-fit: contain; 
            background-color: #fff;
            margin-bottom: 15px; 
        }
        .dica-instrucao { font-size: 0.75rem; color: #c94a70; text-align: center; margin-top: -10px; margin-bottom: 12px; font-weight: bold; }

        .card-dica h3 { color: #d6456a; font-size: 1.05rem; margin-bottom: 8px; }
        .card-dica ul { list-style: square; padding-left: 18px; font-size: 0.88rem; color: #555; line-height: 1.5; }
        .card-dica p { font-size: 0.88rem; color: #555; line-height: 1.5; }
        .video-pratico { display: block; width: 100%; aspect-ratio: 16 / 9; margin-top: 12px; border: 0; border-radius: 12px; background: #21191c; }

        /* Alerta de Sinais de Atenção */
        .alerta-medico { background-color: #fff3cd; border: 1px solid #ffeeba; border-radius: 12px; padding: 20px; margin-top: 20px; }
        .alerta-medico h3 { color: #856404; font-size: 1.1rem; margin-bottom: 8px; }
        .alerta-medico ul { padding-left: 20px; font-size: 0.88rem; color: #856404; }

        /* Destaque SUS & Prevenção */
        .destaque-sus { background-color: #f0f7ff; border: 1px solid #cce3ff; border-radius: 12px; padding: 20px; margin-top: 20px; }
        .destaque-sus h3 { color: #0056b3; font-size: 1.1rem; margin-bottom: 8px; }
        .destaque-sus p { font-size: 0.9rem; color: #333; line-height: 1.5; }

        /* MODAL / LIGHTBOX */
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            padding-top: 40px;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.85);
        }
        .modal-conteudo {
            margin: auto;
            display: block;
            max-width: 90%;
            max-height: 85vh;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(255,255,255,0.2);
        }
        .modal-fechar {
            position: absolute;
            top: 15px;
            right: 30px;
            color: #fff;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
        }

        /* Mini jogo de mitos e verdades */
        .jogo-card { grid-column: 1 / -1; gap: 18px; }
        .jogo-introducao { display: flex; align-items: center; gap: 22px; flex-wrap: wrap; }
        .jogo-ilustracao { flex: 0 1 280px; }
        .jogo-ilustracao img { display: block; width: 100%; max-height: 245px; object-fit: contain; }
        .jogo-intro-texto { flex: 1 1 280px; }
        .jogo-intro-texto h3 { color: #a92059; font-size: 1.3rem; margin-bottom: 8px; }
        .jogo-intro-texto p { color: #665760; line-height: 1.6; }
        .jogo-mitos { padding: 20px; border: 1px solid #f0dce5; border-radius: 16px; background: linear-gradient(135deg,#fff9fb,#fff); }
        .jogo-progresso { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 8px; color: #796773; font-size: .88rem; font-weight: 700; }
        .jogo-barra { height: 9px; overflow: hidden; border-radius: 99px; background: #f8e5ed; }
        .jogo-barra span { display: block; width: 0; height: 100%; border-radius: inherit; background: linear-gradient(90deg,#d63378,#f19aba); transition: width .25s ease; }
        .jogo-pergunta { margin: 20px 0 16px; color: #791a43; font-size: 1.15rem; line-height: 1.45; }
        .jogo-opcoes { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 12px; }
        .jogo-opcoes button,.jogo-acao { min-height: 48px; padding: 11px 18px; border: 1px solid #d63378; border-radius: 12px; background: #fff; color: #a92059; font: inherit; font-weight: 800; cursor: pointer; transition: background .18s,color .18s,transform .18s; }
        .jogo-opcoes button:hover:not(:disabled),.jogo-acao:hover { transform: translateY(-1px); background: #fff0f5; }
        .jogo-opcoes button:focus-visible,.jogo-acao:focus-visible { outline: 3px solid #f2cadb; outline-offset: 2px; }
        .jogo-opcoes button:disabled { opacity: .62; cursor: default; }
        .jogo-opcoes button[data-resposta="Verdade"] { background: #d63378; color: #fff; }
        .jogo-opcoes button[data-resposta="Verdade"]:hover:not(:disabled) { background: #a92059; }
        .jogo-feedback { margin-top: 14px; padding: 14px 16px; border-radius: 12px; color: #44333d; line-height: 1.55; }
        .jogo-feedback.certo { border: 1px solid #badfc7; background: #f0faf3; }
        .jogo-feedback.rever { border: 1px solid #f0d4a3; background: #fff8e9; }
        .jogo-acoes { display: flex; align-items: center; justify-content: flex-end; gap: 10px; margin-top: 14px; }
        .jogo-acao { background: #d63378; color: #fff; }
        .jogo-acao:hover { background: #a92059; }
        .jogo-resultado { padding: 20px; border-radius: 14px; background: #fff0f5; color: #665760; text-align: center; }
        .jogo-resultado strong { display: block; margin-bottom: 6px; color: #791a43; font-size: 1.2rem; }
        .fontes-jogo { color: #796773; font-size: .82rem; line-height: 1.6; }
        .fontes-jogo a { color: #a92059; font-weight: 700; }
        .avatar-card { grid-column: 1 / -1; gap: 18px; }
        .avatar-card h3 { color: #a92059; font-size: 1.3rem; margin-bottom: 5px; }
        .avatar-card-intro { color: #665760; line-height: 1.6; }
        .avatar-layout { display: grid; grid-template-columns: minmax(230px,.8fr) minmax(0,1.2fr); align-items: start; gap: 22px; }
        .avatar-preview { position: sticky; top: 18px; display: grid; justify-items: center; gap: 10px; padding: 12px; border: 1px solid #f0dce5; border-radius: 18px; background: #fff; box-shadow: 0 10px 26px rgba(169,32,89,.07); }
        .avatar-preview img { display: block; width: min(100%,172px); height: auto; max-height: 440px; object-fit: contain; }
        .avatar-preview svg { display: block; width: min(100%,300px); max-height: 440px; height: auto; overflow: visible; }
        .avatar-preview p,.nota-avatar { max-width: 310px; margin: 0; color: #796773; font-size: .84rem; line-height: 1.5; text-align: center; }
        .avatar-controles { display: grid; gap: 15px; }
        .grade-controles-avatar { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 12px; }
        .subtitulo-controles-avatar { grid-column: 1 / -1; margin: 4px 0 -3px; color: #a92059; font-size: .9rem; }
        .grade-controles-avatar label { display: grid; gap: 6px; color: #44333d; font-size: .9rem; font-weight: 700; }
        .grade-controles-avatar select { width: 100%; min-height: 44px; padding: 9px 11px; border: 1px solid #e2c9d4; border-radius: 10px; background: #fff; color: #44333d; font: inherit; }
        .grade-controles-avatar select:focus-visible,.botao-apagar-avatar:focus-visible,.roupa-item:focus-visible { outline: 3px solid #f2cadb; outline-offset: 2px; }
        .armario-cabecalho { display: flex; align-items: baseline; justify-content: space-between; gap: 10px; margin-top: 2px; }
        .armario-cabecalho h4 { color: #791a43; font-size: 1rem; }
        .armario-cabecalho span { color: #796773; font-size: .82rem; }
        .armario-roupas { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 9px; }
        .roupa-item { display: flex; min-height: 58px; align-items: center; gap: 10px; padding: 9px 11px; border: 1px solid #f0dce5; border-radius: 12px; background: #fff; color: #44333d; font: inherit; text-align: left; cursor: pointer; }
        .roupa-item[aria-pressed="true"] { border-color: #d63378; box-shadow: 0 0 0 2px #f8dce7; }
        .roupa-item:disabled { opacity: .58; cursor: not-allowed; }
        .roupa-amostra { flex: none; width: 34px; height: 38px; border: 1px solid #ead5de; border-radius: 9px; }
        .roupa-nome { display: grid; gap: 2px; font-size: .82rem; font-weight: 800; }
        .roupa-nome small { color: #796773; font-size: .72rem; font-weight: 500; }
        .recompensa-dia { margin: 0; padding: 11px 13px; border-radius: 11px; background: #fff3f7; color: #791a43; font-size: .87rem; line-height: 1.5; }
        .botao-apagar-avatar { justify-self: start; padding: 7px 10px; border: 0; background: transparent; color: #8d2449; font: inherit; font-size: .82rem; text-decoration: underline; cursor: pointer; }
        .jogo-resultado .recompensa-resultado { display: block; margin-top: 9px; color: #791a43; font-weight: 700; }
        .jogo-resultado .link-armario { display: inline-block; margin-top: 10px; color: #a92059; font-weight: 800; }
        .ranking-card { grid-column: 1 / -1; gap: 14px; }
        .ranking-card h3 { color: #a92059; font-size: 1.3rem; }
        .ranking-explicacao,.ranking-aviso { margin: 0; color: #665760; font-size: .88rem; line-height: 1.55; }
        .ranking-lista { display: grid; gap: 8px; padding: 0; list-style: none; counter-reset: colocacao; }
        .ranking-lista li { display: grid; grid-template-columns: 38px minmax(0,1fr) auto; align-items: center; gap: 10px; min-height: 54px; padding: 9px 12px; border: 1px solid #f0dce5; border-radius: 12px; background: #fff; counter-increment: colocacao; }
        .ranking-lista li::before { content: counter(colocacao) 'º'; color: #a92059; font-weight: 900; text-align: center; }
        .ranking-lista li.voce-no-ranking { border-color: #d63378; background: #fff3f7; box-shadow: 0 0 0 2px #f8dce7; }
        .ranking-nome { display: grid; gap: 1px; color: #44333d; font-weight: 800; }
        .ranking-nome small { color: #796773; font-size: .72rem; font-weight: 500; }
        .ranking-pontos { color: #791a43; font-size: .86rem; font-weight: 900; white-space: nowrap; }
        [hidden] { display: none !important; }
        @media(max-width:680px) { .jogo-mitos { padding: 16px; } .jogo-opcoes { grid-template-columns: 1fr; } .jogo-acoes { justify-content: stretch; } .jogo-acao { width: 100%; } .avatar-layout { grid-template-columns: 1fr; } .avatar-preview { position: static; max-width: 360px; width: 100%; justify-self: center; } .grade-controles-avatar,.armario-roupas { grid-template-columns: 1fr; } .armario-cabecalho { align-items: flex-start; flex-direction: column; gap: 3px; } }
    </style>
    <link rel="stylesheet" href="css/marca-dagua.css">
    <link rel="stylesheet" href="css/pagina-tema.css">
  <link rel="stylesheet" href="css/velary-bootstrap-compat.css">
  <link rel="stylesheet" href="css/velary-glass-mobile.css">
  <link rel="stylesheet" href="css/velary-primeiro-ciclo.css">
</head>
<body class="pagina-tema primeiro-ciclo-mobile">

    <header class="tema-cabecalho">
  <div class="tema-cabecalho-interno">
    <a href="index.php" class="tema-marca">Velary</a>
    <nav class="tema-nav" aria-label="Navegação do Meu Primeiro Ciclo">
      <a href="#aulas">Aprender</a>
      <a href="#absorventes">Cuidados</a>
      <a href="#velary-play">Velary Play</a>
      <a href="#ajuda-sus">Ajuda e SUS</a>
    </nav>
  </div>
</header>

    <div class="container">
        
        <!-- Banner Principal -->
        <div class="hero-banner">
            <div class="hero-text">
                <span class="pc-eyebrow">Um espaço seguro para aprender</span>
                <h1>Meu primeiro ciclo</h1>
                <p>Entenda as mudanças do seu corpo, descubra como cuidar de você e encontre ajuda quando precisar. Aprenda no seu ritmo, sem vergonha e sem julgamentos.</p>
                <div class="pc-hero-actions">
                    <a class="pc-button" href="#aulas">Começar a aprender <span aria-hidden="true">→</span></a>
                    <a class="pc-button-secondary" href="#ajuda-sus">Preciso de ajuda</a>
                </div>
            </div>
            <div>
                <img src="img/avatars/velary-avatar-cozy.png" alt="Mascote ilustrada do Velary: personagem acolhedora com roupa rosa e uma flor" class="hero-img img-expansivel avatar-hero-primeiro-ciclo" onclick="abrirModal(this.src)">
                <p class="dica-instrucao">Clique para ampliar</p>
            </div>
        </div>

        <div class="pc-resource-strip">
            <div><strong>Quer continuar sua jornada?</strong><p>Registre informações na sua conta ou explore a biblioteca educativa do Velary.</p></div>
            <div class="pc-resource-actions"><a href="acompanhamento.php">Meu acompanhamento</a><a href="noticias.php">Artigos</a><a href="videos.php">Vídeos</a></div>
        </div>

        <section class="pc-welcome-panel" aria-label="Boas-vindas ao Meu Primeiro Ciclo">
            <div>
                <strong>Seu corpo tem o próprio tempo. Você não precisa saber tudo de uma vez.</strong>
                <p>Explore as aulas, conheça os produtos menstruais e descubra como pedir ajuda. Você escolhe o que quer aprender e o que deseja registrar.</p>
            </div>
            <a class="pc-button-secondary" href="#minha-rede">Como pedir apoio</a>
        </section>

        <nav class="pc-shortcuts" aria-label="Atalhos do Meu Primeiro Ciclo">
            <a class="pc-shortcut" href="#aulas"><span class="pc-shortcut-icon" aria-hidden="true">♡</span><span><strong>Aulas rápidas</strong><small>Aprenda em pequenos passos</small></span></a>
            <a class="pc-shortcut" href="#anatomia"><span class="pc-shortcut-icon" aria-hidden="true">✿</span><span><strong>Conheça o útero</strong><small>Veja como o corpo funciona</small></span></a>
            <a class="pc-shortcut" href="#absorventes"><span class="pc-shortcut-icon" aria-hidden="true">❀</span><span><strong>Absorventes</strong><small>Tipos, troca e descarte</small></span></a>
            <a class="pc-shortcut" href="#velary-play"><span class="pc-shortcut-icon" aria-hidden="true">✧</span><span><strong>Velary Play</strong><small>Aprenda brincando</small></span></a>
        </nav>

        <section class="pc-section" id="aulas" aria-labelledby="titulo-aulas">
            <div class="pc-section-heading">
                <div><span class="pc-eyebrow">Aprender em pequenos passos</span><h2 id="titulo-aulas">Sua jornada de descobertas</h2></div>
                <p>Leia, avance pelos slides e volte sempre que quiser. Não existe prova nem pressa.</p>
            </div>
            <div class="pc-slider" data-pc-slider>
                <article class="pc-slide is-active" data-pc-slide aria-roledescription="slide" aria-label="1 de 4">
                    <div><h3>1. O que está mudando no meu corpo?</h3><p>A puberdade acontece aos poucos. Podem surgir pelos, mudanças na pele, crescimento das mamas, alterações no suor e novas emoções. Cada corpo tem seu ritmo.</p></div>
                    <div class="pc-slide-visual"><img src="img/avatars/velary-avatar-cozy.png" alt="Personagem ilustrada do Velary segurando uma flor" loading="lazy"></div>
                </article>
                <article class="pc-slide" data-pc-slide aria-roledescription="slide" aria-label="2 de 4" hidden>
                    <div><h3>2. O que é a menstruação?</h3><p>O útero tem uma camada interna chamada endométrio. Em um ciclo sem gravidez, parte dessa camada é eliminada e sai pela vagina junto com sangue. Isso é a menstruação.</p></div>
                    <div class="pc-slide-visual"><img src="img/primeiro-ciclo/utero-anatomia.svg" alt="Ilustração educativa do sistema reprodutor" loading="lazy"></div>
                </article>
                <article class="pc-slide" data-pc-slide aria-roledescription="slide" aria-label="3 de 4" hidden>
                    <div><h3>3. Meu ciclo pode variar?</h3><p>Sim. Principalmente nos primeiros anos após a primeira menstruação, pode levar um tempo até que os ciclos fiquem mais regulares. Anotar datas pode ajudar a perceber mudanças, mas não prevê tudo.</p></div>
                    <div class="pc-slide-visual"><span aria-hidden="true">♡</span></div>
                </article>
                <article class="pc-slide" data-pc-slide aria-roledescription="slide" aria-label="4 de 4" hidden>
                    <div><h3>4. Quando devo pedir ajuda?</h3><p>Procure uma pessoa adulta de confiança e uma equipe de saúde se tiver dor muito forte, desmaio, tontura intensa, sangramento que encharca absorventes repetidamente ou se algo deixar você preocupada.</p></div>
                    <div class="pc-slide-visual"><span aria-hidden="true">☏</span></div>
                </article>
                <div class="pc-slider-controls">
                    <button type="button" data-pc-prev aria-label="Slide anterior">← Voltar</button>
                    <div class="pc-dots" aria-label="Progresso das aulas">
                        <button class="pc-dot" type="button" data-pc-dot="0" aria-label="Ir para aula 1" aria-current="true"></button>
                        <button class="pc-dot" type="button" data-pc-dot="1" aria-label="Ir para aula 2" aria-current="false"></button>
                        <button class="pc-dot" type="button" data-pc-dot="2" aria-label="Ir para aula 3" aria-current="false"></button>
                        <button class="pc-dot" type="button" data-pc-dot="3" aria-label="Ir para aula 4" aria-current="false"></button>
                    </div>
                    <button type="button" data-pc-next>Próxima →</button>
                </div>
            </div>
        </section>

        <section class="pc-section" id="anatomia" aria-labelledby="titulo-anatomia">
            <div class="pc-section-heading">
                <div><span class="pc-eyebrow">Conhecimento do corpo</span><h2 id="titulo-anatomia">Conheça seu útero</h2></div>
                <p>Veja as partes principais e entenda algumas variações anatômicas.</p>
            </div>
            <div class="pc-anatomy-grid">
                <article class="pc-info-card">
                    <img src="img/primeiro-ciclo/utero-anatomia.svg" alt="Diagrama simplificado do útero, tubas uterinas, ovários e colo do útero" loading="lazy">
                    <h3>Como é o sistema reprodutor?</h3>
                    <p>O útero é um órgão muscular. As tubas uterinas ligam a região próxima aos ovários ao útero; o colo é a parte inferior que se conecta à vagina.</p>
                </article>
                <article class="pc-info-card">
                    <img src="img/corpo.svg" alt="Ilustração educativa sobre o corpo e o sistema reprodutor" loading="lazy">
                    <h3>O que é o endométrio?</h3>
                    <p>É o tecido que reveste a parte interna do útero. Ele muda ao longo do ciclo e participa do processo menstrual.</p>
                </article>
            </div>
            <div class="pc-positions">
                <article class="pc-position-card"><h3>Útero antevertido</h3><p>Inclinação do útero para a frente, em direção à bexiga. É uma posição anatômica comum.</p></article>
                <article class="pc-position-card"><h3>Útero retrovertido</h3><p>Inclinação do útero para trás, em direção ao reto. Também pode ser uma variação normal.</p></article>
            </div>
            <details class="pc-uterus-variations">
                <summary>Quais outras variações na forma do útero existem?</summary>
                <div class="pc-variation-grid">
                    <article><strong>Útero septado</strong><p>Existe uma divisória de tecido dentro da cavidade uterina, que pode ser parcial ou completa.</p></article>
                    <article><strong>Útero bicorno</strong><p>A parte superior do útero apresenta uma divisão mais acentuada, formando dois contornos semelhantes a cornos.</p></article>
                    <article><strong>Útero unicorno</strong><p>O útero se desenvolve principalmente de um lado, podendo ter uma cavidade menor.</p></article>
                    <article><strong>Útero didelfo</strong><p>Há duplicação do útero, podendo existir também alterações no colo uterino ou na vagina.</p></article>
                    <article><strong>Útero arqueado</strong><p>Apresenta uma pequena concavidade no fundo da cavidade. Em geral é considerado uma variação de pouca relevância clínica.</p></article>
                </div>
                <p class="pc-callout"><strong>Importante:</strong> essas variações são desenvolvimentais e não podem ser identificadas pela aparência externa ou por sintomas isolados. O diagnóstico depende de avaliação profissional e exames quando indicados. A posição antevertida ou retrovertida é diferente do formato do útero.</p>
                <p class="fontes-jogo">Referência técnica: <a href="https://www.asrm.org/practice-guidance/practice-committee-documents/asrm-mullerian-anomalies-classication-2021/" target="_blank" rel="noopener noreferrer">ASRM — Classificação das anomalias müllerianas (2021)</a>.</p>
            </details>
        </section>

        <section class="pc-section" id="absorventes" aria-labelledby="titulo-absorventes">
            <div class="pc-section-heading">
                <div><span class="pc-eyebrow">Escolhas e autocuidado</span><h2 id="titulo-absorventes">Qual produto menstrual conhecer?</h2></div>
                <p>Não existe uma escolha única para todas. Conforto, fluxo, preferência e facilidade de uso importam.</p>
            </div>
            <div class="pc-absorbent-grid">
                <article class="pc-info-card"><img src="img/primeiro-ciclo/absorvente-externo.svg" alt="Ilustração de absorvente externo" loading="lazy"><h3>Absorvente externo</h3><p>Fica preso à calcinha. Pode ter abas ou não. É uma opção comum para começar e permite observar o fluxo.</p></article>
                <article class="pc-info-card"><img src="img/primeiro-ciclo/calcinha-menstrual.svg" alt="Ilustração de calcinha menstrual" loading="lazy"><h3>Calcinha menstrual</h3><p>É reutilizável e precisa ser lavada e seca conforme as instruções do fabricante. Verifique a capacidade indicada.</p></article>
                <article class="pc-info-card"><img src="img/primeiro-ciclo/absorvente-interno.svg" alt="Ilustração de absorvente interno" loading="lazy"><h3>Absorvente interno</h3><p>É inserido na vagina. Se tiver interesse, leia as instruções, respeite o tempo máximo de uso indicado e peça orientação a um profissional ou pessoa de confiança.</p></article>
                <article class="pc-info-card"><img src="img/primeiro-ciclo/coletor-menstrual.svg" alt="Ilustração de coletor menstrual" loading="lazy"><h3>Coletor menstrual</h3><p>É reutilizável e exige colocação, retirada e higienização corretas. Não é obrigatório e pode não ser a primeira opção de todas.</p></article>
            </div>
            <div class="pc-callout"><strong>Como trocar?</strong> Siga a orientação da embalagem e troque conforme o fluxo, quando estiver úmido, cheio ou desconfortável. Lave as mãos antes e depois. Para produtos reutilizáveis, siga as instruções de lavagem, secagem e armazenamento.</div>
        </section>

        <!-- GUIA PRÁTICO DO DIA A DIA -->
        <div class="secao-guia" id="higiene">
            <span class="pc-eyebrow">Cuidados do dia a dia</span><h2>Higiene, troca e descarte</h2>
            <div class="pc-steps" style="margin:14px 0 18px">
                <article class="pc-step"><strong>Higienize as mãos</strong><p>Lave as mãos antes e depois de trocar o produto menstrual.</p></article>
                <article class="pc-step"><strong>Cuide da parte externa</strong><p>Use água limpa na higiene externa. Não é necessário lavar por dentro da vagina nem usar perfume íntimo.</p></article>
                <article class="pc-step"><strong>Observe o produto</strong><p>Troque conforme o fluxo, o conforto e as instruções do fabricante. Não espere ficar saturado ou causar desconforto.</p></article>
                <article class="pc-step"><strong>Descarte corretamente</strong><p>Embrulhe o descartável e coloque no lixo. Não jogue absorventes, aplicadores ou embalagens no vaso sanitário.</p></article>
            </div>
            <div class="grid-dicas">
                
                <div class="card-dica">
                    <img src="img/mochila.svg" alt="O que levar na mochila" class="img-expansivel" onclick="abrirModal(this.src)">
                    <p class="dica-instrucao">Clique para ver em tela cheia</p>
                    <h3>Monte seu kit menstrual</h3>
                    <ul>
                        <li>2 a 3 absorventes de reserva.</li>
                        <li>Uma calcinha limpa extra.</li>
                        <li>Lenços umedecidos sem perfume.</li>
                        <li>Um saquinho plástico discreto para emergências.</li>
                    </ul>
                </div>

                <div class="card-dica">
                    <img src="img/descarte.svg" alt="Descarte correto de absorvente" class="img-expansivel" onclick="abrirModal(this.src)">
                    <p class="dica-instrucao">Clique para ver em tela cheia</p>
                    <h3>Como descartar com segurança?</h3>
                    <p>Troque o produto conforme o fluxo e as instruções do fabricante; se estiver desconfortável ou saturado, faça a troca.</p>
                    <ul style="margin-top: 5px;">
                        <li>Enrole no papel higiênico ou embalagem.</li>
                        <li><strong>Nunca jogue no vaso sanitário!</strong></li>
                        <li>Descarte sempre no lixo do banheiro.</li>
                    </ul>
                </div>

            </div>

        </div>

        <!-- SAÚDE, PREVENÇÃO E MITOS -->
        <div class="secao-guia" id="velary-play">
            <span class="pc-eyebrow">Missões, jogos e conquistas</span><h2>Velary Play — aprender brincando</h2>
            <div class="grid-dicas">
                
                <!-- Mini jogo de mitos e verdades -->
                <div class="card-dica jogo-card">
                    <div class="jogo-introducao">
                        <div class="jogo-ilustracao">
                            <img src="img/mitos.svg" alt="Ilustração de uma adolescente refletindo sobre dúvidas da menstruação" class="img-expansivel" onclick="abrirModal(this.src)">
                            <p class="dica-instrucao">Clique para ampliar a ilustração</p>
                        </div>
                        <div class="jogo-intro-texto">
                            <h3>Jogo 1: Mitos e verdades</h3>
                            <p>Responda seis perguntas sobre a primeira menstruação. Depois de cada escolha, veja uma explicação simples e descubra mais sobre o seu corpo.</p>
                            <p>A cada 3 acertos, ganhe uma roupinha. Com 6 acertos, pode ganhar duas. O limite é de 2 peças por dia.</p>
                            <p>Suas respostas individuais não são guardadas; ficam só os pontos diários e as recompensas neste navegador.</p>
                        </div>
                    </div>

                    <div class="jogo-mitos" id="jogo-mitos" aria-labelledby="pergunta-mito">
                        <div class="jogo-progresso">
                            <span id="contador-mito">Pergunta 1 de 6</span>
                            <span id="pontuacao-mito">Acertos: 0</span>
                        </div>
                        <div class="jogo-barra" id="barra-progresso-mitos" role="progressbar" aria-label="Progresso do jogo" aria-valuemin="1" aria-valuemax="6" aria-valuenow="1">
                            <span id="preenchimento-progresso-mitos"></span>
                        </div>
                        <h4 class="jogo-pergunta" id="pergunta-mito" tabindex="-1"></h4>
                        <div class="jogo-opcoes" id="opcoes-mito">
                            <button type="button" data-resposta="Mito">É mito</button>
                            <button type="button" data-resposta="Verdade">É verdade</button>
                        </div>
                        <p class="jogo-feedback" id="feedback-mito" role="status" aria-live="polite" aria-atomic="true" hidden></p>
                        <div class="jogo-acoes">
                            <button class="jogo-acao" id="proxima-pergunta-mito" type="button" hidden>Próxima pergunta</button>
                            <button class="jogo-acao" id="jogar-novamente-mito" type="button" hidden>Jogar novamente</button>
                        </div>
                        <div class="jogo-resultado" id="resultado-mitos" role="status" aria-live="polite" hidden></div>
                    </div>

                    <p class="fontes-jogo">Informações consultadas: <a href="https://www.gov.br/saude/pt-br/composicao/sectics/publicacoes/cartilha-programa-dignidade-menstrual-um-ciclo-de-respeito" target="_blank" rel="noopener noreferrer">Ministério da Saúde — Dignidade Menstrual</a> · <a href="https://www.unicef.org/brazil/innocenti/dignidade-menstrual" target="_blank" rel="noopener noreferrer">UNICEF Brasil — Dignidade Menstrual</a> · <a href="https://www.acog.org/womens-health/faqs/your-first-period" target="_blank" rel="noopener noreferrer">ACOG — Your First Period (em inglês)</a>.</p>
                </div>

                <div class="card-dica" style="grid-column:1/-1">
                    <h3>Jogo 2: Missão descarte certo</h3>
                    <p>Você consegue escolher o destino adequado para cada produto usado?</p>
                    <div class="pc-game-extra" id="pc-descarte-game">
                        <h3 id="pc-descarte-title">Missão 1 de 3</h3>
                        <p id="pc-descarte-question">Onde deve ser descartado um absorvente externo usado?</p>
                        <div class="pc-game-options" id="pc-descarte-options">
                            <button type="button" data-correct="true">No lixo, embrulhado</button>
                            <button type="button" data-correct="false">No vaso sanitário</button>
                        </div>
                        <p class="pc-game-feedback" id="pc-descarte-feedback" role="status" aria-live="polite" hidden></p>
                        <div style="display:flex;justify-content:flex-end;margin-top:10px"><button class="jogo-acao" type="button" id="pc-descarte-next" hidden>Próxima missão</button></div>
                    </div>
                </div>

                <!-- Criador de avatar e armário de recompensas -->
                <div class="card-dica avatar-card" id="criar-avatar">
                    <div>
                        <h3>Personalize seu avatar</h3>
                        <p class="avatar-card-intro">Mude o cabelo, os acessórios e os looks que você desbloquear jogando.</p>
                    </div>
                    <div class="avatar-layout">
                        <div class="avatar-preview">
                            <div class="avatar-preview__badge">Sua personagem Velary</div>
                            <img id="avatar-imagem-referencia" src="img/avatars/velary-avatar-cozy.png" alt="Avatar ilustrado do Velary, em estilo 3D delicado, com roupa rosa e mochila">
                            <svg id="avatar-menstruacao" viewBox="0 0 220 300" role="img" aria-labelledby="titulo-avatar" hidden>
                                <title id="titulo-avatar">Sua bonequinha personalizada</title>
                                <rect x="0" y="0" width="220" height="300" rx="14" fill="#fff"></rect>
                                <ellipse cx="110" cy="294" rx="43" ry="4.5" fill="#eee5e9"></ellipse>
                                <g id="avatar-cabelo-atras-transform">
                                    <path id="avatar-cabelo-atras" fill="#6b3f31"></path>
                                </g>
                                <path d="M76 70 Q68 113 73 164 M144 70 Q151 113 147 164" fill="none" stroke="#f0c1a4" stroke-width="2.2" stroke-linecap="round" opacity=".38"></path>
                                <g id="avatar-mochila-atras" display="none">
                                    <path d="M136 150 Q148 142 158 155 L162 208 Q150 214 139 204 Z" fill="#6c9db8" stroke="#385a82" stroke-width="2"></path>
                                    <path d="M136 148 Q140 160 143 175" fill="none" stroke="#385a82" stroke-width="4" stroke-linecap="round"></path>
                                </g>
                                <path id="avatar-pernas" d="M78 224 H142 L132 289 H112 L108 251 L99 289 H80 Z" fill="#d99b79"></path>
                                <path id="avatar-bracos" d="M80 140 Q70 148 63 184 L58 197 Q58 204 66 205 Q73 206 76 198 L92 165 Z M140 140 Q150 148 157 184 L162 197 Q162 204 154 205 Q147 206 144 198 L128 165 Z" fill="#d99b79"></path>
                                <rect id="avatar-pescoco" x="101" y="111" width="18" height="34" rx="8" fill="#d99b79"></rect>
                                <circle id="avatar-orelha-esquerda" cx="75" cy="81" r="8" fill="#d99b79"></circle>
                                <circle id="avatar-orelha-direita" cx="145" cy="81" r="8" fill="#d99b79"></circle>
                                <ellipse id="avatar-rosto" cx="110" cy="81" rx="35" ry="42" fill="#d99b79"></ellipse>
                                <ellipse cx="96" cy="81" rx="5.1" ry="7" fill="#fff9f5"></ellipse>
                                <ellipse cx="124" cy="81" rx="5.1" ry="7" fill="#fff9f5"></ellipse>
                                <ellipse cx="96" cy="82" rx="3.5" ry="5.4" fill="#49322c"></ellipse>
                                <ellipse cx="124" cy="82" rx="3.5" ry="5.4" fill="#49322c"></ellipse>
                                <circle cx="97.2" cy="79.5" r="1.5" fill="#fff"></circle>
                                <circle cx="125.2" cy="79.5" r="1.5" fill="#fff"></circle>
                                <path d="M89 70 Q96 66 102 69 M118 69 Q125 66 131 70" fill="none" stroke="#55382f" stroke-width="2.5" stroke-linecap="round"></path>
                                <ellipse cx="87" cy="96" rx="7" ry="3.2" fill="#ed9b91" opacity=".34"></ellipse>
                                <ellipse cx="133" cy="96" rx="7" ry="3.2" fill="#ed9b91" opacity=".34"></ellipse>
                                <path d="M108 87 Q105 96 110 97" fill="none" stroke="#bd8069" stroke-width="1.8" stroke-linecap="round"></path>
                                <path d="M103 105 Q110 111 117 105" fill="none" stroke="#a65461" stroke-width="2.4" stroke-linecap="round"></path>
                                <g id="avatar-cabelo-frente-transform">
                                    <path id="avatar-cabelo-frente" fill="#6b3f31"></path>
                                </g>
                                <g id="avatar-mechas-frente" display="none" fill="none" stroke="#d6aa60" stroke-width="4" stroke-linecap="round">
                                    <path d="M87 48 Q93 60 91 75"></path><path d="M132 46 Q126 59 130 75"></path>
                                </g>
                                <g id="avatar-mechas-laterais" display="none" fill="none" stroke="#d6aa60" stroke-width="4" stroke-linecap="round">
                                    <path id="avatar-mecha-lateral-esquerda" d="M70 85 Q75 107 72 143"></path><path id="avatar-mecha-lateral-direita" d="M150 85 Q145 107 148 143"></path>
                                </g>
                                <g id="avatar-brincos-ponto" display="none" fill="#e3b94e"><circle cx="65" cy="101" r="3.5"></circle><circle cx="155" cy="101" r="3.5"></circle></g>
                                <g id="avatar-brincos-argola" display="none" fill="none" stroke="#e3b94e" stroke-width="3"><circle cx="65" cy="105" r="6"></circle><circle cx="155" cy="105" r="6"></circle></g>
                                <g id="avatar-brincos-estrela" display="none" fill="#e3b94e"><path d="M65 98 L67 103 L72 104 L68 107 L69 112 L65 109 L61 112 L62 107 L58 104 L63 103 Z"></path><path d="M155 98 L157 103 L162 104 L158 107 L159 112 L155 109 L151 112 L152 107 L148 104 L153 103 Z"></path></g>
                                <g id="avatar-chapeu" display="none">
                                    <path id="avatar-chapeu-forma" d="M72 61 Q77 29 110 28 Q143 29 148 61 Q110 51 72 61 Z" fill="#ed8c69" stroke="#a64d4d" stroke-width="2"></path>
                                    <path id="avatar-chapeu-aba" d="M70 60 Q110 73 151 60" fill="none" stroke="#a64d4d" stroke-width="5" stroke-linecap="round"></path>
                                </g>
                                <path id="avatar-roupa-cima" d="M80 143 Q91 132 102 133 L110 145 L118 133 Q131 132 142 143 L158 207 H62 Z" fill="#d63378" stroke="#7b2b4d" stroke-width="2" stroke-linejoin="round"></path>
                                <path id="avatar-manga-esquerda" d="M80 145 Q73 151 69 177" fill="none" stroke="#e879a0" stroke-width="13" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path id="avatar-manga-direita" d="M140 145 Q149 151 147 162 L140 177 Q138 181 146 186" fill="none" stroke="#e879a0" stroke-width="13" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path id="avatar-mao-na-cintura" d="M145 183 Q151 180 157 185 Q162 190 157 195 L152 199 Q147 197 144 192 Q141 188 145 183 Z" fill="#d99b79"></path>
                                <path id="avatar-roupa-baixo" d="M64 194 H156 L168 253 H52 Z" fill="#6585b5" stroke="#506b98" stroke-width="2" stroke-linejoin="round"></path>
                                <path id="avatar-detalhe-roupa" d="M100 158 Q110 166 120 158" fill="none" stroke="#ffd0da" stroke-width="3" stroke-linecap="round"></path>
                                <path id="avatar-detalhe-calca" d="M68 201 L85 207 L93 252 M152 201 L135 207 L128 252 M110 224 L110 285 M80 203 L80 217 M140 203 L140 217" fill="none" stroke="#abc2e5" stroke-width="2" stroke-linecap="round" opacity=".74" display="none"></path>
                                <path d="M86 145 Q110 153 134 145 L145 193" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" opacity=".2"></path>
                                <path id="avatar-punhos" d="M63 196 Q68 199 74 196 M145 191 Q151 195 157 190" fill="none" stroke="#f6b6ca" stroke-width="2.2" stroke-linecap="round"></path>
                                <path d="M88 204 Q110 210 132 204" fill="none" stroke="#f4b5c8" stroke-width="2" stroke-linecap="round" opacity=".8"></path>
                                <g id="avatar-bolsa" display="none">
                                    <path id="avatar-bolsa-alca" d="M134 154 Q160 155 158 183" fill="none" stroke="#754a8e" stroke-width="4" stroke-linecap="round"></path>
                                    <path id="avatar-bolsa-forma" d="M143 178 Q143 172 150 172 H166 Q171 172 171 178 L169 205 H144 Z" fill="#ed8c69" stroke="#754a8e" stroke-width="2"></path>
                                </g>
                                <g id="avatar-anel" display="none" fill="none" stroke="#e3b94e" stroke-width="2.5"><circle cx="63" cy="198" r="3.5"></circle></g>
                                <g id="avatar-pulseira" display="none" fill="none" stroke="#d63378" stroke-width="4" stroke-linecap="round"><path d="M64 187 Q69 190 74 188"></path></g>
                                <g id="avatar-sapato-tenis" fill="#e982a6" stroke="#a84d71" stroke-width="2"><path d="M79 279 Q87 283 99 279 L101 289 H76 Q74 284 79 279 Z"></path><path d="M112 279 Q122 283 132 279 L137 289 H110 Z"></path><path d="M79 285 H99 M113 285 H134" fill="none" stroke="#fff4f8" stroke-width="2"></path></g>
                                <g id="avatar-sapato-bota" display="none" fill="#9a604d" stroke="#754a4e" stroke-width="2"><path d="M80 267 H98 L101 289 H76 Q75 284 80 281 Z"></path><path d="M113 267 H131 L138 289 H110 Z"></path></g>
                                <g id="avatar-sapato-sandalia" display="none" fill="#e3b94e" stroke="#946f24" stroke-width="2"><path d="M78 283 Q88 287 100 283 L101 290 H76 Z"></path><path d="M111 283 Q122 287 134 283 L138 290 H110 Z"></path><path d="M82 280 L96 286 M116 286 L131 280" fill="none"></path></g>
                            </svg>
                            <p>Uma personagem acolhedora para acompanhar suas descobertas. Você pode personalizar a bonequinha e desbloquear novas roupinhas jogando.</p>
                            <button class="avatar-personalizar-toggle" id="ativar-avatar-editor" type="button">Personalizar minha bonequinha</button>
                            <button class="avatar-personalizar-toggle avatar-personalizar-toggle--secondary" id="voltar-avatar-ilustrado" type="button" hidden>Voltar à personagem Velary</button>
                        </div>

                        <div class="avatar-controles">
                            <div class="grade-controles-avatar">
                                <label for="avatar-tom-pele">Tom de pele
                                    <select id="avatar-tom-pele">
                                        <option value="clara">Clara</option><option value="bege">Bege</option><option value="media" selected>Média</option><option value="marrom">Marrom</option><option value="escura">Escura</option>
                                    </select>
                                </label>
                                <label for="avatar-cor-cabelo">Cor do cabelo
                                    <select id="avatar-cor-cabelo">
                                        <option value="preto">Preto</option><option value="castanho-escuro">Castanho escuro</option><option value="castanho" selected>Castanho</option><option value="castanho-claro">Castanho claro</option><option value="loiro-escuro">Loiro escuro</option><option value="loiro">Loiro</option><option value="ruivo">Ruivo</option><option value="cobre">Cobre</option><option value="azul">Azul</option><option value="rosa">Rosa</option><option value="roxo">Roxo</option>
                                    </select>
                                </label>
                                <label for="avatar-comprimento-cabelo">Comprimento do cabelo
                                    <select id="avatar-comprimento-cabelo">
                                        <option value="curto">Curto</option><option value="medio" selected>Médio</option><option value="longo">Longo</option>
                                    </select>
                                </label>
                                <label for="avatar-volume-cabelo">Espessura do cabelo
                                    <select id="avatar-volume-cabelo">
                                        <option value="fino">Fino</option><option value="medio" selected>Médio</option><option value="volumoso">Volumoso</option>
                                    </select>
                                </label>
                                <h5 class="subtitulo-controles-avatar">Franja e mechas</h5>
                                <label for="avatar-franja">Estilo de franja
                                    <select id="avatar-franja"><option value="sem">Sem franja</option><option value="reta">Reta</option><option value="lateral">Lateral</option><option value="cortina">Cortininha</option><option value="repicada">Repicada</option></select>
                                </label>
                                <label for="avatar-mechas">Mechas
                                    <select id="avatar-mechas"><option value="nenhuma">Sem mechas</option><option value="frente">Na frente</option><option value="laterais">Nas laterais</option><option value="combinadas">Frente e laterais</option></select>
                                </label>
                                <label for="avatar-cor-mechas">Cor das mechas
                                    <select id="avatar-cor-mechas"><option value="loiro">Loiro</option><option value="cobre">Cobre</option><option value="rosa">Rosa</option><option value="azul">Azul</option><option value="roxo">Roxo</option></select>
                                </label>
                                <h5 class="subtitulo-controles-avatar">Acessórios</h5>
                                <label for="avatar-chapeu-escolha">Chapéu e tiara
                                    <select id="avatar-chapeu-escolha"><option value="nenhum">Nenhum</option><option value="tiara">Tiara</option><option value="bone">Boné</option><option value="gorro">Gorro</option></select>
                                </label>
                                <label for="avatar-brincos-escolha">Brincos
                                    <select id="avatar-brincos-escolha"><option value="nenhum">Nenhum</option><option value="ponto">Ponto de luz</option><option value="argola">Argolinhas</option><option value="estrela">Estrelinhas</option></select>
                                </label>
                                <label for="avatar-bolsa-escolha">Bolsa ou mochila
                                    <select id="avatar-bolsa-escolha"><option value="nenhuma">Nenhuma</option><option value="bolsa">Bolsa transversal</option><option value="mochila">Mochila</option></select>
                                </label>
                                <label for="avatar-anel-escolha">Anel
                                    <select id="avatar-anel-escolha"><option value="nenhum">Nenhum</option><option value="dourado">Dourado</option><option value="prateado">Prateado</option></select>
                                </label>
                                <label for="avatar-pulseira-escolha">Pulseira
                                    <select id="avatar-pulseira-escolha"><option value="nenhuma">Nenhuma</option><option value="colorida">Miçangas coloridas</option><option value="dourada">Dourada</option></select>
                                </label>
                                <label for="avatar-sapatos-escolha">Sapatos
                                    <select id="avatar-sapatos-escolha"><option value="tenis">Tênis</option><option value="bota">Botinhas</option><option value="sandalia">Sandálias</option></select>
                                </label>
                            </div>

                            <div class="armario-cabecalho">
                                <h4>Meu armário</h4>
                                <span id="total-roupas-avatar">1 roupinha desbloqueada</span>
                            </div>
                            <div class="armario-roupas" id="armario-roupas" aria-label="Roupinhas disponíveis para vestir"></div>
                            <p class="recompensa-dia" id="recompensa-dia" aria-live="polite"></p>
                            <p class="nota-avatar" id="status-avatar" aria-live="polite">Nada do avatar ou do placar é enviado para fora deste navegador.</p>
                            <button class="botao-apagar-avatar" id="apagar-progresso-avatar" type="button">Apagar avatar e progresso</button>
                        </div>
                    </div>
                </div>

                <div class="card-dica ranking-card" id="ranking-semanal">
                    <h3>Meu placar da semana</h3>
                    <p class="ranking-explicacao">Cada acerto vale 10 pontos. Sua melhor rodada de cada dia conta para seu progresso pessoal. O placar é privado e fica neste aparelho.</p>
                    <ol class="ranking-lista" id="lista-ranking-semanal" aria-label="Classificação semanal"></ol>
                    <p class="ranking-aviso">Por segurança, não há ranking público de menores nesta versão. Suas respostas do jogo não são enviadas para outras pessoas e o placar não revela dados de saúde.</p>
                </div>

                <div class="card-dica" style="grid-column:1/-1">
                    <h3>Meu corpo merece respeito</h3>
                    <p>Você tem direito a informação, privacidade, respeito e ajuda. Ninguém deve pressionar você a falar, mostrar seu corpo ou compartilhar informações íntimas. Se algo deixar você desconfortável, procure uma pessoa adulta de confiança ou um serviço de saúde.</p>
                    <p><a href="vida-sexual.php">Quando quiser aprender mais sobre prevenção e saúde sexual, consulte a biblioteca do Velary.</a></p>
                </div>

            </div>
        </div>

        <section class="pc-section" id="ajuda-sus" aria-labelledby="titulo-ajuda-sus">
                <div class="pc-section-heading">
                    <div><span class="pc-eyebrow">Você não precisa resolver tudo sozinha</span><h2 id="titulo-ajuda-sus">Velary + SUS: onde buscar ajuda</h2></div>
                    <p>Passos simples para encontrar atendimento e conhecer seus direitos.</p>
                </div>
                <div class="pc-sus-grid">
                    <article class="pc-sus-card"><h3>Como procurar uma UBS?</h3><p>Procure a Unidade Básica de Saúde do seu território. Se não souber qual é, peça orientação à escola, à pessoa cuidadora ou à Secretaria Municipal de Saúde. Leve documento e cartão SUS, se tiver.</p></article>
                    <article class="pc-sus-card"><h3>Como marcar uma consulta?</h3><p>Na UBS, pergunte como funciona o acolhimento e o agendamento. O Meu SUS Digital oferece agendamento apenas em municípios e unidades que ativaram essa opção.</p><p><a href="https://meususdigital.saude.gov.br/" target="_blank" rel="noopener noreferrer">Abrir Meu SUS Digital</a></p></article>
                    <article class="pc-sus-card"><h3>Programa Dignidade Menstrual</h3><p>Pessoas que atendem aos critérios oficiais podem emitir autorização para retirar absorventes gratuitos em farmácias credenciadas ao Farmácia Popular. A autorização é emitida pelo Meu SUS Digital. A participação depende dos critérios oficiais do programa; não é automática para todas as pessoas.</p><p><a href="https://www.gov.br/saude/pt-br/composicao/seidigi/meususdigital/perguntas-e-respostas/cidadao/14-como-emitir-a-autorizacao" target="_blank" rel="noopener noreferrer">Ver critérios e como emitir</a></p></article>
                    <article class="pc-sus-card"><h3>Precisa de ajuda para emitir?</h3><p>Se tiver dificuldade com o aplicativo, procure uma UBS ou equipamento da assistência social, como CRAS ou CREAS. Você pode pedir que expliquem o processo com calma.</p><p><a href="https://www.gov.br/saude/pt-br/composicao/sectics/daf/farmacia-popular" target="_blank" rel="noopener noreferrer">Ver orientação da Farmácia Popular</a></p></article>
                </div>
                <div class="pc-callout"><strong>Sinais que merecem atenção:</strong> dor muito forte que impede atividades, desmaio, tontura importante ou sangramento muito intenso. Procure atendimento de saúde. Em emergência, o SAMU atende pelo 192.</div>
                <div style="margin-top:14px"><a class="pc-button" href="saude.php">Encontrar UBS, UPA e hospitais <span aria-hidden="true">↗</span></a></div>
            </section>

            <section class="pc-section" id="minha-rede" aria-labelledby="titulo-minha-rede">
                <div class="pc-section-heading"><div><span class="pc-eyebrow">Pedir apoio também é autocuidado</span><h2 id="titulo-minha-rede">Como conversar com alguém de confiança</h2></div></div>
                <div class="pc-steps">
                    <article class="pc-step"><strong>Escolha alguém</strong><p>Pode ser mãe, pai, tia, avó, cuidadora, professora ou profissional de saúde.</p></article>
                    <article class="pc-step"><strong>Comece simples</strong><p>“Quero conversar sobre uma mudança no meu corpo e preciso de ajuda.”</p></article>
                    <article class="pc-step"><strong>Diga do que precisa</strong><p>Você pode pedir ajuda para comprar absorventes, marcar consulta ou entender uma dúvida.</p></article>
                    <article class="pc-step"><strong>Você merece respeito</strong><p>Se não se sentir acolhida, procure outro adulto de confiança ou um serviço de saúde.</p></article>
                </div>
            </section>

    </div>

    <!-- MODAL DE IMAGEM -->
    <div id="janelaModal" class="modal" onclick="fecharModal()">
        <span class="modal-fechar">&times;</span>
        <img class="modal-conteudo" id="imgExpandida">
    </div>

    <!-- Scripts -->
    <script src="consult-report.js"></script>
    <script>
        function abrirModal(src) {
            document.getElementById('janelaModal').style.display = 'block';
            document.getElementById('imgExpandida').src = src;
        }

        function fecharModal() {
            document.getElementById('janelaModal').style.display = 'none';
        }

        function salvarCiclo() {
            const data = document.getElementById('dataInicio').value;
            if(data) alert('Demonstração: o registro não é armazenado nesta versão. ' + data);
            else alert('Por favor, escolha uma data.');
        }

        function exportarPDF() {
            const consultas = Array.from(document.querySelectorAll('#listaConsultas li')).map(el => el.textContent.trim());
            const consultaAtual = [document.getElementById('dataMedico').value, document.getElementById('nomeMedico').value.trim()].filter(Boolean).join(' — ');
            window.velaryImprimirResumo('Resumo pessoal para consulta — Primeiro ciclo', [
                ['Início da última menstruação', document.getElementById('dataInicio').value],
                ['Fluxo informado', document.getElementById('fluxo').value],
                ['Observações', document.getElementById('obsDiaria').value.trim()],
                ['Consulta', [consultaAtual, ...consultas].filter(Boolean).join('; ')]
            ]);
        }

        function salvarObs() {
            const obs = document.getElementById('obsDiaria').value;
            if(obs) {
                alert('Demonstração: a observação não é armazenada nesta versão.');
                document.getElementById('obsDiaria').value = '';
            } else alert('Escreva algo antes de salvar.');
        }

        function agendarMedico() {
            const data = document.getElementById('dataMedico').value;
            const medico = document.getElementById('nomeMedico').value;
            if(data && medico) {
                const lista = document.getElementById('listaConsultas');
                const li = document.createElement('li');
                li.textContent = `${data} - ${medico}`;
                lista.appendChild(li);
                document.getElementById('dataMedico').value = '';
                document.getElementById('nomeMedico').value = '';
            } else alert('Preencha a data e o nome do médico.');
        }

        (() => {
            const perguntas = [
                {
                    texto: 'O ciclo menstrual de todas as pessoas dura exatamente 28 dias.',
                    resposta: 'Mito',
                    explicacao: '28 dias é uma média, não uma regra. Na adolescência, os ciclos podem variar; a ACOG descreve intervalos de 21 a 45 dias como comuns nessa fase.'
                },
                {
                    texto: 'A menstruação é um processo natural e não é motivo de vergonha.',
                    resposta: 'Verdade',
                    explicacao: 'Isso mesmo. A menstruação é uma parte natural da vida de muitas pessoas. Informação, acesso à higiene e acolhimento fazem parte da dignidade menstrual.'
                },
                {
                    texto: 'Durante a menstruação, a higiene íntima continua: lave suavemente a parte externa da região com água limpa.',
                    resposta: 'Verdade',
                    explicacao: 'A orientação é higienizar a parte externa. Se desejar usar sabonete, prefira um neutro; não é necessário lavar dentro da vagina nem usar perfumes íntimos.'
                },
                {
                    texto: 'Toda pessoa precisa evitar atividade física durante a menstruação.',
                    resposta: 'Mito',
                    explicacao: 'Não existe uma proibição geral. Se você estiver com disposição, pode fazer atividade física; escolha o ritmo que for confortável para o seu corpo.'
                },
                {
                    texto: 'Cólicas muito intensas que atrapalham as atividades do dia a dia merecem atenção de um profissional de saúde.',
                    resposta: 'Verdade',
                    explicacao: 'Cólicas podem acontecer, mas dor intensa que impede atividades merece ser conversada com um profissional. Você não precisa enfrentar isso sozinha.'
                },
                {
                    texto: 'Todas as pessoas menstruam pela primeira vez na mesma idade.',
                    resposta: 'Mito',
                    explicacao: 'A idade varia de pessoa para pessoa. Muitas têm a primeira menstruação por volta dos 12 ou 13 anos, mas ela pode começar antes ou depois.'
                }
            ];

            const jogo = document.getElementById('jogo-mitos');
            if (!jogo) return;

            const pergunta = document.getElementById('pergunta-mito');
            const contador = document.getElementById('contador-mito');
            const pontuacao = document.getElementById('pontuacao-mito');
            const barra = document.getElementById('barra-progresso-mitos');
            const preenchimento = document.getElementById('preenchimento-progresso-mitos');
            const opcoes = Array.from(jogo.querySelectorAll('[data-resposta]'));
            const feedback = document.getElementById('feedback-mito');
            const proxima = document.getElementById('proxima-pergunta-mito');
            const novamente = document.getElementById('jogar-novamente-mito');
            const resultado = document.getElementById('resultado-mitos');
            const statusAvatar = document.getElementById('status-avatar');
            const armario = document.getElementById('armario-roupas');
            const contadorRoupas = document.getElementById('total-roupas-avatar');
            const recompensaDia = document.getElementById('recompensa-dia');
            const coresPele = { clara: '#f5d5c1', bege: '#e8b89b', media: '#e4ae8c', marrom: '#a5674f', escura: '#654133' };
            const coresCabelo = { preto: '#30252b', 'castanho-escuro': '#49322c', castanho: '#6b3f31', 'castanho-claro': '#a87447', 'loiro-escuro': '#ad8246', loiro: '#d6aa60', ruivo: '#9a4e36', cobre: '#bd6546', azul: '#516eaa', rosa: '#bd5a8a', roxo: '#754a8e' };
            const coresMechas = { loiro: '#f1cf72', cobre: '#ed9164', rosa: '#f083b3', azul: '#79b6df', roxo: '#b18ade' };
            const alturasCabelo = { curto: 133, medio: 166, longo: 207 };
            const largurasCabelo = { fino: 0.86, medio: 1, volumoso: 1.14 };
            const opcoesPersonalizacao = {
                franja: ['sem', 'reta', 'lateral', 'cortina', 'repicada'],
                mechas: ['nenhuma', 'frente', 'laterais', 'combinadas'],
                corMechas: Object.keys(coresMechas),
                chapeu: ['nenhum', 'tiara', 'bone', 'gorro'],
                brincos: ['nenhum', 'ponto', 'argola', 'estrela'],
                bolsa: ['nenhuma', 'bolsa', 'mochila'],
                anel: ['nenhum', 'dourado', 'prateado'],
                pulseira: ['nenhuma', 'colorida', 'dourada'],
                sapatos: ['tenis', 'bota', 'sandalia']
            };
            const modelosRoupa = [
                { id: 'inicial', nome: 'Blusa rosa e jeans', blusa: '#e879a0', baixo: '#6585b5', tipo: 'calca', detalhe: '#ffd4e1' },
                { id: 'vestido-lilas', nome: 'Vestido lilás', blusa: '#9a73cc', baixo: '#9a73cc', tipo: 'saia', detalhe: '#f4e7ff' },
                { id: 'look-solar', nome: 'Look solar', blusa: '#ed8c69', baixo: '#e3b94e', tipo: 'shorts', detalhe: '#fff2b5' },
                { id: 'moletom-azul', nome: 'Moletom azul', blusa: '#6c9db8', baixo: '#385a82', tipo: 'calca', detalhe: '#d9efff' },
                { id: 'saia-florida', nome: 'Saia florida', blusa: '#f1c5cb', baixo: '#cf6687', tipo: 'saia', detalhe: '#a44463' },
                { id: 'look-verde', nome: 'Look verde', blusa: '#70a982', baixo: '#45795a', tipo: 'shorts', detalhe: '#e3f5dc' },
                { id: 'vestido-noite', nome: 'Vestido estrelado', blusa: '#5966a3', baixo: '#5966a3', tipo: 'saia', detalhe: '#f6dc82' }
            ];
            const chaveAvatar = 'velary_primeiro_ciclo_avatar_v1';

            function dataLocal(agora = new Date()) {
                return `${agora.getFullYear()}-${String(agora.getMonth() + 1).padStart(2, '0')}-${String(agora.getDate()).padStart(2, '0')}`;
            }

            function inicioSemanaLocal() {
                const agora = new Date();
                const inicio = new Date(agora.getFullYear(), agora.getMonth(), agora.getDate());
                inicio.setDate(inicio.getDate() - ((inicio.getDay() + 6) % 7));
                return dataLocal(inicio);
            }

            function estadoInicialAvatar() {
                return {
                    avatar: { pele: 'media', cabelo: 'castanho', comprimento: 'longo', espessura: 'volumoso', franja: 'cortina', mechas: 'nenhuma', corMechas: 'loiro', chapeu: 'nenhum', brincos: 'nenhum', bolsa: 'nenhuma', anel: 'nenhum', pulseira: 'nenhuma', sapatos: 'tenis', roupa: 'inicial' },
                    armario: ['inicial'],
                    dia: { data: dataLocal(), pecas: 0 },
                    ranking: { semana: inicioSemanaLocal(), porDia: {} }
                };
            }

            let estadoAvatar = estadoInicialAvatar();
            try {
                const salvo = JSON.parse(localStorage.getItem(chaveAvatar) || 'null');
                if (salvo && typeof salvo === 'object') {
                    const personalizacao = salvo.avatar || {};
                    const aparenciaInicialAnterior = { pele: 'media', cabelo: 'castanho', comprimento: 'medio', espessura: 'medio', franja: 'cortina', mechas: 'nenhuma', corMechas: 'loiro', chapeu: 'nenhum', brincos: 'argola', bolsa: 'nenhuma', anel: 'nenhum', pulseira: 'nenhuma', sapatos: 'tenis', roupa: 'inicial' };
                    const eraAparenciaInicial = Object.entries(aparenciaInicialAnterior).every(([propriedade, valor]) => personalizacao[propriedade] === valor);
                    if (!eraAparenciaInicial) {
                        if (coresPele[personalizacao.pele]) estadoAvatar.avatar.pele = personalizacao.pele;
                        if (coresCabelo[personalizacao.cabelo]) estadoAvatar.avatar.cabelo = personalizacao.cabelo;
                        if (alturasCabelo[personalizacao.comprimento]) estadoAvatar.avatar.comprimento = personalizacao.comprimento;
                        if (largurasCabelo[personalizacao.espessura]) estadoAvatar.avatar.espessura = personalizacao.espessura;
                        Object.entries(opcoesPersonalizacao).forEach(([propriedade, valores]) => {
                            if (valores.includes(personalizacao[propriedade])) estadoAvatar.avatar[propriedade] = personalizacao[propriedade];
                        });
                    }
                    const roupasSalvas = Array.isArray(salvo.armario) ? salvo.armario.filter(id => modelosRoupa.some(roupa => roupa.id === id)) : [];
                    estadoAvatar.armario = Array.from(new Set(['inicial', ...roupasSalvas]));
                    if (salvo.dia && salvo.dia.data === dataLocal()) {
                        const pecas = Number.parseInt(salvo.dia.pecas, 10);
                        estadoAvatar.dia.pecas = Number.isFinite(pecas) ? Math.max(0, Math.min(2, pecas)) : 0;
                    }
                    if (modelosRoupa.some(roupa => roupa.id === personalizacao.roupa && estadoAvatar.armario.includes(roupa.id))) {
                        estadoAvatar.avatar.roupa = personalizacao.roupa;
                    }
                    const semanaAtual = inicioSemanaLocal();
                    if (salvo.ranking && salvo.ranking.semana === semanaAtual && salvo.ranking.porDia && typeof salvo.ranking.porDia === 'object') {
                        const fimSemana = new Date(`${semanaAtual}T12:00:00`);
                        fimSemana.setDate(fimSemana.getDate() + 7);
                        const limiteSemana = dataLocal(fimSemana);
                        Object.entries(salvo.ranking.porDia).forEach(([dia, pontos]) => {
                            const pontosValidos = Number.parseInt(pontos, 10);
                            if (dia >= semanaAtual && dia < limiteSemana && Number.isFinite(pontosValidos)) {
                                estadoAvatar.ranking.porDia[dia] = Math.max(0, Math.min(6, pontosValidos));
                            }
                        });
                    }
                }
            } catch {
                estadoAvatar = estadoInicialAvatar();
            }

            let indice = 0;
            let acertos = 0;
            let respondida = false;

            function atualizarDia() {
                if (estadoAvatar.dia.data !== dataLocal()) estadoAvatar.dia = { data: dataLocal(), pecas: 0 };
            }

            function atualizarSemana() {
                const semana = inicioSemanaLocal();
                if (estadoAvatar.ranking.semana !== semana) estadoAvatar.ranking = { semana, porDia: {} };
            }

            function pontosDaSemana() {
                atualizarSemana();
                return Object.values(estadoAvatar.ranking.porDia).reduce((total, acertosDoDia) => total + acertosDoDia * 10, 0);
            }

            function atualizarRanking() {
                const lista = document.getElementById('lista-ranking-semanal');
                if (!lista) return;
                const pontos = pontosDaSemana();
                const nivel = pontos >= 180 ? 'Flor em destaque' : pontos >= 100 ? 'Jardineira do conhecimento' : pontos >= 40 ? 'Broto curioso' : 'Primeiros passos';
                lista.replaceChildren();
                const item = document.createElement('li');
                item.classList.add('voce-no-ranking');
                const nome = document.createElement('span');
                nome.className = 'ranking-nome';
                nome.append(document.createTextNode(nivel));
                const detalhe = document.createElement('small');
                detalhe.textContent = 'Seu progresso privado nesta semana';
                nome.appendChild(detalhe);
                const valor = document.createElement('span');
                valor.className = 'ranking-pontos';
                valor.textContent = `${pontos} pts`;
                item.append(nome, valor);
                lista.appendChild(item);
            }

            function registrarPontuacaoSemanal(pontos) {
                atualizarSemana();
                const hoje = dataLocal();
                const melhorAnterior = estadoAvatar.ranking.porDia[hoje] || 0;
                const melhorHoje = Math.max(melhorAnterior, pontos);
                estadoAvatar.ranking.porDia[hoje] = melhorHoje;
                salvarAvatar();
                atualizarRanking();
                return pontos > melhorAnterior
                    ? `Seu placar semanal agora é ${pontosDaSemana()} pontos. A melhor rodada de hoje vale para seu placar pessoal.`
                    : `Sua melhor rodada de hoje já foi ${melhorAnterior} de 6; ela continua valendo. Seu placar semanal: ${pontosDaSemana()} pontos.`;
            }

            function salvarAvatar() {
                atualizarDia();
                atualizarSemana();
                try {
                    localStorage.setItem(chaveAvatar, JSON.stringify(estadoAvatar));
                    statusAvatar.textContent = 'Avatar, armário, recompensas e placar salvos somente neste navegador.';
                    return true;
                } catch {
                    statusAvatar.textContent = 'Este navegador não permitiu salvar. O avatar e as roupinhas continuam disponíveis enquanto a página estiver aberta.';
                    return false;
                }
            }

            function atualizarRecompensaDoDia() {
                atualizarDia();
                recompensaDia.textContent = estadoAvatar.dia.pecas >= 2
                    ? 'Você já ganhou 2 de 2 roupinhas hoje. Amanhã começa uma nova chance.'
                    : `Hoje: ${estadoAvatar.dia.pecas} de 2 roupinhas desbloqueadas. Faça 3 acertos para ganhar uma; com 6, pode ganhar duas.`;
            }

            function desenharAvatar() {
                const tom = coresPele[estadoAvatar.avatar.pele];
                const cabelo = coresCabelo[estadoAvatar.avatar.cabelo];
                const mecha = coresMechas[estadoAvatar.avatar.corMechas];
                ['avatar-rosto', 'avatar-orelha-esquerda', 'avatar-orelha-direita', 'avatar-pescoco', 'avatar-bracos', 'avatar-pernas', 'avatar-mao-na-cintura'].forEach(id => {
                    document.getElementById(id).setAttribute('fill', tom);
                });
                const fimCabelo = alturasCabelo[estadoAvatar.avatar.comprimento];
                document.getElementById('avatar-cabelo-atras').setAttribute('d', `M68 82 C57 25 163 25 152 82 L160 ${fimCabelo} Q147 ${fimCabelo + 14} 136 ${fimCabelo - 4} L133 128 H87 L84 ${fimCabelo - 4} Q73 ${fimCabelo + 14} 58 ${fimCabelo} Z`);
                const estilosFranja = {
                    sem: 'M68 84 C69 46 90 31 111 37 C130 30 151 50 152 84 C140 68 129 60 116 57 Q121 69 125 79 Q114 70 110 57 Q101 70 91 79 Q94 65 99 57 C86 61 76 72 68 84 Z',
                    reta: 'M68 84 C69 46 90 31 111 37 C130 30 151 50 152 84 C139 73 126 75 110 73 C95 75 81 72 68 84 Z',
                    lateral: 'M68 84 C69 46 90 31 111 37 C130 30 151 50 152 84 C136 68 122 65 108 74 C96 83 82 86 68 84 Z',
                    cortina: 'M68 84 C69 46 90 31 111 37 C130 30 151 50 152 84 C139 68 128 63 118 61 Q121 70 124 78 Q114 69 110 57 Q105 69 96 78 Q99 67 103 61 C88 64 77 73 68 84 Z',
                    repicada: 'M68 84 C69 46 90 31 111 37 C130 30 151 50 152 84 L137 73 L127 79 L116 71 L105 79 L94 72 L82 82 Z'
                };
                document.getElementById('avatar-cabelo-frente').setAttribute('d', estilosFranja[estadoAvatar.avatar.franja]);
                ['avatar-cabelo-atras', 'avatar-cabelo-frente'].forEach(id => document.getElementById(id).setAttribute('fill', cabelo));
                const escala = largurasCabelo[estadoAvatar.avatar.espessura];
                const transformacao = `translate(110 0) scale(${escala} 1) translate(-110 0)`;
                document.getElementById('avatar-cabelo-atras-transform').setAttribute('transform', transformacao);
                document.getElementById('avatar-cabelo-frente-transform').setAttribute('transform', transformacao);
                const mechasFrente = ['frente', 'combinadas'].includes(estadoAvatar.avatar.mechas);
                const mechasLaterais = ['laterais', 'combinadas'].includes(estadoAvatar.avatar.mechas);
                const camadaFrente = document.getElementById('avatar-mechas-frente');
                const camadaLateral = document.getElementById('avatar-mechas-laterais');
                camadaFrente.setAttribute('display', mechasFrente ? 'inline' : 'none');
                camadaLateral.setAttribute('display', mechasLaterais ? 'inline' : 'none');
                camadaFrente.setAttribute('stroke', mecha);
                camadaLateral.setAttribute('stroke', mecha);
                camadaFrente.setAttribute('transform', transformacao);
                camadaLateral.setAttribute('transform', transformacao);
                document.getElementById('avatar-mecha-lateral-esquerda').setAttribute('d', `M70 85 Q75 107 72 ${fimCabelo}`);
                document.getElementById('avatar-mecha-lateral-direita').setAttribute('d', `M150 85 Q145 107 148 ${fimCabelo}`);

                const roupa = modelosRoupa.find(item => item.id === estadoAvatar.avatar.roupa) || modelosRoupa[0];
                const partesDeBaixo = {
                    saia: 'M64 194 H156 L168 253 H52 Z',
                    shorts: 'M64 194 H156 L153 248 H115 L110 222 L105 248 H67 Z',
                    calca: 'M64 194 H156 L142 288 H115 L110 224 L102 288 H78 Z'
                };
                document.getElementById('avatar-roupa-cima').setAttribute('fill', roupa.blusa);
                document.getElementById('avatar-roupa-baixo').setAttribute('fill', roupa.baixo);
                document.getElementById('avatar-roupa-baixo').setAttribute('d', partesDeBaixo[roupa.tipo]);
                document.getElementById('avatar-detalhe-roupa').setAttribute('stroke', roupa.detalhe);
                document.querySelectorAll('#avatar-menstruacao path[id^="avatar-manga"]').forEach(manga => manga.setAttribute('stroke', roupa.blusa));
                document.querySelectorAll('#avatar-menstruacao path[id^="avatar-punho"]').forEach(punho => punho.setAttribute('stroke', roupa.detalhe));
                document.getElementById('avatar-detalhe-calca').setAttribute('display', roupa.tipo === 'calca' ? 'inline' : 'none');

                const gruposBrinco = { ponto: 'avatar-brincos-ponto', argola: 'avatar-brincos-argola', estrela: 'avatar-brincos-estrela' };
                Object.entries(gruposBrinco).forEach(([tipo, id]) => document.getElementById(id).setAttribute('display', estadoAvatar.avatar.brincos === tipo ? 'inline' : 'none'));
                const corAcessorio = { dourado: '#e3b94e', prateado: '#adb5bd', colorida: '#d63378', dourada: '#e3b94e' };
                document.getElementById('avatar-anel').setAttribute('display', estadoAvatar.avatar.anel === 'nenhum' ? 'none' : 'inline');
                document.getElementById('avatar-anel').setAttribute('stroke', corAcessorio[estadoAvatar.avatar.anel] || '#e3b94e');
                document.getElementById('avatar-pulseira').setAttribute('display', estadoAvatar.avatar.pulseira === 'nenhuma' ? 'none' : 'inline');
                document.getElementById('avatar-pulseira').setAttribute('stroke', corAcessorio[estadoAvatar.avatar.pulseira] || '#d63378');

                const chapeu = document.getElementById('avatar-chapeu');
                const formaChapeu = document.getElementById('avatar-chapeu-forma');
                const abaChapeu = document.getElementById('avatar-chapeu-aba');
                chapeu.setAttribute('display', estadoAvatar.avatar.chapeu === 'nenhum' ? 'none' : 'inline');
                if (estadoAvatar.avatar.chapeu === 'tiara') {
                    formaChapeu.setAttribute('d', 'M73 69 Q110 28 147 69');
                    formaChapeu.setAttribute('fill', 'none');
                    formaChapeu.setAttribute('stroke', '#e3b94e');
                    formaChapeu.setAttribute('stroke-width', '5');
                    abaChapeu.setAttribute('display', 'none');
                } else if (estadoAvatar.avatar.chapeu === 'gorro') {
                    formaChapeu.setAttribute('d', 'M72 61 Q75 24 110 27 Q145 24 148 61 Q110 50 72 61 Z');
                    formaChapeu.setAttribute('fill', '#754a8e');
                    formaChapeu.setAttribute('stroke', '#513568');
                    formaChapeu.setAttribute('stroke-width', '2');
                    abaChapeu.setAttribute('d', 'M74 58 Q110 70 146 58');
                    abaChapeu.setAttribute('stroke', '#e6d6f5');
                    abaChapeu.setAttribute('display', 'inline');
                } else {
                    formaChapeu.setAttribute('d', 'M72 61 Q77 29 110 28 Q143 29 148 61 Q110 51 72 61 Z');
                    formaChapeu.setAttribute('fill', '#ed8c69');
                    formaChapeu.setAttribute('stroke', '#a64d4d');
                    formaChapeu.setAttribute('stroke-width', '2');
                    abaChapeu.setAttribute('d', 'M70 60 Q110 73 151 60');
                    abaChapeu.setAttribute('stroke', '#a64d4d');
                    abaChapeu.setAttribute('display', 'inline');
                }

                document.getElementById('avatar-mochila-atras').setAttribute('display', estadoAvatar.avatar.bolsa === 'mochila' ? 'inline' : 'none');
                document.getElementById('avatar-bolsa').setAttribute('display', estadoAvatar.avatar.bolsa === 'bolsa' ? 'inline' : 'none');
                const gruposSapato = { tenis: 'avatar-sapato-tenis', bota: 'avatar-sapato-bota', sandalia: 'avatar-sapato-sandalia' };
                Object.entries(gruposSapato).forEach(([tipo, id]) => document.getElementById(id).setAttribute('display', estadoAvatar.avatar.sapatos === tipo ? 'inline' : 'none'));

                const franjaAcessivel = estadoAvatar.avatar.franja === 'sem' ? 'sem franja' : `com franja ${estadoAvatar.avatar.franja}`;
                document.getElementById('titulo-avatar').textContent = `Bonequinha personalizada, cabelo ${estadoAvatar.avatar.comprimento} ${franjaAcessivel}, vestindo ${roupa.nome}`;
            }

            function mostrarArmario() {
                armario.replaceChildren();
                modelosRoupa.forEach(roupa => {
                    const desbloqueada = estadoAvatar.armario.includes(roupa.id);
                    const botaoRoupa = document.createElement('button');
                    botaoRoupa.type = 'button';
                    botaoRoupa.className = 'roupa-item';
                    botaoRoupa.disabled = !desbloqueada;
                    botaoRoupa.setAttribute('aria-pressed', String(estadoAvatar.avatar.roupa === roupa.id));
                    botaoRoupa.setAttribute('aria-label', `${roupa.nome}: ${estadoAvatar.avatar.roupa === roupa.id ? 'vestindo' : desbloqueada ? 'desbloqueada' : 'bloqueada'}`);
                    const amostra = document.createElement('span');
                    amostra.className = 'roupa-amostra';
                    amostra.style.background = `linear-gradient(145deg, ${roupa.blusa} 50%, ${roupa.baixo} 50%)`;
                    const nome = document.createElement('span');
                    nome.className = 'roupa-nome';
                    nome.append(document.createTextNode(roupa.nome));
                    const estado = document.createElement('small');
                    estado.textContent = !desbloqueada ? 'Bloqueada · ganhe no jogo' : estadoAvatar.avatar.roupa === roupa.id ? 'Vestindo' : 'Desbloqueada';
                    nome.appendChild(estado);
                    botaoRoupa.append(amostra, nome);
                    if (desbloqueada) {
                        botaoRoupa.addEventListener('click', () => {
                            estadoAvatar.avatar.roupa = roupa.id;
                            desenharAvatar();
                            mostrarArmario();
                            salvarAvatar();
                        });
                    }
                    armario.appendChild(botaoRoupa);
                });
                const total = estadoAvatar.armario.length;
                contadorRoupas.textContent = `${total} de ${modelosRoupa.length} roupinhas desbloqueadas`;
            }

            function sincronizarControlesAvatar() {
                const campos = {
                    'avatar-tom-pele': 'pele',
                    'avatar-cor-cabelo': 'cabelo',
                    'avatar-comprimento-cabelo': 'comprimento',
                    'avatar-volume-cabelo': 'espessura',
                    'avatar-franja': 'franja',
                    'avatar-mechas': 'mechas',
                    'avatar-cor-mechas': 'corMechas',
                    'avatar-chapeu-escolha': 'chapeu',
                    'avatar-brincos-escolha': 'brincos',
                    'avatar-bolsa-escolha': 'bolsa',
                    'avatar-anel-escolha': 'anel',
                    'avatar-pulseira-escolha': 'pulseira',
                    'avatar-sapatos-escolha': 'sapatos'
                };
                Object.entries(campos).forEach(([id, propriedade]) => {
                    document.getElementById(id).value = estadoAvatar.avatar[propriedade];
                });
            }

            function desbloquearRoupasDoDia(pontos) {
                atualizarDia();
                if (pontos < 3) return `Você acertou ${pontos} de 6. Faça pelo menos 3 acertos em uma rodada para ganhar uma roupinha.`;
                if (estadoAvatar.dia.pecas >= 2) return 'Você já ganhou o limite de 2 roupinhas hoje. Amanhã pode jogar por novas peças.';

                const quantidadeDesejada = Math.min(2, Math.floor(pontos / 3));
                const vagasDoDia = 2 - estadoAvatar.dia.pecas;
                const novasRoupas = [];
                for (let i = 0; i < Math.min(quantidadeDesejada, vagasDoDia); i += 1) {
                    const proximaRoupa = modelosRoupa.find(item => item.id !== 'inicial' && !estadoAvatar.armario.includes(item.id));
                    if (!proximaRoupa) break;
                    estadoAvatar.armario.push(proximaRoupa.id);
                    estadoAvatar.dia.pecas += 1;
                    novasRoupas.push(proximaRoupa);
                }

                if (!novasRoupas.length) return 'Você já desbloqueou todas as roupinhas do armário. Mandou muito bem!';
                estadoAvatar.avatar.roupa = novasRoupas[novasRoupas.length - 1].id;
                desenharAvatar();
                mostrarArmario();
                const salvo = salvarAvatar();
                atualizarRecompensaDoDia();
                const nomes = novasRoupas.map(item => item.nome).join(' e ');
                return `Você ganhou ${nomes}! Já vesti a última roupinha no seu avatar. ${salvo ? 'As peças ficaram salvas neste navegador.' : 'As peças ficam disponíveis enquanto esta página estiver aberta.'}`;
            }

            function configurarAvatar() {
                const seletores = [
                    ['avatar-tom-pele', 'pele'],
                    ['avatar-cor-cabelo', 'cabelo'],
                    ['avatar-comprimento-cabelo', 'comprimento'],
                    ['avatar-volume-cabelo', 'espessura'],
                    ['avatar-franja', 'franja'],
                    ['avatar-mechas', 'mechas'],
                    ['avatar-cor-mechas', 'corMechas'],
                    ['avatar-chapeu-escolha', 'chapeu'],
                    ['avatar-brincos-escolha', 'brincos'],
                    ['avatar-bolsa-escolha', 'bolsa'],
                    ['avatar-anel-escolha', 'anel'],
                    ['avatar-pulseira-escolha', 'pulseira'],
                    ['avatar-sapatos-escolha', 'sapatos']
                ];
                seletores.forEach(([id, propriedade]) => {
                    document.getElementById(id).addEventListener('change', event => {
                        estadoAvatar.avatar[propriedade] = event.target.value;
                        desenharAvatar();
                        salvarAvatar();
                    });
                });

                document.getElementById('apagar-progresso-avatar').addEventListener('click', () => {
                    if (!window.confirm('Apagar seu avatar personalizado e todas as roupinhas desbloqueadas?')) return;
                    estadoAvatar = estadoInicialAvatar();
                    try { localStorage.removeItem(chaveAvatar); } catch { }
                    sincronizarControlesAvatar();
                    desenharAvatar();
                    mostrarArmario();
                    atualizarRecompensaDoDia();
                    atualizarRanking();
                    statusAvatar.textContent = 'Avatar e progresso apagados deste navegador.';
                });
            }


            function mostrarPergunta(focar = false) {
                const atual = perguntas[indice];
                pergunta.hidden = false;
                pergunta.textContent = atual.texto;
                contador.textContent = `Pergunta ${indice + 1} de ${perguntas.length}`;
                pontuacao.textContent = `Acertos: ${acertos}`;
                barra.setAttribute('aria-valuenow', String(indice + 1));
                preenchimento.style.width = `${((indice + 1) / perguntas.length) * 100}%`;
                opcoes.forEach(botao => { botao.disabled = false; });
                feedback.hidden = true;
                feedback.classList.remove('certo', 'rever');
                proxima.hidden = true;
                novamente.hidden = true;
                resultado.hidden = true;
                resultado.replaceChildren();
                jogo.querySelector('.jogo-opcoes').hidden = false;
                respondida = false;
                if (focar) pergunta.focus();
            }

            function responder(respostaEscolhida) {
                if (respondida) return;
                respondida = true;
                const atual = perguntas[indice];
                const acertou = respostaEscolhida === atual.resposta;
                if (acertou) acertos += 1;
                pontuacao.textContent = `Acertos: ${acertos}`;
                opcoes.forEach(botao => { botao.disabled = true; });
                feedback.classList.add(acertou ? 'certo' : 'rever');
                feedback.textContent = `${acertou ? 'Acertou!' : `A resposta correta é: ${atual.resposta}.`} ${atual.explicacao}`;
                feedback.hidden = false;
                proxima.textContent = indice === perguntas.length - 1 ? 'Ver resultado' : 'Próxima pergunta';
                proxima.hidden = false;
                proxima.focus();
            }

            function mostrarResultado() {
                pergunta.hidden = true;
                jogo.querySelector('.jogo-opcoes').hidden = true;
                feedback.hidden = true;
                proxima.hidden = true;
                novamente.hidden = false;
                contador.textContent = 'Jogo concluído';
                pontuacao.textContent = `Acertos: ${acertos} de ${perguntas.length}`;
                barra.setAttribute('aria-valuenow', String(perguntas.length));
                preenchimento.style.width = '100%';

                const titulo = document.createElement('strong');
                titulo.textContent = acertos === perguntas.length
                    ? 'Mandou muito bem!'
                    : acertos >= 4
                        ? 'Você foi muito bem!'
                        : 'Você completou o jogo!';
                const resumo = document.createElement('span');
                resumo.textContent = `Você acertou ${acertos} de ${perguntas.length}. Cada resposta é uma oportunidade para conhecer melhor o próprio corpo.`;
                const recompensa = document.createElement('span');
                recompensa.className = 'recompensa-resultado';
                recompensa.textContent = desbloquearRoupasDoDia(acertos);
                const pontosRanking = document.createElement('span');
                pontosRanking.className = 'recompensa-resultado';
                pontosRanking.textContent = registrarPontuacaoSemanal(acertos);
                const abrirArmario = document.createElement('a');
                abrirArmario.className = 'link-armario';
                abrirArmario.href = '#criar-avatar';
                abrirArmario.textContent = 'Ver minha bonequinha e meu armário';
                resultado.replaceChildren(titulo, resumo, recompensa, pontosRanking, abrirArmario);
                resultado.hidden = false;
                novamente.focus();
            }

            opcoes.forEach(botao => {
                botao.addEventListener('click', () => responder(botao.dataset.resposta));
            });
            proxima.addEventListener('click', () => {
                if (indice < perguntas.length - 1) {
                    indice += 1;
                    mostrarPergunta(true);
                } else {
                    mostrarResultado();
                }
            });
            novamente.addEventListener('click', () => {
                indice = 0;
                acertos = 0;
                mostrarPergunta(true);
            });

            const imagemAvatar = document.getElementById('avatar-imagem-referencia');
            const svgAvatar = document.getElementById('avatar-menstruacao');
            const ativarEditorAvatar = document.getElementById('ativar-avatar-editor');
            const voltarAvatarIlustrado = document.getElementById('voltar-avatar-ilustrado');
            const abrirEditorAvatar = () => {
                imagemAvatar.hidden = true;
                svgAvatar.hidden = false;
                ativarEditorAvatar.hidden = true;
                voltarAvatarIlustrado.hidden = false;
                desenharAvatar();
            };
            ativarEditorAvatar.addEventListener('click', abrirEditorAvatar);
            voltarAvatarIlustrado.addEventListener('click', () => {
                svgAvatar.hidden = true;
                imagemAvatar.hidden = false;
                ativarEditorAvatar.hidden = false;
                voltarAvatarIlustrado.hidden = true;
            });
            document.querySelectorAll('.grade-controles-avatar select').forEach(controle => {
                controle.addEventListener('change', abrirEditorAvatar, { once: true });
            });
            sincronizarControlesAvatar();
            desenharAvatar();
            mostrarArmario();
            atualizarRecompensaDoDia();
            configurarAvatar();
            atualizarRanking();
            mostrarPergunta();
        })();
    </script>
  <aside class="aviso-educativo-padrao" role="note"><strong>Informação importante:</strong> este conteúdo é educativo e não substitui consulta, diagnóstico ou tratamento individual. Para orientações sobre o seu caso, converse com um profissional de saúde.</aside>
  <nav class="velary-mobile-nav" aria-label="Navegação principal do aplicativo">
    <a href="index.php"><span aria-hidden="true">⌂</span><small>Início</small></a>
    <a href="acompanhamento.php"><span aria-hidden="true">♡</span><small>Meu ciclo</small></a>
    <a class="is-active" href="primeiro-ciclo.php"><span aria-hidden="true">▤</span><small>Aprender</small></a>
    <a href="saude.php"><span aria-hidden="true">＋</span><small>Saúde</small></a>
    <a href="perfil.php"><span aria-hidden="true">◯</span><small>Perfil</small></a>
  </nav>
  <footer class="rodape-tema" aria-label="Links do Velary">
    <a href="index.php">Início</a>
    <a href="temas.php">Todos os temas</a>
    <a href="noticias.php">Artigos e notícias</a>
    <a href="videos.php">Vídeos</a>
    <a href="premium.php">Ideias Premium</a>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/velary-media-fallback.js" defer></script>
  <script src="js/primeiro-ciclo-mobile.js" defer></script>
</body>
</html>
