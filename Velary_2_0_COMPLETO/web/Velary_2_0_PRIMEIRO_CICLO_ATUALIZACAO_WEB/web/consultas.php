<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/app.php';
$pdo = velaryPdo();
$user = requireLogin($pdo);
$ready = (int) $pdo->query("SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='velary_consulta_agendada'")->fetchColumn() === 1;
$erro=''; $flash=takeFlash();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verifyCsrf();
    if (!$ready) { $erro='Execute database/03_velary20_gestacao_parceria_consultas.sql no schema velary antes de usar a agenda.'; }
    else {
        try {
            $acao=(string)($_POST['acao']??'');
            if($acao==='excluir'){
                $id=filter_var($_POST['id_agendamento']??null,FILTER_VALIDATE_INT);
                if(!$id) throw new RuntimeException('Consulta inválida.');
                $del=$pdo->prepare('DELETE FROM velary_consulta_agendada WHERE id_agendamento=? AND id_usuario=?');
                $del->execute([$id,(int)$user['Chave']]);
                flash('Agendamento removido.'); redirectTo('consultas.php');
            }
            if($acao!=='salvar') throw new RuntimeException('Ação inválida.');
            $titulo=trim((string)($_POST['titulo']??''));
            $dataRaw=trim((string)($_POST['data_hora']??''));
            $data=DateTime::createFromFormat('!Y-m-d\TH:i',$dataRaw,new DateTimeZone('America/Sao_Paulo'));
            $prof=trim((string)($_POST['profissional']??''));
            $esp=trim((string)($_POST['especialidade']??''));
            $local=trim((string)($_POST['local_atendimento']??''));
            $obs=trim((string)($_POST['observacoes']??''));
            $share=isset($_POST['compartilhar_parceiro'])?1:0;
            if($titulo===''||textLength($titulo)>120) throw new RuntimeException('Informe um título de até 120 caracteres.');
            if(!$data||$data->format('Y-m-d\TH:i')!==$dataRaw) throw new RuntimeException('Informe uma data e um horário válidos.');
            if(textLength($prof)>150||textLength($esp)>100||textLength($local)>255||textLength($obs)>3000) throw new RuntimeException('Revise o tamanho dos campos.');
            $stmt=$pdo->prepare('INSERT INTO velary_consulta_agendada (id_usuario,titulo,data_hora,profissional,especialidade,local_atendimento,observacoes,compartilhar_parceiro) VALUES (?,?,?,?,?,?,?,?)');
            $stmt->execute([(int)$user['Chave'],$titulo,$data->format('Y-m-d H:i:s'),$prof?:null,$esp?:null,$local?:null,$obs?:null,$share]);
            flash($share?'Consulta salva e marcada para compartilhamento com parceiro(a) vinculado(a).':'Consulta salva na sua agenda.');
            redirectTo('consultas.php');
        } catch(RuntimeException $e){$erro=$e->getMessage();}
        catch(Throwable $e){error_log('[Velary consultas] '.$e->getMessage());$erro='Não foi possível salvar. Confira a migração 03 e tente novamente.';}
    }
}
$items=[];
if($ready){$q=$pdo->prepare('SELECT * FROM velary_consulta_agendada WHERE id_usuario=? ORDER BY data_hora ASC');$q->execute([(int)$user['Chave']]);$items=$q->fetchAll();}
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#fff8fb"><title>Minha agenda | Velary</title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Nunito+Sans:wght@400;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="css/velary-2.css"></head>
<body class="v2-page"><header class="v2-header"><div class="v2-nav"><a class="v2-brand" href="index.php">Velary</a><nav class="v2-links"><a href="acompanhamento.php">Acompanhamento</a><a href="gravidez-acompanhamento.php">Gestação</a><a href="parceiro.php">Parceria</a><a href="perfil.php">Meu perfil</a></nav></div></header><main class="v2-main"><span class="v2-eyebrow">Organize seu cuidado</span><h1 class="v2-title">Minhas consultas</h1><p class="v2-lead">Anote consultas, exames e retornos. Você escolhe quais agendamentos deseja compartilhar com uma parceria aceita.</p>
<?php if($flash):?><div class="v2-success" role="status"><?=h($flash['message'])?></div><?php endif;?><?php if($erro!==''):?><div class="v2-error" role="alert"><?=h($erro)?></div><?php endif;?><?php if(!$ready):?><div class="v2-note">Para habilitar agenda e parceria, execute uma vez <code>database/03_velary20_gestacao_parceria_consultas.sql</code> no banco velary.</div><?php endif;?>
<section class="v2-grid two"><article class="v2-card"><span class="v2-tag">Novo agendamento</span><h2>Adicionar consulta ou exame</h2><form method="post" class="v2-form" action="consultas.php"><?=csrfField()?><input type="hidden" name="acao" value="salvar"><label for="titulo">O que você vai fazer?</label><input id="titulo" name="titulo" maxlength="120" placeholder="Ex.: Consulta de pré-natal" required><div class="v2-field-grid"><div class="v2-field"><label for="data_hora">Data e horário</label><input id="data_hora" name="data_hora" type="datetime-local" required></div><div class="v2-field"><label for="especialidade">Especialidade</label><input id="especialidade" name="especialidade" maxlength="100" placeholder="Ex.: Obstetrícia"></div></div><label for="profissional">Profissional (opcional)</label><input id="profissional" name="profissional" maxlength="150"><label for="local_atendimento">Local (opcional)</label><input id="local_atendimento" name="local_atendimento" maxlength="255" placeholder="Clínica, UBS ou hospital"><label for="observacoes">Observações (opcional)</label><textarea id="observacoes" name="observacoes" maxlength="3000" placeholder="Documentos para levar, dúvidas, preparo indicado pela equipe..."></textarea><label style="display:flex;gap:10px;align-items:flex-start;font-weight:700"><input type="checkbox" name="compartilhar_parceiro" value="1" style="width:20px;min-height:20px"> Compartilhar este agendamento com meu parceiro(a) quando o convite for aceito.</label><button class="v2-btn" type="submit" <?=!$ready?'disabled':''?>>Salvar na agenda</button></form></article>
<article class="v2-card"><span class="v2-tag">Integração com parceiro(a)</span><h2>Ninguém precisa acompanhar tudo sozinho.</h2><p>Vincule uma pessoa de confiança e marque individualmente quais consultas ela poderá visualizar. A parceria não dá acesso ao seu diário, sintomas ou demais dados de saúde.</p><div class="v2-actions"><a class="v2-btn" href="parceiro.php">Configurar parceria</a><a class="v2-btn ghost" href="gravidez-acompanhamento.php">Acompanhamento da gestação</a></div><p class="v2-muted">O convite exige que a outra pessoa tenha ou crie uma conta Velary com o e-mail informado e aceite o compartilhamento.</p></article></section>
<section class="v2-card" style="margin-top:20px"><h2>Agenda registrada</h2><?php if(!$items):?><p class="v2-muted">Ainda não há consultas salvas nesta conta.</p><?php else:?><div style="overflow-x:auto"><table class="v2-table"><thead><tr><th>Data</th><th>Consulta</th><th>Local / profissional</th><th>Compartilhamento</th><th>Ação</th></tr></thead><tbody><?php foreach($items as $item):?><tr><td><strong><?=h((new DateTimeImmutable($item['data_hora']))->format('d/m/Y H:i'))?></strong></td><td><?=h($item['titulo'])?><br><span class="v2-muted"><?=h($item['especialidade'])?></span></td><td><?=h($item['local_atendimento'])?><br><span class="v2-muted"><?=h($item['profissional'])?></span></td><td><?=((int)$item['compartilhar_parceiro']===1)?'<span class="v2-chip">Compartilhável</span>':'Privado'?></td><td><form method="post" action="consultas.php" onsubmit="return confirm('Remover este agendamento?')"><?=csrfField()?><input type="hidden" name="acao" value="excluir"><input type="hidden" name="id_agendamento" value="<?=h($item['id_agendamento'])?>"><button class="v2-btn ghost" type="submit" style="min-height:36px;padding:6px 12px">Remover</button></form></td></tr><?php endforeach;?></tbody></table></div><?php endif;?></section>
<footer class="v2-footer">Os lembretes exibidos são registros organizacionais, não notificações automáticas. Confirme horário e preparo diretamente com o serviço de saúde.</footer></main></body></html>
