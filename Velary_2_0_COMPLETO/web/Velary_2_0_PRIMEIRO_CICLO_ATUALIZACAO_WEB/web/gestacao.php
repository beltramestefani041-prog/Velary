<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/app.php';
enforcePhaseAccess('gestacao');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Velary - Gestação</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background-color: #fff5f7; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333; padding-bottom: 60px; }
        .container { max-width: 1100px; margin: 0 auto; padding: 0 20px; }

        /* Cabeçalho */
        header { background-color: #ffffff; border-bottom: 1px solid #ffe3e8; padding: 15px 0; margin-bottom: 30px; box-shadow: 0 2px 8px rgba(201, 74, 112, 0.05); }
        .header-top { display: flex; align-items: center; justify-content: space-between; }
        .logo { font-size: 1.4rem; font-weight: bold; color: #c94a70; text-decoration: none; }
        .btn-voltar { color: #555; text-decoration: none; font-weight: 600; font-size: 0.9rem; }

        /* Banner Principal com Imagem */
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
        .interativo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .card-ferramenta { background: #ffffff; border: 1px solid #ffe3e8; border-radius: 12px; padding: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.02); }
        .card-ferramenta h2 { color: #c94a70; font-size: 1.2rem; margin-bottom: 15px; }

        /* Formulários e Inputs */
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 0.85rem; font-weight: bold; color: #555; margin-bottom: 5px; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 10px; border: 1px solid #ffd0da; border-radius: 8px; font-family: inherit; font-size: 0.9rem; outline: none; background-color: #fffcfd; }
        .form-group input:focus, .form-group textarea:focus { border-color: #c94a70; }
        
        /* Checkboxes e Mapeamento */
        .checkbox-group { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 5px; }
        .checkbox-label { display: flex; align-items: center; gap: 5px; font-size: 0.82rem; color: #444; background: #fff0f3; padding: 6px 10px; border-radius: 6px; border: 1px solid #ffd0da; cursor: pointer; }
        .checkbox-label input { width: auto; cursor: pointer; }

        .btn-salvar { background-color: #c94a70; color: white; border: none; padding: 10px 15px; border-radius: 8px; font-weight: bold; cursor: pointer; width: 100%; transition: background 0.2s; margin-bottom: 8px; }
        .btn-salvar:hover { background-color: #b03d5f; }
        .btn-secundario { background-color: #fff0f3; color: #c94a70; border: 1px solid #ffd0da; }
        .btn-secundario:hover { background-color: #ffe3e8; }

        /* Lista de Registros */
        .lista-consultas { list-style: none; margin-top: 10px; }
        .lista-consultas li { background: #fff0f3; padding: 8px 12px; border-radius: 6px; font-size: 0.85rem; margin-bottom: 6px; color: #444; border-left: 3px solid #c94a70; }

        /* Seção de Vídeo Compacto */
        .secao-video { background: #ffffff; border: 1px solid #ffe3e8; border-radius: 12px; padding: 25px; margin-bottom: 30px; box-shadow: 0 4px 10px rgba(0,0,0,0.02); text-align: center; }
        .secao-video h2 { color: #c94a70; font-size: 1.4rem; margin-bottom: 10px; border-bottom: 2px solid #fff0f3; padding-bottom: 8px; text-align: left; }
        .secao-video p { font-size: 0.9rem; color: #666; margin-bottom: 15px; text-align: left; }
        
        .video-container {
            width: 100%;
            max-width: 320px; /* Largura menor e controlada */
            margin: 0 auto;
            background: #000;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #ffd0da;
        }
        .video-container video {
            width: 100%;
            height: auto;
            display: block;
        }

        /* Seções Educativas */
        .secao-guia { background: #ffffff; border: 1px solid #ffe3e8; border-radius: 12px; padding: 25px; margin-bottom: 25px; }
        .secao-guia h2 { color: #c94a70; font-size: 1.4rem; margin-bottom: 15px; border-bottom: 2px solid #fff0f3; padding-bottom: 8px; }
        
        .grid-dicas { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px; }
        .card-dica { background: #fffcfd; border: 1px solid #ffd0da; border-radius: 12px; padding: 20px; display: flex; flex-direction: column; }
        
        .card-dica h3 { color: #d6456a; font-size: 1.05rem; margin-bottom: 8px; }
        .card-dica ul { list-style: square; padding-left: 18px; font-size: 0.88rem; color: #555; line-height: 1.5; }
        .card-dica p { font-size: 0.88rem; color: #555; line-height: 1.5; }

        /* Tabela Nutricional / Trimestral */
        .tabela-nutricao { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 0.85rem; }
        .tabela-nutricao th, .tabela-nutricao td { border: 1px solid #ffd0da; padding: 10px; text-align: left; }
        .tabela-nutricao th { background-color: #fff0f3; color: #c94a70; }

        /* Guia Prático */
        .card-crise { background-color: #fff0f3; border: 1px solid #ffd0da; border-radius: 12px; padding: 18px; margin-top: 20px; }
        .card-crise h3 { color: #c94a70; font-size: 1.1rem; margin-bottom: 10px; }
        .grid-crise { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; font-size: 0.85rem; color: #555; }
        .item-crise { background: #ffffff; padding: 12px; border-radius: 8px; border: 1px solid #ffe3e8; }

        /* Alerta de Sinais de Atenção */
        .alerta-medico { background-color: #fff3cd; border: 1px solid #ffeeba; border-radius: 12px; padding: 20px; margin-top: 20px; }
        .alerta-medico h3 { color: #856404; font-size: 1.1rem; margin-bottom: 8px; }
        .alerta-medico ul { padding-left: 20px; font-size: 0.88rem; color: #856404; line-height: 1.5; }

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
        <section style="margin:0 0 26px;padding:22px;border:1px solid #efc6d6;border-radius:18px;background:linear-gradient(135deg,#fff,#fff0f6);box-shadow:0 8px 24px rgba(121,26,67,.06)">
            <p style="margin:0 0 6px;color:#a92059;font-weight:800;letter-spacing:.08em;text-transform:uppercase;font-size:.78rem">Velary 2.0 · acompanhamento pessoal</p>
            <h2 style="margin:0 0 8px;color:#791a43">Sua gestação, semana a semana</h2>
            <p style="margin:0 0 14px;color:#665760">Registre a data da última menstruação, explore a linha do tempo do bebê, organize consultas e escolha o que compartilhar com seu parceiro ou parceira.</p>
            <div style="display:flex;gap:10px;flex-wrap:wrap">
                <a href="gravidez-acompanhamento.php" style="display:inline-block;padding:11px 17px;background:#d63378;color:#fff;text-decoration:none;border-radius:999px;font-weight:800">Acompanhar meu bebê</a>
                <a href="consultas.php" style="display:inline-block;padding:11px 17px;background:#fff;color:#791a43;text-decoration:none;border:1px solid #e6b8cc;border-radius:999px;font-weight:800">Minhas consultas</a>
                <a href="parceiro.php" style="display:inline-block;padding:11px 17px;background:#fff;color:#791a43;text-decoration:none;border:1px solid #e6b8cc;border-radius:999px;font-weight:800">Convidar parceiro(a)</a>
            </div>
        </section>
        
        <!-- Banner Principal com a Imagem gestacao.png -->
        <div class="hero-banner">
            <div class="hero-text">
                <h1>Gestação</h1>
                <p>Consulte informações educativas sobre gestação e pré-natal. Os registros desta página são demonstrativos e não fazem acompanhamento clínico da gravidez.</p>
            </div>
            <div>
                <img src="img/gestacao.svg" alt="Gestação" class="hero-img img-expansivel" onclick="abrirModal(this.src)">
                <p style="font-size: 0.75rem; color: #c94a70; text-align: center; margin-top: 5px; font-weight: bold;">Clique para ampliar</p>
            </div>
        </div>

        <!-- SEÇÃO DE VÍDEO LOCAL COMPACTO (videogravidez.mp4) -->
        <div class="secao-video">
            <h2>Vídeo Explicativo: Acompanhamento da Gravidez</h2>
            <p>Assista ao vídeo informativo sobre os cuidados essenciais e o desenvolvimento gestacional.</p>
            <div class="video-container">
                <div class="velary-midia-indisponivel" role="note">O vídeo de gestação não veio incluído no arquivo original do projeto. O conteúdo textual desta página continua disponível.</div>
            </div>
        </div>

        <!-- BLOCOS INTERATIVOS -->
        <div class="interativo-grid">
            
            <!-- Diário Gestacional & Peso -->
            <div class="card-ferramenta">
                <h2>Diário gestacional demonstrativo</h2>
                <div class="form-group">
                    <label>Data do Registro:</label>
                    <input type="date" id="dataGestacao">
                </div>
                <div class="form-group">
                    <label>Semana Gestacional Atual:</label>
                    <input type="number" id="semanaAtual" min="1" max="42" placeholder="Ex: 24">
                </div>
                <div class="form-group">
                    <label>Peso Atual (kg):</label>
                    <input type="number" step="0.1" id="pesoAtual" placeholder="Ex: 68.5">
                </div>
                <button class="btn-salvar" onclick="salvarGestacao()">Testar registro (demonstração)</button>
                <button class="btn-salvar btn-secundario" type="button" onclick="exportarPDF()">Imprimir ou salvar resumo para consulta</button>
            </div>

            <!-- Mapeamento de Sintomas Diários -->
            <div class="card-ferramenta">
                <h2>Mapeador de Sintomas</h2>
                <div class="form-group">
                    <label>Quais sintomas você percebeu hoje?</label>
                    <div class="checkbox-group">
                        <label class="checkbox-label"><input type="checkbox" name="sintomaGestacao" value="Enjoo / Náusea"> Enjoo</label>
                        <label class="checkbox-label"><input type="checkbox" name="sintomaGestacao" value="Inchaço / Retenção"> Inchaço</label>
                        <label class="checkbox-label"><input type="checkbox" name="sintomaGestacao" value="Azia / Refluxo"> Azia</label>
                        <label class="checkbox-label"><input type="checkbox" name="sintomaGestacao" value="Cansaço Extremo"> Cansaço</label>
                        <label class="checkbox-label"><input type="checkbox" name="sintomaGestacao" value="Movimentos do Bebê"> Movimentos</label>
                    </div>
                </div>
                <div class="form-group">
                    <label>Observações Adicionais:</label>
                    <textarea id="obsGestacao" rows="3" placeholder="Ex: Sono agitado, cãibras leves nas pernas, desejos..."></textarea>
                </div>
                <button class="btn-salvar" onclick="salvarObsGestacao()">Testar mapeamento (demonstração)</button>
            </div>

            <!-- Pré-natal & Exames -->
            <div class="card-ferramenta">
                <h2>Próximo Pré-natal / Exame</h2>
                <div class="form-group">
                    <label>Data Agendada:</label>
                    <input type="date" id="dataPreNatal">
                </div>
                <div class="form-group">
                    <label>Consulta ou Ultrassom:</label>
                    <input type="text" id="nomePreNatal" placeholder="Ex: USG Morfológica do Segundo Trimestre">
                </div>
                <button class="btn-salvar" onclick="agendarPreNatal()">Adicionar lembrete temporário</button>
                <ul class="lista-consultas" id="listaPreNatal"></ul>
            </div>

        </div>

        <!-- ABA DE DIÁRIO LIVRE -->
        <div class="card-ferramenta" style="margin-bottom: 25px;">
            <h2>Meu Diário Livre</h2>
            <p style="font-size: 0.88rem; color: #666; margin-bottom: 15px;">Escreva livremente sobre seus sentimentos, cartas para o bebê, memórias ou relatos especiais desta fase.</p>
            <div class="form-group">
                <label>Título do Registro:</label>
                <input type="text" id="tituloDiarioLivre" placeholder="Ex: Senti o primeiro chute forte hoje!">
            </div>
            <div class="form-group">
                <label>Escreva seus pensamentos e relatos:</label>
                <textarea id="textoDiarioLivre" rows="4" placeholder="Escreva aqui tudo o que quiser registrar..."></textarea>
            </div>
            <button class="btn-salvar" onclick="salvarDiarioLivre()">Testar anotação (demonstração)</button>
            <ul class="lista-consultas" id="listaDiarioLivre" style="margin-top: 15px;"></ul>
        </div>

        <!-- INFORMAÇÕES DE PRÉ-NATAL -->
        <section class="secao-guia">
            <h2>Pré-natal e informações confiáveis</h2>
            <p>O pré-natal acompanha a saúde da pessoa gestante e do bebê. Procure uma UBS assim que descobrir ou suspeitar de uma gravidez; a equipe orienta consultas, exames, vacinas e o serviço de referência para cada caso.</p>
            <p>Exames, atividade física, alimentação, medicamentos e suplementos devem ser conversados com a equipe que acompanha a gestação. Necessidades variam, por isso esta página não apresenta um calendário clínico individual nem prescreve condutas.</p>
            <ul>
                <li><a href="https://www.gov.br/saude/pt-br/assuntos/saude-de-a-a-z/g/gravidez/pre-natal" target="_blank" rel="noopener noreferrer">Orientações oficiais sobre pré-natal</a></li>
                <li><a href="https://www.gov.br/saude/pt-br/assuntos/saude-de-a-a-z/g/gravidez/exames-e-vacinas/exames-e-vacinas/" target="_blank" rel="noopener noreferrer">Exames e vacinas na gestação</a></li>
                <li><a href="https://bvsms.saude.gov.br/bvs/publicacoes/caderneta_brasileira_gestante.pdf" target="_blank" rel="noopener noreferrer">Caderneta Brasileira da Gestante</a></li>
            </ul>
        </section>

        <!-- DUVIDAS E ATENDIMENTO SUS -->
        <div class="secao-guia">
            <h2>Dúvidas Frequentes & Rede de Apoio</h2>
            <div class="grid-dicas">
                
                <div class="card-dica">
                    <h3>Dúvidas Frequentes</h3>
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <div style="background: #ffffff; padding: 10px 12px; border-radius: 8px; border: 1px solid #ffe3e8;">
                            <strong style="color: #c94a70; font-size: 0.88rem; display: block; margin-bottom: 3px;">Praticar exercícios é seguro?</strong>
                            <p style="font-size: 0.83rem; color: #555; margin: 0;">A atividade física deve ser conversada com a equipe do pré-natal, considerando sua saúde e a gestação.</p>
                        </div>
                        <div style="background: #ffffff; padding: 10px 12px; border-radius: 8px; border: 1px solid #ffe3e8;">
                            <strong style="color: #c94a70; font-size: 0.88rem; display: block; margin-bottom: 3px;">Como saber se os movimentos estão normais?</strong>
                            <p style="font-size: 0.83rem; color: #555; margin: 0;">Se notar mudança ou diminuição dos movimentos do bebê, siga as orientações da sua equipe e procure o serviço de referência para avaliação.</p>
                        </div>
                    </div>
                </div>

                <div class="card-dica">
                    <h3>Atendimento pelo SUS</h3>
                    <p>O pré-natal pelo SUS pode começar na UBS, que orienta exames, consultas e encaminhamentos conforme cada gestação.</p>
                    <ul style="margin-top: 8px;">
                        <li><strong>Acompanhamento na UBS:</strong> Consultas regulares de pré-natal e exames.</li>
                        <li><strong>Referência para o parto:</strong> Pergunte à equipe qual maternidade ou serviço atende sua região.</li>
                        <li><strong>Puerpério:</strong> Revisão pós-parto e cuidados com o recém-nascido.</li>
                    </ul>
                </div>

            </div>

            <div class="alerta-medico">
                <h3>Procure atendimento imediatamente</h3>
                <ul>
                    <li>Sangramento vaginal, perda de líquido ou dor forte ou persistente.</li>
                    <li>Dor de cabeça intensa, alteração na visão, falta de ar, dor no peito, desmaio ou convulsão.</li>
                    <li>Febre ou diminuição/ausência dos movimentos do bebê.</li>
                </ul>
            </div>
            <p><a href="https://www.gov.br/mulheres/pt-br/central-de-conteudos/noticias/2026/agosto-defeso-eleitoral/pre-natal-cuidados-desde-as-primeiras-semanas-tornam-a-gestacao-mais-segura" target="_blank" rel="noopener noreferrer">Consulte os sinais de alerta e orientações do Ministério da Saúde.</a> Em caso de urgência, procure a maternidade de referência ou um serviço de emergência.</p>
        </div>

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

        function salvarGestacao() {
            const data = document.getElementById('dataGestacao').value;
            const semana = document.getElementById('semanaAtual').value;
            const peso = document.getElementById('pesoAtual').value;
            if(data) {
                alert(`Demonstração: o registro não é armazenado nem acompanhado clinicamente.\nData: ${data}\nSemana: ${semana}ª\nPeso: ${peso} kg`);
            } else {
                alert('Por favor, informe a data do registro.');
            }
        }

        function exportarPDF() {
            const sintomas = Array.from(document.querySelectorAll('input[name="sintomaGestacao"]:checked')).map(el => el.value);
            const consultas = Array.from(document.querySelectorAll('#listaPreNatal li')).map(el => el.textContent.trim());
            const consultaAtual = [document.getElementById('dataPreNatal').value, document.getElementById('nomePreNatal').value.trim()].filter(Boolean).join(' — ');
            const diario = [document.getElementById('tituloDiarioLivre').value.trim(), document.getElementById('textoDiarioLivre').value.trim()].filter(Boolean).join(' — ');
            window.velaryImprimirResumo('Resumo pessoal para consulta — Gestação', [
                ['Data do registro', document.getElementById('dataGestacao').value],
                ['Semana informada', document.getElementById('semanaAtual').value],
                ['Peso informado', document.getElementById('pesoAtual').value ? document.getElementById('pesoAtual').value + ' kg' : ''],
                ['Sintomas marcados', sintomas.join(', ')],
                ['Observações', document.getElementById('obsGestacao').value.trim()],
                ['Pré-natal ou exame', [consultaAtual, ...consultas].filter(Boolean).join('; ')],
                ['Anotação pessoal', diario]
            ]);
        }

        function salvarObsGestacao() {
            const obs = document.getElementById('obsGestacao').value;
            const sintomas = Array.from(document.querySelectorAll('input[name="sintomaGestacao"]:checked')).map(el => el.value);
            
            if(sintomas.length > 0 || obs !== "") {
                alert('Demonstração: o mapeamento não é armazenado nesta versão.');
                document.getElementById('obsGestacao').value = '';
            } else {
                alert('Selecione pelo menos um sintoma ou digite uma observação.');
            }
        }

        function agendarPreNatal() {
            const data = document.getElementById('dataPreNatal').value;
            const procedimento = document.getElementById('nomePreNatal').value;
            if(data && procedimento) {
                const lista = document.getElementById('listaPreNatal');
                const li = document.createElement('li');
                li.textContent = `${data} - ${procedimento}`;
                lista.appendChild(li);
                document.getElementById('dataPreNatal').value = '';
                document.getElementById('nomePreNatal').value = '';
            } else {
                alert('Preencha a data e o tipo de agendamento.');
            }
        }

        function salvarDiarioLivre() {
            const titulo = document.getElementById('tituloDiarioLivre').value;
            const texto = document.getElementById('textoDiarioLivre').value;
            if(titulo && texto) {
                const lista = document.getElementById('listaDiarioLivre');
                const li = document.createElement('li');
                const tituloEl = document.createElement('strong');
                tituloEl.textContent = titulo;
                li.append(tituloEl, document.createElement('br'), document.createTextNode(texto));
                lista.appendChild(li);
                document.getElementById('tituloDiarioLivre').value = '';
                document.getElementById('textoDiarioLivre').value = '';
                alert('Demonstração: o relato não é armazenado nesta versão.');
            } else {
                alert('Preencha o título e o texto do diário.');
            }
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
