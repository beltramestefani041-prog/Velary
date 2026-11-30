<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/app.php';
enforcePhaseAccess('sop');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOP — conteúdo educativo</title>
    <link rel="stylesheet" href="home.css">
    <style>
        /* Base do Layout do Site */
        body {
            background-color: #fff5f7;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 40px 20px;
            color: #333;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        /* Barra de Navegação Superior / Voltar */
        .nav-superior {
            display: flex;
            justify-content: flex-start;
            margin-bottom: 20px;
        }

        .btn-voltar {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #c94a70;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: color 0.2s ease;
            padding: 8px 16px;
            border-radius: 20px;
            background-color: #ffffff;
            border: 1px solid #ffe3e8;
            box-shadow: 0 2px 6px rgba(201, 74, 112, 0.02);
        }

        .btn-voltar:hover {
            color: #b3395c;
            border-color: #ffd0da;
            background-color: #fff9fa;
        }

        .btn-voltar svg {
            width: 16px;
            height: 16px;
            fill: currentColor;
        }

        /* Cabeçalho Limpo */
        .header-sop {
            text-align: center;
            margin-bottom: 35px;
        }

        .header-sop h1 {
            color: #c94a70;
            font-size: 2.2rem;
            margin: 0;
            font-weight: bold;
            letter-spacing: -0.5px;
        }

        /* Seção de Introdução e Apoio Educativo para SOP */
        .secao-introducao {
            background-color: #ffffff;
            border: 1px solid #ffe3e8;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(201, 74, 112, 0.02);
            line-height: 1.6;
        }

        .secao-introducao h3 {
            color: #c94a70;
            font-size: 1.3rem;
            margin-top: 0;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .secao-introducao p {
            color: #555;
            font-size: 0.95rem;
            margin: 0 0 15px 0;
        }

        .alerta-medico {
            background-color: #fff2f4;
            border-left: 4px solid #c94a70;
            padding: 15px 20px;
            border-radius: 0 8px 8px 0;
            margin-top: 20px;
            font-size: 0.95rem;
        }

        .alerta-medico strong {
            color: #c94a70;
        }

        /* Layout de Duas Colunas */
        .painel-duplo {
            display: grid;
            grid-template-columns: 1.1fr 1.4fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        @media (max-width: 900px) {
            .painel-duplo {
                grid-template-columns: 1fr;
            }
        }

        /* Blocos Funcionais da Página */
        .bloco-conteudo {
            background-color: #ffffff;
            border: 1px solid #ffe3e8;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(201, 74, 112, 0.02);
            display: flex;
            flex-direction: column;
        }

        .bloco-conteudo h2 {
            color: #c94a70;
            font-size: 1.25rem;
            margin-top: 0;
            margin-bottom: 15px;
            font-weight: 600;
            border-bottom: 1px solid #ffe3e8;
            padding-bottom: 10px;
        }

        /* Contador de Dias do Ciclo */
        .contador-ciclo {
            background-color: #fff2f4;
            border: 1px solid #ffd0da;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            margin-bottom: 20px;
        }

        .contador-numero {
            font-size: 2rem;
            font-weight: bold;
            color: #c94a70;
            display: block;
            margin-bottom: 2px;
        }

        .contador-texto {
            font-size: 0.85rem;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Sintomas Comuns (Checkboxes) */
        .sintomas-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }

        .checkbox-sintoma {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9rem;
            color: #444;
            cursor: pointer;
        }

        .checkbox-sintoma input {
            accent-color: #c94a70;
            width: 16px;
            height: 16px;
        }

        /* Bloco de Notas */
        .bloco-notas {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: auto;
        }

        .bloco-notas label {
            font-size: 0.9rem;
            font-weight: 600;
            color: #c94a70;
        }

        .bloco-notas textarea {
            width: 100%;
            height: 80px;
            border: 1px solid #ffd0da;
            border-radius: 8px;
            padding: 10px;
            font-size: 0.9rem;
            resize: none;
            box-sizing: border-box;
            background-color: #fffcfd;
            outline: none;
        }

        /* Seção do Calendário */
        .secao-calendario {
            margin-top: 10px;
            margin-bottom: 30px;
        }

        .secao-calendario h2 {
            color: #c94a70;
            font-size: 1.4rem;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .config-periodo {
            background-color: #ffffff;
            border: 1px solid #ffe3e8;
            border-radius: 12px 12px 0 0;
            padding: 20px 20px 10px 20px;
            border-bottom: none;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            align-items: flex-end;
        }

        .input-grupo {
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex: 1;
            min-width: 220px;
        }

        .input-grupo label {
            font-weight: 600;
            color: #c94a70;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-grupo input {
            padding: 10px 15px;
            border: 1px solid #ffd0da;
            border-radius: 6px;
            outline: none;
            font-size: 0.9rem;
            background-color: #fffcfd;
        }

        .btn-salvar {
            background-color: #c94a70;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 0.9rem;
            cursor: pointer;
            transition: background 0.2s;
            height: 40px;
        }

        .btn-salvar:hover {
            background-color: #b3395c;
        }

        /* Grade do Calendário */
        .calendario-grade {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 10px;
            text-align: center;
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #ffe3e8;
            box-shadow: 0 4px 12px rgba(201, 74, 112, 0.02);
        }

        .dia-semana {
            font-weight: bold;
            color: #c94a70;
            padding-bottom: 15px;
            font-size: 0.9rem;
            border-bottom: 2px solid #ffe3e8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .dia {
            padding: 18px 0;
            border-radius: 8px;
            font-size: 0.95rem;
            color: #444;
            background-color: #fafafa;
        }

        .dia.menstruacao-dia {
            background-color: #ff8fa3;
            color: #fff;
            font-weight: bold;
        }

        /* --- SISTEMA DE BLOQUEIO PREMIUM (EFEITO GLASS/FROSTED) --- */
        .secao-premium {
            margin-top: 40px;
            background: linear-gradient(135deg, #fffcfd 0%, #fff0f3 100%);
            border: 2px solid #ffd0da;
            border-radius: 16px;
            padding: 30px;
            position: relative; /* Necessário para a sobreposição de bloqueio */
            overflow: hidden;
        }

        .badge-premium {
            display: inline-block;
            background: linear-gradient(90deg, #c94a70, #b3395c);
            color: white;
            font-size: 0.75rem;
            font-weight: bold;
            padding: 4px 12px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }

        .titulo-premium {
            color: #b3395c;
            font-size: 1.6rem;
            margin: 0 0 10px 0;
            font-weight: bold;
        }

        .grid-premium {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 30px;
            /* Efeito visual de desfoque no conteúdo de trás */
            filter: blur(4px); 
            pointer-events: none; /* Desativa cliques nos botões reais lá atrás */
            user-select: none;
            opacity: 0.6;
        }

        /* Tela de Bloqueio por Cima do Conteúdo */
        .bloqueio-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 245, 247, 0.4);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 10;
            text-align: center;
            padding: 20px;
            box-sizing: border-box;
        }

        .bloqueio-conteudo {
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid #ffd0da;
            padding: 30px;
            border-radius: 16px;
            max-width: 450px;
            box-shadow: 0 10px 30px rgba(201, 74, 112, 0.15);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }

        .icone-cadeado {
            background-color: #fff2f4;
            padding: 15px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #ffd0da;
        }

        .icone-cadeado svg {
            width: 32px;
            height: 32px;
            fill: #c94a70;
        }

        .bloqueio-titulo {
            font-size: 1.25rem;
            font-weight: bold;
            color: #b3395c;
            margin: 0;
        }

        .bloqueio-texto {
            font-size: 0.9rem;
            color: #666;
            margin: 0;
            line-height: 1.4;
        }

        .btn-assinar-premium {
            background: linear-gradient(90deg, #c94a70, #b3395c);
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 30px;
            font-weight: bold;
            font-size: 0.95rem;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(201, 74, 112, 0.3);
            transition: transform 0.2s, box-shadow 0.2s;
            text-decoration: none;
        }

        .btn-assinar-premium:hover {
            transform: scale(1.03);
            box-shadow: 0 6px 16px rgba(201, 74, 112, 0.4);
        }

        /* Classes dos Cartões Desfocados */
        .cartao-premium {
            background: #ffffff;
            border: 1px solid #ffe3e8;
            border-radius: 12px;
            padding: 20px;
        }

        .cartao-premium h3 {
            color: #c94a70;
            margin-top: 0;
            border-bottom: 1px dashed #ffd0da;
            padding-bottom: 8px;
        }

        .input-premium-grupo {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 15px;
        }

        .input-premium-grupo input {
            padding: 8px 12px;
            border: 1px solid #ffd0da;
            border-radius: 6px;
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

    <div class="container">
        <div class="header-sop">
            <h1>SOP — conteúdo educativo</h1>
            <p>A síndrome dos ovários policísticos exige avaliação profissional. Sintomas ou cálculos de ciclo, por si só, não confirmam diagnóstico. Esta página mostra um calendário demonstrativo e não interpreta exames.</p>
            <p><a href="https://www.gov.br/saude/pt-br/assuntos/pcdt/s/sindrome-de-ovarios-policisticos" target="_blank" rel="noopener noreferrer">Consultar o protocolo do Ministério da Saúde sobre SOP</a>.</p>
        </div>

        <div class="painel-duplo">
            <div class="bloco-conteudo">
                <h2>Observações sobre o ciclo</h2>
                <p class="nota-ferramenta">Calculadora demonstrativa: mostra datas inseridas por você, não estima diagnóstico e não guarda informações.</p>
                
                <div class="contador-ciclo">
                    <span class="contador-numero" id="dias-ciclo-display">—</span>
                    <span class="contador-texto">Dia do ciclo informado</span>
                </div>

                <div style="margin-bottom: 20px;">
                    <div class="sintomas-grid">
                        <label class="checkbox-sintoma">
                            <input type="checkbox" id="chk-acne"> Acne / Pele Oleosa
                        </label>
                        <label class="checkbox-sintoma">
                            <input type="checkbox" id="chk-colica"> Cólica / Dor pélvica
                        </label>
                    </div>
                </div>

                <div class="bloco-notas">
                    <label for="perguntas-medico">Perguntas para o seu Médico:</label>
                    <textarea id="perguntas-medico" placeholder="Anote aqui dúvidas para a sua consulta..."></textarea>
                </div>
            </div>

            <div class="secao-calendario" style="margin: 0;">
                <div class="config-periodo" style="border-radius: 12px 12px 0 0; border: 1px solid #ffe3e8;">
                    <div class="input-grupo">
                        <label for="data-ultimo-fluxo">Início da última menstruação:</label>
                        <input type="date" id="data-ultimo-fluxo" >
                    </div>
                    <button class="btn-salvar" onclick="calcularSOP()">Atualizar</button>
                </div>
                <div class="calendario-grade" id="grade-calendario"></div>
            </div>
        </div>

        <section class="secao-premium" id="premium-ideias">
            <h2 class="titulo-premium">Recursos opcionais em estudo</h2>
            <p>Organização de anotações e resumos pessoais são ideias para uma versão futura. Não há assinatura, pagamento, interpretação de exames ou acompanhamento clínico neste protótipo.</p>
            <a class="btn-assinar-premium" href="premium.php" style="display:inline-block;text-align:center;text-decoration:none;">Conhecer ideias para o Premium</a>
        </section>
    </div>

    <script>
        // Função do Calendário Gratuito
        function calcularSOP() {
            const dataInput = document.getElementById('data-ultimo-fluxo').value;
            if (!dataInput) {
                alert('Informe a data para ver o calendário demonstrativo.');
                return;
            }
            const [ano, mes, dia] = dataInput.split('-').map(Number);
            const dataUltimoFluxo = new Date(ano, mes - 1, dia);
            const hoje = new Date();
            hoje.setHours(0, 0, 0, 0);
            if (dataUltimoFluxo > hoje) {
                alert('A data informada está no futuro. Confira a data para ver o calendário demonstrativo.');
                return;
            }
            const diasDesdeInicio = Math.floor((hoje - dataUltimoFluxo) / 86400000);
            document.getElementById('dias-ciclo-display').innerText = diasDesdeInicio >= 0 ? diasDesdeInicio + 1 : 0;
            gerarCalendarioHtml(dataUltimoFluxo);
        }

        function gerarCalendarioHtml(dataInicio) {
            const grade = document.getElementById('grade-calendario');
            const primeiroDia = new Date(dataInicio.getFullYear(), dataInicio.getMonth(), 1).getDay();
            const diasNoMes = new Date(dataInicio.getFullYear(), dataInicio.getMonth() + 1, 0).getDate();
            let html = `
                <div class="dia-semana">Dom</div><div class="dia-semana">Seg</div><div class="dia-semana">Ter</div>
                <div class="dia-semana">Qua</div><div class="dia-semana">Qui</div><div class="dia-semana">Sex</div>
                <div class="dia-semana">Sáb</div>`;
            for (let i = 0; i < primeiroDia; i++) html += '<div class="dia"></div>';
            for (let dia = 1; dia <= diasNoMes; dia++) {
                const classe = dia === dataInicio.getDate() ? 'dia menstruacao-dia' : 'dia';
                html += `<div class="${classe}">${dia}</div>`;
            }
            grade.innerHTML = html;
        }

    </script>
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
