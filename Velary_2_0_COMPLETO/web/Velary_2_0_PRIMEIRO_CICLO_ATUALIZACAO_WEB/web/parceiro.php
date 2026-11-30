<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/app.php';
$pdo=velaryPdo();$user=requireLogin($pdo);
$ready=(int)$pdo->query("SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='velary_parceria'")->fetchColumn()===1;
$erro='';$flash=takeFlash();
if($ready){$sync=$pdo->prepare("UPDATE velary_parceria SET id_usuario_parceiro=? WHERE LOWER(email_parceiro)=LOWER(?) AND id_usuario_principal<>? AND id_usuario_parceiro IS NULL AND status='pendente'");$sync->execute([(int)$user['Chave'],(string)$user['email'],(int)$user['Chave']]);}
if($_SERVER['REQUEST_METHOD']==='POST'){
 verifyCsrf();
 if(!$ready){$erro='Execute database/03_velary20_gestacao_parceria_consultas.sql no schema velary.';}
 else try{
  $acao=(string)($_POST['acao']??'');
  if($acao==='convidar'){
   $email=strtolower(trim((string)($_POST['email_parceiro']??'')));
   if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>150)throw new RuntimeException('Informe um e-mail válido para o convite.');
   if(strtolower($email)===strtolower((string)$user['email']))throw new RuntimeException('Você não pode convidar sua própria conta.');
   $find=$pdo->prepare('SELECT Chave FROM usuario WHERE LOWER(email)=LOWER(?) LIMIT 1');$find->execute([$email]);$partnerId=$find->fetchColumn();
   $sql="INSERT INTO velary_parceria (id_usuario_principal,email_parceiro,id_usuario_parceiro,status) VALUES (?,?,?,'pendente') ON DUPLICATE KEY UPDATE id_usuario_parceiro=VALUES(id_usuario_parceiro),status='pendente',atualizado_em=CURRENT_TIMESTAMP";
   $ins=$pdo->prepare($sql);$ins->execute([(int)$user['Chave'],$email,$partnerId?(int)$partnerId:null]);
   flash($partnerId?'Convite criado. A outra pessoa precisa entrar no Velary e aceitar.':'Convite registrado. Quando a pessoa criar uma conta com esse e-mail e entrar no Velary, poderá aceitar.');redirectTo('parceiro.php');
  }
  if($acao==='aceitar'){
   $id=filter_var($_POST['id_parceria']??null,FILTER_VALIDATE_INT);if(!$id)throw new RuntimeException('Convite inválido.');
   $accept=$pdo->prepare("UPDATE velary_parceria SET id_usuario_parceiro=?,status='aceita' WHERE id_parceria=? AND LOWER(email_parceiro)=LOWER(?) AND status='pendente' AND id_usuario_principal<>?");
   $accept->execute([(int)$user['Chave'],$id,(string)$user['email'],(int)$user['Chave']]);
   if($accept->rowCount()!==1)throw new RuntimeException('Não foi possível aceitar. Confira se o convite foi enviado para o e-mail desta conta.');
   flash('Parceria aceita. Agora você poderá visualizar somente as consultas que a pessoa decidir compartilhar.');redirectTo('parceiro.php');
  }
  if($acao==='revogar'){
   $id=filter_var($_POST['id_parceria']??null,FILTER_VALIDATE_INT);if(!$id)throw new RuntimeException('Parceria inválida.');
   $rev=$pdo->prepare("UPDATE velary_parceria SET status='revogada' WHERE id_parceria=? AND id_usuario_principal=?");$rev->execute([$id,(int)$user['Chave']]);
   flash('Compartilhamento revogado.');redirectTo('parceiro.php');
  }
  throw new RuntimeException('Ação não reconhecida.');
 }catch(RuntimeException $e){$erro=$e->getMessage();}catch(Throwable $e){error_log('[Velary parceria] '.$e->getMessage());$erro='Não foi possível concluir a ação. Confira a migração 03.';}
}
$outgoing=$incoming=$shared=[];
if($ready){
 $q=$pdo->prepare('SELECT p.*,u.Nome AS nome_parceiro FROM velary_parceria p LEFT JOIN usuario u ON u.Chave=p.id_usuario_parceiro WHERE p.id_usuario_principal=? ORDER BY p.criado_em DESC');$q->execute([(int)$user['Chave']]);$outgoing=$q->fetchAll();
 $q=$pdo->prepare("SELECT p.*,u.Nome AS nome_principal FROM velary_parceria p JOIN usuario u ON u.Chave=p.id_usuario_principal WHERE LOWER(p.email_parceiro)=LOWER(?) AND p.status='pendente' AND p.id_usuario_principal<>? ORDER BY p.criado_em DESC");$q->execute([(string)$user['email'],(int)$user['Chave']]);$incoming=$q->fetchAll();
 $q=$pdo->prepare("SELECT c.*,u.Nome AS nome_principal FROM velary_consulta_agendada c JOIN velary_parceria p ON p.id_usuario_principal=c.id_usuario JOIN usuario u ON u.Chave=c.id_usuario WHERE p.id_usuario_parceiro=? AND p.status='aceita' AND c.compartilhar_parceiro=1 ORDER BY c.data_hora ASC");$q->execute([(int)$user['Chave']]);$shared=$q->fetchAll();
}
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#fff8fb"><title>Parceria e apoio | Velary</title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Nunito+Sans:wght@400;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="css/velary-2.css"></head>
<body class="v2-page"><header class="v2-header"><div class="v2-nav"><a class="v2-brand" href="index.php">Velary</a><nav class="v2-links"><a href="gravidez-acompanhamento.php">Gestação</a><a href="consultas.php">Minhas consultas</a><a href="acompanhamento.php">Acompanhamento</a><a href="perfil.php">Meu perfil</a></nav></div></header><main class="v2-main"><section class="v2-hero"><span class="v2-eyebrow">Cuidado compartilhado, privacidade preservada</span><h1 class="v2-title">Convide alguém para caminhar ao seu lado.</h1><p class="v2-lead">A parceria permite compartilhar consultas específicas. Seu parceiro ou parceira terá uma conta própria e só verá os agendamentos que você marcar para compartilhar. Diário, sintomas, ciclo e demais dados continuam privados.</p></section>
<?php if($flash):?><div class="v2-success" role="status"><?=h($flash['message'])?></div><?php endif;?><?php if($erro!==''):?><div class="v2-error" role="alert"><?=h($erro)?></div><?php endif;?><?php if(!$ready):?><div class="v2-note">Execute <code>database/03_velary20_gestacao_parceria_consultas.sql</code> no banco velary para criar o módulo de parceria.</div><?php endif;?>
<section class="v2-grid two"><article class="v2-card"><span class="v2-tag">Enviar convite</span><h2>Adicionar parceiro(a)</h2><form class="v2-form" method="post" action="parceiro.php"><?=csrfField()?><input type="hidden" name="acao" value="convidar"><label for="email_parceiro">E-mail usado ou que será usado na conta Velary</label><input id="email_parceiro" name="email_parceiro" type="email" maxlength="150" required placeholder="parceiro@exemplo.com"><p class="v2-muted">Não enviamos e-mail automaticamente. Avise a pessoa para entrar ou criar uma conta com esse mesmo e-mail e aceitar o convite nesta página.</p><button class="v2-btn" type="submit" <?=!$ready?'disabled':''?>>Criar convite</button></form></article><article class="v2-card"><span class="v2-tag">Privacidade</span><h2>Você continua no controle.</h2><ul class="v2-list"><li>O parceiro tem login e senha próprios.</li><li>Não compartilhamos suas anotações emocionais ou sintomas.</li><li>Você escolhe os agendamentos que serão compartilhados.</li><li>É possível revogar a parceria a qualquer momento.</li></ul></article></section>
<?php if($incoming):?><section class="v2-card" style="margin-top:20px"><h2>Convites recebidos</h2><?php foreach($incoming as $invite):?><div style="display:flex;gap:12px;align-items:center;justify-content:space-between;flex-wrap:wrap;padding:12px 0;border-bottom:1px solid var(--v-line)"><div><strong><?=h($invite['nome_principal'])?></strong><div class="v2-muted">Convida você para acompanhar consultas compartilhadas.</div></div><form method="post"><?=csrfField()?><input type="hidden" name="acao" value="aceitar"><input type="hidden" name="id_parceria" value="<?=h($invite['id_parceria'])?>"><button class="v2-btn" type="submit">Aceitar convite</button></form></div><?php endforeach;?></section><?php endif;?>
<section class="v2-card" style="margin-top:20px"><h2>Meus convites</h2><?php if(!$outgoing):?><p class="v2-muted">Você ainda não enviou convites.</p><?php else:?><div style="overflow-x:auto"><table class="v2-table"><thead><tr><th>Pessoa</th><th>E-mail</th><th>Status</th><th>Ação</th></tr></thead><tbody><?php foreach($outgoing as $p):?><tr><td><?=h($p['nome_parceiro']?:'Aguardando cadastro/aceite')?></td><td><?=h($p['email_parceiro'])?></td><td><span class="v2-chip"><?=h($p['status'])?></span></td><td><?php if($p['status']!=='revogada'):?><form method="post" onsubmit="return confirm('Revogar este compartilhamento?')"><?=csrfField()?><input type="hidden" name="acao" value="revogar"><input type="hidden" name="id_parceria" value="<?=h($p['id_parceria'])?>"><button class="v2-btn ghost" style="min-height:36px;padding:6px 12px" type="submit">Revogar</button></form><?php else:?>—<?php endif;?></td></tr><?php endforeach;?></tbody></table></div><?php endif;?></section>
<section class="v2-card" style="margin-top:20px"><h2>Consultas compartilhadas com você</h2><?php if(!$shared):?><p class="v2-muted">Quando alguém aceitar sua parceria e compartilhar uma consulta, ela aparecerá aqui.</p><?php else:?><div style="overflow-x:auto"><table class="v2-table"><thead><tr><th>Data</th><th>Consulta</th><th>Profissional</th><th>Local</th></tr></thead><tbody><?php foreach($shared as $c):?><tr><td><?=h((new DateTimeImmutable($c['data_hora']))->format('d/m/Y H:i'))?></td><td><?=h($c['titulo'])?><br><span class="v2-muted"><?=h($c['especialidade'])?></span></td><td><?=h($c['profissional'])?></td><td><?=h($c['local_atendimento'])?></td></tr><?php endforeach;?></tbody></table></div><?php endif;?></section>
<footer class="v2-footer">A integração de parceria é um compartilhamento consentido de consultas. Não há acesso automático ao restante da conta ou a informações clínicas de outras áreas.</footer></main></body></html>
