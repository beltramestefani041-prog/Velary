<?php
require_once __DIR__ . '/includes/app.php';
$usuarioLogado = !empty($_SESSION['usuario_id']);
$perfilVisual = contentViewer();
$primeiraMenstruacao = isFirstMenstruation($perfilVisual);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
        content="Velary: educação em saúde feminina, informação e autocuidado em todas as fases da vida.">

    <title>Velary | Cuidando de você em cada fase</title>



    <!-- Fontes -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Nunito+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        /* =========================
           CONFIGURAÇÕES GERAIS
        ========================= */

        :root {
            --rosa: #D63378;
            --rosa-escuro: #A92059;
            --rosa-profundo: #791A43;
            --rosa-medio: #EA76A2;
            --rosa-claro: #FFF0F6;
            --rosa-fundo: #FFF8FB;
            --rosa-borda: #F2CADB;
            --branco: #FFFFFF;
            --texto: #44333D;
            --texto-suave: #796773;
            --sombra: 0 10px 28px rgba(169, 32, 89, 0.07);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            position: relative;
            isolation: isolate;
            background: var(--rosa-fundo);
            color: var(--texto);
            font-family: 'Nunito Sans', Arial, sans-serif;
            line-height: 1.7;
        }
a {
            color: inherit;
        }


        /* VELARY 2.0 — atalhos da jornada e áreas de cuidado */
        .jornada-velary { padding: 18px 0 54px; }
        .jornada-painel { background: linear-gradient(135deg,#fff 0%,#fff0f6 100%); border:1px solid var(--rosa-borda); border-radius:24px; padding:clamp(24px,4vw,42px); box-shadow:var(--sombra); }
        .jornada-topo { display:flex; justify-content:space-between; align-items:flex-end; gap:20px; flex-wrap:wrap; margin-bottom:24px; }
        .jornada-topo h2 { color:var(--rosa-profundo); font-size:clamp(30px,4vw,42px); margin:6px 0; }
        .jornada-topo p { color:var(--texto-suave); max-width:620px; margin:0; }
        .jornada-etiqueta { color:var(--rosa-escuro); font-size:12px; font-weight:900; letter-spacing:.13em; text-transform:uppercase; }
        .jornada-acoes { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:14px; }
        .jornada-acao { min-height:150px; display:flex; flex-direction:column; justify-content:space-between; gap:12px; padding:21px; border:1px solid #efd4df; border-radius:18px; background:#fff; color:var(--texto); text-decoration:none; transition:transform .2s,box-shadow .2s,border-color .2s; }
        .jornada-acao:hover { transform:translateY(-4px); border-color:var(--rosa-medio); box-shadow:0 12px 25px rgba(169,32,89,.10); color:var(--texto); }
        .jornada-icone { font-size:25px; }
        .jornada-acao strong { color:var(--rosa-profundo); font-size:17px; }
        .jornada-acao span:last-child { color:var(--texto-suave); font-size:13px; }
        .temas-essenciais { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:14px; margin-top:18px; }
        .tema-essencial { padding:18px; background:rgba(255,255,255,.78); border:1px solid var(--rosa-borda); border-radius:16px; text-decoration:none; color:var(--texto); }
        .tema-essencial strong { display:block; color:var(--rosa-escuro); margin-bottom:5px; }
        .tema-essencial span { font-size:13px; color:var(--texto-suave); }
        @media(max-width:800px){.jornada-acoes{grid-template-columns:1fr 1fr}.temas-essenciais{grid-template-columns:1fr 1fr}}
        @media(max-width:520px){.jornada-acoes,.temas-essenciais{grid-template-columns:1fr}.jornada-acao{min-height:120px}}

        .container {
            width: min(1160px, calc(100% - 40px));
            margin: 0 auto;
        }

        h1,
        h2 {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-weight: 600;
        }


        /* =========================
           CABEÇALHO E LOGO
        ========================= */

        .cabecalho {
            position: relative;
            z-index: 50;
            background: #FFFFFF;
            border-bottom: 1px solid var(--rosa-borda);
            box-shadow: 0 3px 15px rgba(169, 32, 89, 0.04);
        }

        .cabecalho-interno {
            min-height: 82px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            padding-top: 12px;
            padding-bottom: 12px;
        }

        .logo {
            display: inline-flex;
            align-items: center;
            flex-shrink: 0;
            text-decoration: none;
        }

        .logo img {
            display: block;
            width: 165px;
            max-width: 165px;
            max-height: 68px;
            height: auto;
            object-fit: contain;
        }

        .logo-texto {
            color: var(--rosa);
            font-size: 30px;
            font-weight: 800;
        }

        .logo-perfil-grupo {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-shrink: 0;
        }

        .perfil-cabecalho {
            color: var(--texto);
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: color 0.2s;
        }

        .perfil-cabecalho:hover { color: #FFFFFF; }
        .menu {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px 20px;
            list-style: none;
        }

        .menu a {
            color: var(--texto);
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: color 0.2s;
        }

        .menu a:hover {
            color: var(--rosa);
        }

        .botao-menu {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 17px;
            border-radius: 30px;
            background: var(--rosa);
            color: #FFFFFF;
            text-decoration: none;
            font-size: 13px;
            font-weight: 800;
        }

        .botao-menu:hover {
            background: var(--rosa-escuro);
        }


        /* =========================
           DROPDOWN DE TEMAS
        ========================= */

        .dropdown {
            position: relative;
        }

        .dropdown-trigger {
            display: inline-block;
            cursor: pointer;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            z-index: 100;
            min-width: 280px;
            max-width: calc(100vw - 28px);
            padding: 8px 0;
            background: #FFFFFF;
            border: 1px solid var(--rosa-borda);
            border-radius: 14px;
            box-shadow: var(--sombra);
        }

        .dropdown:hover .dropdown-content,
        .dropdown:focus-within .dropdown-content {
            display: block;
        }

        .menu .dropdown-content a {
            display: block;
            padding: 9px 18px;
            color: var(--texto);
            font-size: 13px;
            font-weight: 700;
        }

        .menu .dropdown-content a:hover {
            background: var(--rosa-claro);
            color: var(--rosa);
        }


        /* =========================
           APRESENTAÇÃO PRINCIPAL
        ========================= */

        .hero {
            padding: 48px 0 40px;
        }

        .hero-painel {
            position: relative;
            overflow: hidden;
            padding: clamp(30px, 5vw, 60px);
            border: 1px solid var(--rosa-borda);
            border-radius: 25px;
            background:
                radial-gradient(circle at 95% 10%,
                    rgba(234, 118, 162, 0.18),
                    transparent 31%),
                linear-gradient(120deg, #FFFFFF, #FFF0F6);
            box-shadow: var(--sombra);
        }

        .etiqueta {
            display: inline-block;
            margin-bottom: 16px;
            padding: 7px 13px;
            border-radius: 30px;
            background: #FCE0EB;
            color: var(--rosa-escuro);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .hero h1 {
            max-width: 790px;
            margin-bottom: 18px;
            color: var(--rosa-profundo);
            font-size: clamp(45px, 6vw, 76px);
            line-height: 1.02;
            letter-spacing: -1px;
        }

        .hero h1 span {
            color: var(--rosa);
            font-style: italic;
        }

        .hero-descricao {
            max-width: 720px;
            margin-bottom: 25px;
            color: var(--texto-suave);
            font-size: 16px;
        }

        .hero-acoes {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .botao-principal,
        .botao-secundario {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 45px;
            padding: 11px 19px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 800;
            text-decoration: none;
            transition: 0.2s;
        }

        .botao-principal {
            background: var(--rosa);
            color: #FFFFFF;
        }

        .botao-principal:hover {
            background: var(--rosa-escuro);
            transform: translateY(-2px);
        }

        .botao-secundario {
            background: #FFFFFF;
            border: 1px solid var(--rosa-borda);
            color: var(--rosa-escuro);
        }

        .botao-secundario:hover {
            background: var(--rosa-claro);
        }


        /* =========================
           TÍTULO DAS SEÇÕES
        ========================= */

        .secao {
            padding: 34px 0 48px;
        }

        .secao-cabecalho {
            max-width: 860px;
            margin-bottom: 27px;
        }

        .secao-etiqueta {
            display: block;
            margin-bottom: 7px;
            color: var(--rosa);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.6px;
            text-transform: uppercase;
        }

        .secao-cabecalho h2 {
            margin-bottom: 9px;
            color: var(--rosa-profundo);
            font-size: clamp(28px, 3.2vw, 36px);
            line-height: 1.15;
        }

        .secao-cabecalho p {
            color: var(--texto-suave);
            font-size: 15px;
            line-height: 1.65;
        }


        /* =========================
           CARTÕES DE TEMAS
        ========================= */

        .grid-temas {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .cartao-tema {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            min-height: 225px;
            padding: 24px;
            background: #FFFFFF;
            border: 1px solid var(--rosa-borda);
            border-radius: 18px;
            text-decoration: none;
            box-shadow: 0 4px 18px rgba(169, 32, 89, 0.035);
            transition:
                transform 0.25s,
                border-color 0.25s,
                box-shadow 0.25s;
        }

        .cartao-tema:hover {
            transform: translateY(-5px);
            border-color: var(--rosa-medio);
            box-shadow: var(--sombra);
        }

        .icone-tema {
            display: grid;
            place-items: center;
            width: 47px;
            height: 47px;
            margin-bottom: 15px;
            border-radius: 15px;
            background: var(--rosa-claro);
            color: var(--rosa);
            font-size: 24px;
        }

        .cartao-tema h3 {
            margin-bottom: 8px;
            color: var(--rosa-escuro);
            font-size: 17px;
            font-weight: 800;
            line-height: 1.4;
        }

        .cartao-tema p {
            margin-bottom: 16px;
            color: var(--texto-suave);
            font-size: 14px;
            line-height: 1.6;
        }

        .link-tema {
            margin-top: auto;
            color: var(--rosa);
            font-size: 13px;
            font-weight: 800;
        }


        /* =========================
           ACESSO A VÍDEOS E NOTÍCIAS
        ========================= */

        .grid-conteudos {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .cartao-conteudo {
            display: flex;
            align-items: flex-start;
            gap: 17px;
            padding: 25px;
            background: #FFFFFF;
            border: 1px solid var(--rosa-borda);
            border-radius: 18px;
            text-decoration: none;
            transition: 0.25s;
        }

        .cartao-conteudo:hover {
            border-color: var(--rosa-medio);
            box-shadow: var(--sombra);
            transform: translateY(-3px);
        }

        .cartao-conteudo h3 {
            margin-bottom: 6px;
            color: var(--rosa-escuro);
            font-size: 17px;
        }

        .cartao-conteudo p {
            margin-bottom: 10px;
            color: var(--texto-suave);
            font-size: 14px;
        }

        .cartao-conteudo span:last-child {
            color: var(--rosa);
            font-size: 13px;
            font-weight: 800;
        }


        /* =========================
           SOBRE O PROJETO
        ========================= */

        .sobre {
            padding: 30px;
            background: linear-gradient(120deg, #FFFFFF, #FFF0F6);
            border: 1px solid var(--rosa-borda);
            border-radius: 20px;
        }

        .sobre h2 {
            margin-bottom: 12px;
            color: var(--rosa-profundo);
            font-size: clamp(28px, 3vw, 34px);
            line-height: 1.2;
        }

        .sobre p {
            max-width: 760px;
            margin-bottom: 12px;
            color: var(--texto-suave);
            font-size: 15px;
            line-height: 1.7;
        }

        .aviso-saude {
            margin-top: 18px;
            padding: 15px 18px;
            border-left: 4px solid var(--rosa);
            border-radius: 8px;
            background: #FFFFFF;
            color: #704A5B;
            font-size: 13px;
        }


        /* =========================
           RODAPÉ
        ========================= */

        .rodape {
            margin-top: 20px;
            padding: 29px 0;
            background: var(--rosa-profundo);
            color: #FFFFFF;
        }

        .rodape-interno {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }

        .rodape .logo img {
            width: 125px;
            max-width: 125px;
            max-height: 45px;
        }

        .rodape .logo-texto {
            color: #FFFFFF;
        }

        .rodape p,
        .rodape small {
            color: #FBE6EF;
            font-size: 13px;
        }


        /* =========================
           RESPONSIVIDADE
        ========================= */

        @media (max-width: 1000px) {

            .cabecalho-interno {
                flex-wrap: wrap;
            }

            .menu {
                order: 3;
                width: 100%;
                padding-top: 12px;
                border-top: 1px solid var(--rosa-borda);
                justify-content: flex-start;
            }

            .grid-temas {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 650px) {

            .container {
                width: calc(100% - 28px);
            }

            .logo img {
                width: 140px;
                max-width: 140px;
                max-height: 58px;
            }

            .botao-menu {
                padding: 9px 12px;
                font-size: 12px;
            }

            .menu {
                gap: 10px 15px;
            }

            .menu a {
                font-size: 12px;
            }

            .hero {
                padding-top: 26px;
            }

            .hero-painel {
                border-radius: 20px;
            }

            .hero h1 {
                font-size: 48px;
            }

            .grid-temas,
            .grid-conteudos {
                grid-template-columns: 1fr;
            }

            .cartao-tema {
                min-height: 190px;
            }

            .sobre {
                padding: 22px;
            }

            .rodape-interno {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
    <link rel="stylesheet" href="css/marca-dagua.css">
    <link rel="stylesheet" href="css/guia-flutuante.css">
    <script src="guia-flutuante.js" defer></script>
  <link rel="stylesheet" href="css/velary-bootstrap-compat.css">
  <link rel="stylesheet" href="css/velary-intro.css">
  <link rel="stylesheet" href="css/velary-glass-mobile.css">
</head>

<body class="pagina-inicial-velary">

    <!-- CABEÇALHO -->

    <header class="cabecalho">

        <div class="container cabecalho-interno">

            <div class="logo-perfil-grupo"><a href="index.php" class="logo logo-wordmark" aria-label="Página inicial do Velary">Velary</a><?php if ($usuarioLogado): ?><a href="acompanhamento.php" class="perfil-cabecalho botao-menu">Acompanhamento</a><a href="perfil.php" class="perfil-cabecalho botao-menu">Meu perfil</a><?php else: ?><a href="cadastro.php?login=1" class="perfil-cabecalho botao-menu">Entrar</a><a href="cadastro.php?criar=1" class="perfil-cabecalho botao-menu">Criar conta</a><?php endif; ?></div>

            <nav class="velary-primary-nav" aria-label="Menu principal">
                <ul class="menu">
                    <li><a href="index.php" aria-current="page">Início</a></li>
                    <li class="menu-dropdown">
                        <button class="menu-dropdown__toggle" type="button" aria-expanded="false">Explorar <span aria-hidden="true">⌄</span></button>
                        <div class="menu-dropdown__panel">
                            <a href="temas.php">Todas as fases</a>
                            <a href="primeiro-ciclo.php">Primeira menstruação</a>
                            <a href="tentantes.php">Tentantes e fertilidade</a>
                            <a href="gestacao.php">Gestação</a>
                            <a href="sop.php">SOP</a>
                            <a href="endometriose.php">Endometriose</a>
                            <a href="menopausa.php">Climatério e menopausa</a>
                        </div>
                    </li>
                    <li class="menu-dropdown">
                        <button class="menu-dropdown__toggle" type="button" aria-expanded="false">Aprender <span aria-hidden="true">⌄</span></button>
                        <div class="menu-dropdown__panel">
                            <a href="noticias.php">Artigos e notícias</a>
                            <a href="videos.php">Vídeos educativos</a>
                            <a href="corpo.php">Conheça seu corpo</a>
                            <a href="prevencao.php">Prevenção</a>
                        </div>
                    </li>
                    <li><a href="saude.php">Saúde e serviços</a></li>
                    <li><a href="privacidade.php">Privacidade</a></li>
                </ul>
            </nav>

            <a href="<?php echo $usuarioLogado ? 'acompanhamento.php' : 'cadastro.php?criar=1'; ?>" class="botao-menu velary-header-cta">
                <?php echo $usuarioLogado ? 'Meu acompanhamento' : 'Criar minha conta'; ?>
            </a>

        </div>

    </header>


    <!-- CONTEÚDO PRINCIPAL -->

    <main>

        <!-- APRESENTAÇÃO -->

        <section class="hero">

            <div class="container">

                <div class="hero-painel">
                    <div class="hero-copy">
                        <span class="etiqueta">Informação, acolhimento e autocuidado</span>
                        <h1>Conhecer seu corpo é um cuidado para <span>a vida toda.</span></h1>
                        <p class="hero-descricao">Um espaço de educação e acompanhamento da saúde feminina, com conteúdos confiáveis para cada fase da vida — da primeira menstruação ao climatério.</p>
                        <div class="hero-acoes">
                            <a class="botao-principal" href="<?php echo $usuarioLogado ? 'acompanhamento.php' : 'cadastro.php?criar=1'; ?>"><?php echo $usuarioLogado ? 'Acessar meu acompanhamento' : 'Começar minha jornada'; ?></a>
                            <a class="botao-secundario" href="temas.php">Explorar temas</a>
                        </div>
                        <div class="hero-trust"><span>✿</span> Conteúdo educativo, cuidado e informação em um só lugar.</div>
                    </div>
                    <div class="hero-illustration" aria-label="Ilustração de acolhimento e saúde feminina">
                        <img src="img/avatars/velary-avatar-primeiro-ciclo-retrato.png" alt="Personagem ilustrada do Velary, com roupa rosa, mochila e uma flor" width="590" height="930" fetchpriority="high">
                        <span class="hero-glass-note"><strong>Velary</strong><small>Saúde feminina em todas as fases</small></span>
                    </div>
                </div>

            </div>

        </section>






        <!-- VELARY 2.0: ACESSO À EXPERIÊNCIA E AO ACOMPANHAMENTO -->
        <section class="jornada-velary" aria-labelledby="jornada-titulo">
            <div class="container">
                <div class="jornada-painel">
                    <?php if ($primeiraMenstruacao): ?><div style="margin-bottom:18px;padding:14px 17px;border:1px solid #efc5d7;border-radius:14px;background:#fff0f6;color:#6c2947"><strong>Seu espaço de primeira menstruação:</strong> conteúdos educativos adequados, artigos, vídeos e serviços de saúde estão sempre disponíveis.</div><?php endif; ?>
                    <div class="jornada-topo">
                        <div>
                            <span class="jornada-etiqueta">Seu espaço de informação e autocuidado</span>
                            <h2 id="jornada-titulo">Sua jornada começa por aqui.</h2>
                            <p>Explore conteúdos organizados por temas ou acesse seu espaço pessoal para registrar informações e acompanhar sua jornada.</p>
                        </div>
                        <a class="botao-menu" href="<?php echo $usuarioLogado ? 'acompanhamento.php' : 'cadastro.php?criar=1'; ?>"><?php echo $usuarioLogado ? 'Abrir meu acompanhamento' : 'Criar minha conta'; ?></a>
                    </div>
                    <div class="jornada-acoes">
                        <a class="jornada-acao" href="temas.php"><span class="jornada-icone" aria-hidden="true">✿</span><strong>Explorar todos os temas</strong><span>Conheça as áreas de saúde feminina em páginas próprias.</span></a>
                        <a class="jornada-acao" href="acompanhamento.php"><span class="jornada-icone" aria-hidden="true">♡</span><strong>Meu acompanhamento</strong><span>Registre ciclo, sintomas, humor e diário emocional após entrar.</span></a>
                        <?php if ($usuarioLogado): ?><a class="jornada-acao" href="relatorios.php"><span class="jornada-icone" aria-hidden="true">▤</span><strong>Meus relatórios</strong><span>Organize seus registros e gere um resumo em PDF para levar à consulta.</span></a><?php endif; ?>
                        <a class="jornada-acao" href="perfil.php"><span class="jornada-icone" aria-hidden="true">☼</span><strong>Meu perfil</strong><span>Consulte e atualize suas informações pessoais.</span></a>
                        <a class="jornada-acao" href="saude.php"><span class="jornada-icone" aria-hidden="true">＋</span><strong>Onde buscar atendimento</strong><span>UBS, postos de saúde, UPA 24h e canais de apoio.</span></a>
                        <?php if (($perfilVisual['fase_vida'] ?? '') === 'gestacao'): ?><a class="jornada-acao" href="gravidez-acompanhamento.php"><span class="jornada-icone" aria-hidden="true">♡</span><strong>Meu bebê semana a semana</strong><span>Acompanhe a linha do tempo, agende consultas e convide seu parceiro.</span></a><?php endif; ?>
                        <a class="jornada-acao" href="corpo.php"><span class="jornada-icone" aria-hidden="true">♡</span><strong>Conheça seu corpo</strong><span>Aprenda sobre útero, ovários e anatomia com demonstrações.</span></a>
                        <a class="jornada-acao" href="prevencao.php"><span class="jornada-icone" aria-hidden="true">＋</span><strong>Prevenção e exames</strong><span>Informação sobre HPV, colo do útero e saúde das mamas.</span></a>
                    </div>
                    <div class="temas-essenciais" aria-label="Temas em destaque">
                        <a class="tema-essencial" href="primeiro-ciclo.php"><strong>Primeiro ciclo</strong><span>Menarca e mudanças da adolescência</span></a>
                        <a class="tema-essencial" href="saude-integral.php"><strong>Saúde integral</strong><span>Bem-estar e autocuidado ao longo da vida</span></a>
                        <?php if (!$primeiraMenstruacao): ?>
                        <a class="tema-essencial" href="sop.php"><strong>SOP</strong><span>Informação sobre síndrome dos ovários policísticos</span></a>
                        <a class="tema-essencial" href="endometriose.php"><strong>Endometriose</strong><span>Sintomas, informação e busca por cuidado</span></a>
                        <a class="tema-essencial" href="tentantes.php"><strong>Tentantes</strong><span>Fertilidade e planejamento reprodutivo</span></a>
                        <a class="tema-essencial" href="gestacao.php"><strong>Gestação</strong><span>Conteúdos educativos para essa fase</span></a>
                        <a class="tema-essencial" href="menopausa.php"><strong>Menopausa</strong><span>Climatério e transições hormonais</span></a>
                        <?php endif; ?>
                        <a class="tema-essencial" href="noticias.php"><strong>Artigos educativos</strong><span>Informações organizadas e confiáveis</span></a>
                        <a class="tema-essencial" href="videos.php"><strong>Vídeos educativos</strong><span>Aprenda por conteúdos audiovisuais</span></a>
                        <a class="tema-essencial" href="corpo.php"><strong>Conheça seu corpo</strong><span>Anatomia e variações do útero em slides</span></a>
                        <a class="tema-essencial" href="prevencao.php"><strong>Prevenção</strong><span>Vacinação e detecção precoce de câncer</span></a>
                    </div>
                </div>
            </div>
        </section>

        <!-- QUEM SOMOS -->

        <section class="secao" id="sobre">

            <div class="container">

                <div class="sobre">

                    <h2>Quem somos</h2>

                    <p>
                        O Velary é uma proposta acadêmica de plataforma
                        digital voltada à educação em saúde feminina.
                        Sua proposta é organizar informações sobre
                        diferentes fases da vida em páginas específicas,
                        oferecendo uma experiência mais clara e acolhedora.
                    </p>

                    <p>
                        A plataforma busca incentivar o conhecimento
                        do próprio corpo, a prevenção e o autocuidado,
                        respeitando as particularidades de cada mulher.
                    </p>

                    <div class="aviso-saude">

                        <strong>Informação com responsabilidade:</strong>
                        o Velary tem finalidade educativa. Seus conteúdos
                        não substituem consultas, exames, diagnósticos
                        ou tratamentos indicados por profissionais
                        de saúde qualificados.

                    </div>

                </div>

            </div>

        </section>

        <!-- OUTRAS ÁREAS DO VELARY -->

        <section class="secao">

            <div class="container">

                <div class="secao-cabecalho">

                    <span class="secao-etiqueta">
                        Continue explorando
                    </span>

                    <h2>
                        Informação para além das páginas temáticas
                    </h2>

                    <p>
                        Acesse conteúdos complementares sem sobrecarregar
                        a página inicial.
                    </p>

                </div>


                <div class="grid-conteudos">

                    <a href="videos.php" class="cartao-conteudo">

                        <div>

                            <h3>Vídeos educativos</h3>

                            <p>
                                Assista a vídeos e palestras sobre
                                saúde feminina, prevenção e bem-estar.
                            </p>

                            <span>Explorar vídeos →</span>

                        </div>

                    </a>


                    <a href="noticias.php" class="cartao-conteudo">

                        <div>

                            <h3>Artigos, estudos e notícias</h3>

                            <p>
                                Consulte matérias e publicações de
                                instituições e fontes científicas.
                            </p>

                            <span>Ler conteúdos →</span>

                        </div>

                    </a>

                </div>

            </div>

        </section>

    </main>


    <dialog class="velary-intro" id="velary-intro" aria-labelledby="velary-intro-title" aria-describedby="velary-intro-description" hidden>
        <h2 class="velary-intro__sr-only" id="velary-intro-title">Velary — saúde feminina em todas as fases</h2>
        <p class="velary-intro__sr-only" id="velary-intro-description">A flor Velary se abre suavemente e revela a marca.</p>
        <button class="velary-intro__skip" type="button">Pular abertura</button>
        <div class="velary-intro__stage" aria-hidden="true">
            <div class="velary-intro__brand-art">
                <svg class="velary-intro__flower" viewBox="0 0 180 180" role="presentation" focusable="false">
                    <defs><linearGradient id="velary-flower-gradient" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#f5a8c4"/><stop offset="1" stop-color="#c52f70"/></linearGradient></defs>
                    <g class="velary-flower-petals" fill="url(#velary-flower-gradient)" stroke="#b42b65" stroke-width="1.4">
                        <ellipse cx="90" cy="44" rx="17" ry="39"/>
                        <ellipse cx="90" cy="44" rx="17" ry="39" transform="rotate(45 90 90)"/>
                        <ellipse cx="90" cy="44" rx="17" ry="39" transform="rotate(90 90 90)"/>
                        <ellipse cx="90" cy="44" rx="17" ry="39" transform="rotate(135 90 90)"/>
                        <ellipse cx="90" cy="44" rx="17" ry="39" transform="rotate(180 90 90)"/>
                        <ellipse cx="90" cy="44" rx="17" ry="39" transform="rotate(225 90 90)"/>
                        <ellipse cx="90" cy="44" rx="17" ry="39" transform="rotate(270 90 90)"/>
                        <ellipse cx="90" cy="44" rx="17" ry="39" transform="rotate(315 90 90)"/>
                    </g>
                    <circle cx="90" cy="90" r="12" fill="#f8d8e5" stroke="#b42b65" stroke-width="2"/>
                    <path d="M90 103 C88 125 101 137 93 159 M91 132 C73 122 61 123 50 130 C62 145 77 147 94 139 M96 137 C112 124 129 123 141 131 C130 145 111 149 94 143" fill="none" stroke="#a65b78" stroke-width="4" stroke-linecap="round"/>
                </svg>
                <div class="velary-intro__wordmark">Velary</div>
                <div class="velary-intro__tagline">Saúde feminina em todas as fases</div>
            </div>
        </div>
    </dialog>

    <!-- Navegação inferior: experiência mobile -->
    <nav class="velary-mobile-nav" aria-label="Navegação principal do aplicativo">
        <a class="is-active" href="index.php"><span aria-hidden="true">⌂</span><small>Início</small></a>
        <a href="acompanhamento.php"><span aria-hidden="true">♡</span><small>Meu ciclo</small></a>
        <a href="primeiro-ciclo.php"><span aria-hidden="true">▤</span><small>Aprender</small></a>
        <a href="saude.php"><span aria-hidden="true">＋</span><small>Saúde</small></a>
        <a href="perfil.php"><span aria-hidden="true">◯</span><small>Perfil</small></a>
    </nav>

    <!-- RODAPÉ -->

    <footer class="rodape">

        <div class="container rodape-interno">

            <a href="index.php" class="logo logo-wordmark" aria-label="Página inicial do Velary">Velary</a>

            <p>
                Velary — educação em saúde feminina e autocuidado.
            </p>

            <small>
                Projeto acadêmico • ADS
            </small>
            <a href="premium.php">Ideias para o Velary Premium</a>

        </div>

    </footer>

    <aside class="guia-velary" aria-label="Mini tutorial do Velary">
        <section class="guia-velary__painel" id="guia-velary-painel" aria-labelledby="guia-velary-titulo" hidden>
            <div class="guia-velary__cabecalho">
                <div>
                    <span class="guia-velary__etiqueta">Guia rápido</span>
                    <h2 id="guia-velary-titulo">Por onde você quer começar?</h2>
                </div>
                <button class="guia-velary__fechar" type="button" aria-label="Fechar mini tutorial">×</button>
            </div>
            <p class="guia-velary__pergunta" id="guia-velary-pergunta">Escolha a área que combina com seu momento:</p>
            <div class="guia-velary__areas" id="guia-velary-areas">
                <button type="button" data-guia-area="primeiro-ciclo">Primeira menstruação</button>
                <button type="button" data-guia-area="tentantes">Tentantes e fertilidade</button>
                <button type="button" data-guia-area="gestacao">Gestação</button>
                <button type="button" data-guia-area="saude-integral">Saúde e autocuidado</button>
                <button type="button" data-guia-area="menopausa">Climatério e menopausa</button>
                <button type="button" data-guia-area="maturidade">Maturidade</button>
            </div>
            <section class="guia-velary__passos" id="guia-velary-passos" aria-live="polite" hidden>
                <button class="guia-velary__voltar" type="button">← Escolher outra área</button>
                <div class="guia-velary__mini-tela" aria-hidden="true">
                    <div class="guia-velary__mini-topo"><span class="guia-velary__mini-pontos"><i></i><i></i><i></i></span><span>Velary</span></div>
                    <div class="guia-velary__mini-conteudo">
                        <span class="guia-velary__mini-etiqueta" id="guia-velary-mini-etiqueta">Prévia da tela</span>
                        <strong id="guia-velary-mini-titulo"></strong>
                        <p id="guia-velary-mini-resumo"></p>
                        <div class="guia-velary__mini-cartoes"><span id="guia-velary-mini-card-1"></span><span id="guia-velary-mini-card-2"></span></div>
                    </div>
                </div>
                <h3 id="guia-velary-area-titulo"></h3>
                <div class="guia-velary__slide-info" aria-live="polite">
                    <span id="guia-velary-slide-contador">Tela 1 de 3</span>
                    <strong id="guia-velary-slide-titulo"></strong>
                    <p id="guia-velary-area-descricao"></p>
                </div>
                <div class="guia-velary__controles" aria-label="Navegação do mini tutorial">
                    <button id="guia-velary-anterior" type="button" aria-label="Tela anterior">‹ Anterior</button>
                    <div class="guia-velary__pontos" role="group" aria-label="Escolher tela do mini tutorial">
                        <button type="button" data-guia-slide="0" aria-label="Tela 1 de 3" aria-current="step"></button>
                        <button type="button" data-guia-slide="1" aria-label="Tela 2 de 3"></button>
                        <button type="button" data-guia-slide="2" aria-label="Tela 3 de 3"></button>
                    </div>
                    <button id="guia-velary-proxima" type="button" aria-label="Próxima tela">Próxima ›</button>
                </div>
                <a class="guia-velary__abrir" id="guia-velary-link" href="temas.php">Abrir este tema</a>
                <small>O Velary oferece informação educativa e não substitui acompanhamento profissional.</small>
            </section>
        </section>
        <button class="guia-velary__lancador" id="guia-velary-toggle" type="button" aria-expanded="false" aria-controls="guia-velary-painel">
            <span class="guia-velary__flor" aria-hidden="true">✿</span>
            <span class="guia-velary__texto"><strong>Primeira vez aqui?</strong><small>Abra o mini tutorial</small></span>
            <span class="guia-velary__seta" aria-hidden="true">⌃</span>
        </button>
    </aside>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/velary-media-fallback.js" defer></script>
  <script src="js/velary-mobile.js" defer></script>
  <script src="velary-intro.js" defer></script>
</body>

</html>
