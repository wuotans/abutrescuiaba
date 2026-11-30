<?php
require __DIR__.'/bootstrap.php';
$page=(string)($_GET['page']??'dashboard');
$public=['login','logout','photo'];
if($page==='logout'){$_SESSION=[];session_destroy();go('?page=login');}
if($page==='activate'){
 $error='';
 if($_SERVER['REQUEST_METHOD']==='POST'){
  assertCsrf();
  $code=trim((string)($_POST['code']??''));$pass=(string)($_POST['password']??'');
  $member=one('SELECT id FROM users WHERE activation_hash=? AND active=1',[hash('sha256',$code)]);
  if($member && strlen($pass)>=12 && $pass===($_POST['confirm']??'')){
   $changed=execSql('UPDATE users SET password_hash=?,activation_hash=NULL WHERE id=? AND activation_hash=?',[password_hash($pass,PASSWORD_DEFAULT),$member['id'],hash('sha256',$code)]);
   if($changed)go('?page=login');
  }
  $error='Código inválido ou senhas diferentes (mínimo 12 caracteres).';
 }
 ?><!doctype html><html lang="pt-BR"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="assets/style.css"><main class="auth"><form class="panel" method="post"><h1>Primeiro acesso</h1><p>Use o código individual entregue pelo administrador.</p><p class="error"><?=h($error)?></p><input type="hidden" name="_csrf" value="<?=h(csrf())?>"><label>Código de ativação<input name="code" required></label><label>Crie sua senha<input type="password" name="password" minlength="12" required></label><label>Confirme a senha<input type="password" name="confirm" required></label><button>Ativar conta</button><a href="?page=login">Voltar</a></form></main></html><?php exit;
}
if($page==='login'){
 if(currentUser())go('');
 $error='';
 if($_SERVER['REQUEST_METHOD']==='POST'){
  assertCsrf();$u=one('SELECT * FROM users WHERE (email=? OR nickname=?) AND active=1',[trim((string)($_POST['email']??'')),trim((string)($_POST['email']??''))]);
  if($u&&password_verify((string)($_POST['password']??''),$u['password_hash'])){
   session_regenerate_id(true);$_SESSION['uid']=(int)$u['id'];go('');
  }else{$error='Credenciais inválidas.';usleep(250000);}
 }
 ?><!doctype html><html lang="pt-BR"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Abutres | Entrar</title><link rel="stylesheet" href="assets/style.css"><link rel="manifest" href="assets/manifest.webmanifest"><meta name="theme-color" content="#101010"><meta name="apple-mobile-web-app-capable" content="yes"><link rel="apple-touch-icon" href="assets/icon.svg"><script defer src="assets/app.js"></script><main class="auth"><form class="panel" method="post"><img src="data:image/webp;base64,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" alt="Abutres Cuiabá" style="display:block;width:180px;max-width:100%;height:auto;margin:0 auto 16px;border-radius:8px"><h1 class="gold" style="text-align:center;color:#fff">ABUTRES CUIABÁ</h1><p class="muted">Gestão da sede • Acesso restrito</p><?php if($error):?><p class="error"><?=h($error)?></p><?php endif?><input type="hidden" name="_csrf" value="<?=h(csrf())?>"><label>Apelido ou e-mail<input name="email" autocomplete="username" required></label><label>Senha<input name="password" type="password" autocomplete="current-password" required></label><button>Entrar no sistema</button><a class="first-access" href="?page=activate">Primeiro acesso? Crie sua senha</a></form></main></html><?php exit;
}
$u=requireUser();
if($page==='pix_qr'){
 $kind=(string)($_GET['kind']??'');
 $qr=one('SELECT qr_mime,qr_image FROM pix_qr_codes WHERE kind=?',[$kind]);
 if(!$qr){http_response_code(404);exit;}
 header('Content-Type: '.$qr['qr_mime']);header('Cache-Control: private, no-store');header('X-Content-Type-Options: nosniff');echo $qr['qr_image'];exit;
}
if($page==='receipt'){
 $receipt=one('SELECT mime,receipt FROM pix_receipts WHERE id=? AND (user_id=? OR ?=1)',[(int)($_GET['id']??0),$u['id'],hasRole($u,['admin'])?1:0]);
 if(!$receipt){http_response_code(404);exit;}
 header('Content-Type: '.$receipt['mime']);header('Content-Disposition: attachment; filename="comprovante.'.(['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','application/pdf'=>'pdf'][$receipt['mime']]??'bin').'"');header('Cache-Control: no-store');header('X-Content-Type-Options: nosniff');echo $receipt['receipt'];exit;
}
function pixTarget(string $kind,int $id):?array{
 if($kind==='mensalidade')return one('SELECT user_id,IF(paid_at IS NULL,amount,0) balance FROM dues WHERE id=? FOR UPDATE',[$id]);
 if($kind==='bar')return one('SELECT buyer_id user_id,total-paid_amount balance FROM bar_sales WHERE id=? FOR UPDATE',[$id]);
 return null;
}

if($page==='photo'){
 $name=(string)($_GET['file']??'');
 if(!preg_match('/^[a-f0-9]{36}\.(jpg|png|webp)$/',$name)){http_response_code(404);exit;}
 $allowed=one('SELECT id FROM tasks WHERE completion_photo=? LIMIT 1',[$name]);
 $allowed??=one('SELECT id FROM reports WHERE photo=? AND (user_id=? OR ?=1) LIMIT 1',[$name,$u['id'],canModerate($u)?1:0]);
 if(!$allowed){http_response_code(403);exit;}
 $file=cfg('upload_dir').'/'.$name;
 if(!is_file($file)){http_response_code(404);exit;}
 header('Content-Type: '.(['jpg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp'][pathinfo($name,PATHINFO_EXTENSION)]));
 header('X-Content-Type-Options: nosniff');header('Cache-Control: private, max-age=120');
 readfile($file);exit;
}
$pages=['payments','dashboard','tasks','reports','dues','finance','bar','mural','events','users'];
if(!in_array($page,$pages,true))$page='dashboard';
if(in_array($page,['dues','finance','bar'],true))forbidUnless(canFinance($u));
if($page==='users')forbidUnless(hasRole($u,['admin']));
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 assertCsrf();
 $action=(string)($_POST['action']??'');
 try {
  switch($action){
   case 'pix_config':
    forbidUnless(hasRole($u,['admin']));
    $kind=(string)($_POST['kind']??'');$key=trim((string)($_POST['pix_key']??''));$beneficiary=trim((string)($_POST['beneficiary']??''));
    if(!in_array($kind,['mensalidade','bar'],true)||!$key||!$beneficiary||strlen($key)>190||strlen($beneficiary)>190)throw new RuntimeException('Informe chave e beneficiário válidos.');
    $f=$_FILES['qr_image']??null;$mime=null;$bytes=null;
    if($f&&$f['error']!==UPLOAD_ERR_NO_FILE){
     if($f['error']!==UPLOAD_ERR_OK||$f['size']>2*1024*1024||!is_uploaded_file($f['tmp_name']))throw new RuntimeException('QR Code deve ter até 2 MB.');
     $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
     if(!in_array($mime,['image/png','image/jpeg','image/webp'],true)||!getimagesize($f['tmp_name']))throw new RuntimeException('Envie uma imagem PNG, JPG ou WebP.');
     $bytes=file_get_contents($f['tmp_name']);
    }
    db()->beginTransaction();
    $old=one('SELECT pix_key,beneficiary FROM pix_settings WHERE kind=? FOR UPDATE',[$kind]);
    execSql('INSERT INTO pix_settings(kind,pix_key,beneficiary) VALUES(?,?,?) ON DUPLICATE KEY UPDATE pix_key=VALUES(pix_key),beneficiary=VALUES(beneficiary)',[$kind,$key,$beneficiary]);
    if($bytes!==null)execSql('INSERT INTO pix_qr_codes(kind,qr_mime,qr_image) VALUES(?,?,?) ON DUPLICATE KEY UPDATE qr_mime=VALUES(qr_mime),qr_image=VALUES(qr_image)',[$kind,$mime,$bytes]);
    elseif(isset($_POST['remove_qr'])||($old&&($old['pix_key']!==$key||$old['beneficiary']!==$beneficiary)))execSql('DELETE FROM pix_qr_codes WHERE kind=?',[$kind]);
    db()->commit();flash('Configuração PIX atualizada.');break;
   case 'pix_submit':
    $kind=(string)($_POST['kind']??'');$id=(int)($_POST['id']??0);
    $f=$_FILES['receipt']??null;
    if(!$f||$f['error']!==UPLOAD_ERR_OK||$f['size']>5*1024*1024||!is_uploaded_file($f['tmp_name']))throw new RuntimeException('Envie um comprovante de até 5 MB.');
    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    if(!in_array($mime,['image/jpeg','image/png','image/webp','application/pdf'],true))throw new RuntimeException('Use JPG, PNG, WebP ou PDF.');
    db()->beginTransaction();$target=pixTarget($kind,$id);
    if(!$target||(int)$target['user_id']!==(int)$u['id']||$target['balance']<=0||!one('SELECT kind FROM pix_settings WHERE kind=?',[$kind]))throw new RuntimeException('Pagamento indisponível.');
    if(one("SELECT id FROM pix_receipts WHERE kind=? AND target_id=? AND status='pendente'",[$kind,$id]))throw new RuntimeException('Já existe comprovante em análise.');
    execSql('INSERT INTO pix_receipts(user_id,kind,target_id,amount,mime,receipt) VALUES(?,?,?,?,?,?)',[$u['id'],$kind,$id,$target['balance'],$mime,file_get_contents($f['tmp_name'])]);db()->commit();flash('Comprovante enviado para análise.');break;
   case 'pix_review':
    forbidUnless(hasRole($u,['admin']));$id=(int)($_POST['id']??0);$decision=(string)($_POST['decision']??'');$reason=trim((string)($_POST['reason']??''));
    db()->beginTransaction();$receipt=one("SELECT id,user_id,kind,target_id,amount FROM pix_receipts WHERE id=? AND status='pendente' FOR UPDATE",[$id]);
    if(!$receipt||!in_array($decision,['aprovado','recusado'],true))throw new RuntimeException('Comprovante indisponível.');
    if($decision==='aprovado'){
      $target=pixTarget($receipt['kind'],(int)$receipt['target_id']);
      if(!$target||(int)$target['user_id']!==(int)$receipt['user_id']||round((float)$target['balance'],2)!==round((float)$receipt['amount'],2))throw new RuntimeException('Saldo alterado. Confira e recuse este comprovante antes de novo envio.');
      if($receipt['kind']==='mensalidade')execSql('UPDATE dues SET paid_at=NOW() WHERE id=?',[$receipt['target_id']]);
      else execSql('UPDATE bar_sales SET paid_amount=total WHERE id=?',[$receipt['target_id']]);
      execSql("INSERT INTO cash_entries(kind,category,details,amount,occurred_at,created_by) VALUES('entrada',?,?,?,NOW(),?)",[$receipt['kind']==='bar'?'bar_venda':'mensalidade','PIX comprovante #'.$id,$receipt['amount'],$u['id']]);
    }elseif(!$reason||strlen($reason)>255)throw new RuntimeException('Informe o motivo da recusa (até 255 caracteres).');
    execSql('UPDATE pix_receipts SET status=?,reason=?,reviewed_by=?,reviewed_at=NOW() WHERE id=?',[$decision,$reason?:null,$u['id'],$id]);audit('review','pix_receipt',$id);db()->commit();flash('Comprovante analisado.');break;
   case 'task_create':
    forbidUnless(canManage($u));
    $title=trim((string)($_POST['title']??''));$assigned=validId($_POST['assigned_to']??0);
    $date=(string)($_POST['due_at']??'');
    if(!$title||!one('SELECT id FROM users WHERE id=? AND active=1',[$assigned])||!strtotime($date))throw new RuntimeException('Título, integrante e prazo são obrigatórios.');
    execSql('INSERT INTO tasks(title,description,area_id,assigned_to,created_by,due_at,type) VALUES(?,?,?,?,?,?,?)',[$title,trim((string)($_POST['description']??'')),($_POST['area_id']??'')?validId($_POST['area_id']):null,$assigned,$u['id'],date('Y-m-d H:i:s',strtotime($date)),in_array($_POST['type']??'',['limpeza','atividade'],true)?$_POST['type']:'atividade']);
    audit('create','task',(int)db()->lastInsertId());flash('Atividade escalada.');break;
   case 'task_complete':
    $task=one('SELECT * FROM tasks WHERE id=?',[validId($_POST['id']??0)]);
    if(!$task||((int)$task['assigned_to']!==(int)$u['id'])||$task['status']!=='pendente')throw new RuntimeException('Tarefa não disponível para conclusão.');
    $photo=uploadPhoto('photo');if(!$photo)throw new RuntimeException('A foto após a limpeza/atividade é obrigatória.');
    execSql("UPDATE tasks SET status='concluida',completion_photo=?,completion_notes=?,completed_at=NOW() WHERE id=?",[$photo,trim((string)($_POST['notes']??'')),$task['id']]);audit('complete','task',(int)$task['id']);flash('Conclusão enviada para validação.');break;
   case 'task_validate':
    forbidUnless(canManage($u));$id=validId($_POST['id']??0);
    execSql("UPDATE tasks SET status='validada' WHERE id=? AND status='concluida'",[$id]);audit('validate','task',$id);flash('Atividade validada.');break;
   case 'report_create':
    $title=trim((string)($_POST['title']??''));$details=trim((string)($_POST['details']??''));
    if(!$title||!$details)throw new RuntimeException('Informe título e descrição da ocorrência.');
    $photo=uploadPhoto('photo');
    execSql('INSERT INTO reports(user_id,area_id,title,details,photo) VALUES(?,?,?,?,?)',[$u['id'],($_POST['area_id']??'')?validId($_POST['area_id']):null,$title,$details,$photo]);audit('create','report',(int)db()->lastInsertId());flash('Ocorrência registrada.');break;
   case 'report_status':
    forbidUnless(canModerate($u));$status=(string)($_POST['status']??'');
    if(!in_array($status,['aberto','em_andamento','resolvido'],true))throw new RuntimeException('Estado inválido.');
    $id=validId($_POST['id']??0);execSql('UPDATE reports SET status=? WHERE id=?',[$status,$id]);audit('update','report',$id);flash('Ocorrência atualizada.');break;
   case 'due_create':
    forbidUnless(canFinance($u));$id=validId($_POST['user_id']??0);$month=(string)($_POST['month']??'');$amount=(float)($_POST['amount']??0);
    if(!preg_match('/^\d{4}-\d{2}$/',$month)||$amount<=0||!one('SELECT id FROM users WHERE id=?',[$id]))throw new RuntimeException('Dados de mensalidade inválidos.');
    $dueDate=(string)($_POST['due_date']??'');if(!preg_match('/^\d{4}-\d{2}-\d{2}$/',$dueDate))throw new RuntimeException('Vencimento inválido.');
    execSql('INSERT INTO dues(user_id,month,amount,due_date) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE amount=VALUES(amount),due_date=VALUES(due_date)',[$id,$month.'-01',$amount,$dueDate]);audit('upsert','due',$id);flash('Mensalidade lançada.');break;
   case 'due_pay':
    forbidUnless(canFinance($u));$id=validId($_POST['id']??0);
    db()->beginTransaction();
    $due=one('SELECT * FROM dues WHERE id=? FOR UPDATE',[$id]);
    if(!$due||$due['paid_at'])throw new RuntimeException('Mensalidade inexistente ou quitada.');
    execSql('UPDATE dues SET paid_at=NOW() WHERE id=?',[$id]);
    execSql("INSERT INTO cash_entries(kind,category,details,amount,occurred_at,created_by) VALUES('entrada','mensalidade',?,?,NOW(),?)",['Mensalidade #'.$id,$due['amount'],$u['id']]);
    db()->commit();audit('pay','due',$id);flash('Mensalidade recebida e registrada no caixa.');break;
   case 'cash_create':
    forbidUnless(canFinance($u));$kind=(string)($_POST['kind']??'');$amount=(float)($_POST['amount']??0);
    if(!in_array($kind,['entrada','saida'],true)||$amount<=0||!trim((string)($_POST['details']??'')))throw new RuntimeException('Preencha a movimentação.');
    execSql('INSERT INTO cash_entries(kind,category,details,amount,occurred_at,created_by) VALUES(?,?,?,?,NOW(),?)',[$kind,trim((string)($_POST['category']??'geral')),trim((string)$_POST['details']),$amount,$u['id']]);audit('create','cash',(int)db()->lastInsertId());flash('Movimentação registrada.');break;
   case 'bar_product':
    forbidUnless(canFinance($u));$name=trim((string)($_POST['name']??''));$price=(float)($_POST['price']??0);
    if(!$name||$price<0)throw new RuntimeException('Produto inválido.');
    execSql('INSERT INTO bar_products(name,price) VALUES(?,?)',[$name,$price]);audit('create','bar_product',(int)db()->lastInsertId());flash('Produto cadastrado.');break;
   case 'bar_purchase':
    forbidUnless(canFinance($u));$id=validId($_POST['product_id']??0);$qty=validId($_POST['quantity']??0);$cost=(float)($_POST['total_cost']??-1);
    if(!$id||!$qty||$cost<0)throw new RuntimeException('Compra inválida.');
    db()->beginTransaction();
    $product=one('SELECT id FROM bar_products WHERE id=? FOR UPDATE',[$id]);if(!$product)throw new RuntimeException('Produto inexistente.');
    execSql('UPDATE bar_products SET stock=stock+? WHERE id=?',[$qty,$id]);
    execSql('INSERT INTO bar_purchases(product_id,quantity,total_cost,created_by) VALUES(?,?,?,?)',[$id,$qty,$cost,$u['id']]);
    execSql("INSERT INTO cash_entries(kind,category,details,amount,occurred_at,created_by) VALUES('saida','bar_estoque',?,?,NOW(),?)",['Reposição do produto #'.$id,$cost,$u['id']]);
    db()->commit();audit('purchase','bar_product',$id);flash('Reposição e despesa lançadas.');break;
   case 'bar_sale':
    forbidUnless(canFinance($u));$buyer=validId($_POST['buyer_id']??0);$productId=validId($_POST['product_id']??0);$qty=validId($_POST['quantity']??0);$paid=(float)($_POST['paid_amount']??0);
    if(!$buyer||!$productId||!$qty||$paid<0)throw new RuntimeException('Venda inválida.');
    db()->beginTransaction();
    $product=one('SELECT * FROM bar_products WHERE id=? AND active=1 FOR UPDATE',[$productId]);
    if(!$product||(int)$product['stock']<$qty||!one('SELECT id FROM users WHERE id=? AND active=1',[$buyer]))throw new RuntimeException('Estoque insuficiente ou membro inválido.');
    $total=round((float)$product['price']*$qty,2);
    if($paid>$total)throw new RuntimeException('Valor pago superior ao total.');
    execSql('UPDATE bar_products SET stock=stock-? WHERE id=?',[$qty,$productId]);
    execSql('INSERT INTO bar_sales(buyer_id,created_by,total,paid_amount) VALUES(?,?,?,?)',[$buyer,$u['id'],$total,$paid]);$sale=(int)db()->lastInsertId();
    execSql('INSERT INTO bar_sale_items(sale_id,product_id,quantity,unit_price) VALUES(?,?,?,?)',[$sale,$productId,$qty,$product['price']]);
    if($paid>0)execSql("INSERT INTO cash_entries(kind,category,details,amount,occurred_at,created_by) VALUES('entrada','bar_venda',?,?,NOW(),?)",['Venda bar #'.$sale,$paid,$u['id']]);
    db()->commit();audit('sale','bar_sale',$sale);flash('Consumo lançado.');break;
   case 'bar_payment':
    forbidUnless(canFinance($u));$id=validId($_POST['id']??0);$amount=(float)($_POST['amount']??0);
    if($amount<=0)throw new RuntimeException('Informe um pagamento válido.');
    db()->beginTransaction();$sale=one('SELECT * FROM bar_sales WHERE id=? FOR UPDATE',[$id]);
    if(!$sale||round((float)$sale['total']-(float)$sale['paid_amount'],2)<round($amount,2))throw new RuntimeException('Pagamento excede o saldo devedor.');
    execSql('UPDATE bar_sales SET paid_amount=paid_amount+? WHERE id=?',[$amount,$id]);
    execSql("INSERT INTO cash_entries(kind,category,details,amount,occurred_at,created_by) VALUES('entrada','bar_venda',?,?,NOW(),?)",['Recebimento bar #'.$id,$amount,$u['id']]);
    db()->commit();audit('payment','bar_sale',$id);flash('Pagamento registrado.');break;
   case 'post_create':
    forbidUnless(canManage($u));$title=trim((string)($_POST['title']??''));$body=trim((string)($_POST['body']??''));
    if(!$title||!$body)throw new RuntimeException('Título e texto são obrigatórios.');
    execSql('INSERT INTO posts(title,body,created_by) VALUES(?,?,?)',[$title,$body,$u['id']]);audit('create','post',(int)db()->lastInsertId());flash('Aviso publicado.');break;
   case 'event_create':
    forbidUnless(canManage($u));$title=trim((string)($_POST['title']??''));$date=(string)($_POST['starts_at']??'');
    if(!$title||!strtotime($date))throw new RuntimeException('Título e início são obrigatórios.');
    execSql('INSERT INTO events(title,description,starts_at,created_by) VALUES(?,?,?,?)',[$title,trim((string)($_POST['description']??'')),date('Y-m-d H:i:s',strtotime($date)),$u['id']]);audit('create','event',(int)db()->lastInsertId());flash('Evento criado.');break;
   case 'user_create':
    forbidUnless(hasRole($u,['admin']));$email=trim((string)($_POST['email']??''));$name=trim((string)($_POST['name']??''));$nickname=trim((string)($_POST['nickname']??''));
    $grade=(string)($_POST['grade']??'prospero');
    $approved=['presidente','vice_presidente','diretor','subdiretor','sargento_armas','admin','disciplina'];
    $newRoles=array_values(array_intersect((array)($_POST['roles']??[]),$approved));
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)||!$nickname||strlen($nickname)>100||str_contains($nickname,'@')||!in_array($grade,['prospero','meio_escudo','escudado'],true))throw new RuntimeException('Informe apelido único, e-mail e graduação válidos.');
     $code=bin2hex(random_bytes(16));execSql('INSERT INTO users(name,nickname,email,password_hash,activation_hash,grade,roles) VALUES(?,?,?,?,?,?,?)',[$name?:$nickname,$nickname,$email,password_hash(bin2hex(random_bytes(32)),PASSWORD_DEFAULT),hash('sha256',$code),$grade,json_encode($newRoles)]);audit('create','user',(int)db()->lastInsertId());flash('Integrante cadastrado. Entregue este código de primeiro acesso em privado: '.$code);break;
   default:throw new RuntimeException('Operação desconhecida.');
  }
  go('?page='.$page);
 }catch(Throwable $e){
  if(db()->inTransaction())db()->rollBack();
  $errors[]=$e instanceof PDOException?'Não foi possível gravar. Verifique os dados e evite duplicidades.':$e->getMessage();
 }
}
$areas=fetchAllRows('SELECT * FROM areas ORDER BY name');
$users=fetchAllRows('SELECT id,COALESCE(nickname,name) name,grade,roles FROM users WHERE active=1 ORDER BY name');
function options(array $rows,string $value='id',string $label='name'):void{foreach($rows as $row)echo '<option value="'.h($row[$value]).'">'.h($row[$label]).'</option>';}
function token():void{echo '<input type="hidden" name="_csrf" value="'.h(csrf()).'">';}
function taskStatus(string $status):string{return ['pendente'=>'Pendente','concluida'=>'Aguardando validação','validada'=>'Validada'][$status]??$status;}
function showPhoto(?string $name):void{if($name)echo '<a target="_blank" rel="noopener" href="'.h(path('?page=photo&file='.rawurlencode($name))).'"><img class="photo" src="'.h(path('?page=photo&file='.rawurlencode($name))).'" alt="Foto anexada"></a>';}
$nav=['payments'=>'Pagamentos PIX','dashboard'=>'Visão geral','tasks'=>'Escalas e tarefas','reports'=>'Ocorrências','dues'=>'Mensalidades','finance'=>'Caixa e despesas','bar'=>'Bar e estoque','mural'=>'Mural','events'=>'Eventos','users'=>'Integrantes'];
?><!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=h($nav[$page])?> • Abutres Cuiabá</title><link rel="stylesheet" href="assets/style.css"><link rel="manifest" href="assets/manifest.webmanifest"><meta name="theme-color" content="#101010"><meta name="apple-mobile-web-app-capable" content="yes"><link rel="apple-touch-icon" href="assets/icon.svg"><script defer src="assets/app.js"></script></head><body><div class="shell"><aside class="sidebar"><img src="data:image/webp;base64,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" alt="Abutres Cuiabá" style="display:block;width:110px;max-width:100%;height:auto;margin:0 auto 16px;border-radius:8px"><a class="brand" href="<?=h(path(''))?>">ABUTRES CUIABÁ</a><span class="subtitle">PAINEL DE GESTÃO DA SEDE</span><button type="button" class="menu-toggle" aria-expanded="false">☰ Menu</button><nav class="nav"><?php foreach($nav as $key=>$label):if(in_array($key,['dues','finance','bar'],true)&&!canFinance($u))continue;if($key==='users'&&!hasRole($u,['admin']))continue;?><a class="<?=$page===$key?'active':''?>" href="<?=h(path('?page='.$key))?>"><?=h($label)?></a><?php endforeach?><a href="<?=h(path('?page=logout'))?>">Sair</a></nav></aside><main class="main"><header class="top"><div><h1><?=h($nav[$page])?></h1><p>Controle e transparência das atividades da sede</p></div><div class="user"><?=h($u['name'])?><div class="muted small"><?=h(str_replace('_',' ',(string)$u['grade']))?> · <?=h(implode(', ',roles($u))?:'integrante')?></div></div></header>
<?php if(!empty($_SESSION['flash'])):?><div class="flash"><?=h($_SESSION['flash'])?></div><?php unset($_SESSION['flash']);endif?>
<?php foreach($errors as $err):?><div class="panel error"><?=h($err)?></div><?php endforeach?>
<?php if($page==='payments'):
 $settings=[];foreach(fetchAllRows('SELECT s.*, q.kind IS NOT NULL has_qr FROM pix_settings s LEFT JOIN pix_qr_codes q ON q.kind=s.kind') as $setting)$settings[$setting['kind']]=$setting;
 if(hasRole($u,['admin'])):?>
 <section class="panel"><h2>Configurar chaves PIX</h2><?php foreach(['mensalidade'=>'Mensalidades','bar'=>'Bar'] as $kind=>$label):?><form method="post" enctype="multipart/form-data"><?php token()?><input type="hidden" name="action" value="pix_config"><input type="hidden" name="kind" value="<?=h($kind)?>"><h3><?=h($label)?></h3><label>Chave PIX<input name="pix_key" maxlength="190" required value="<?=h($settings[$kind]['pix_key']??'')?>"></label><label>Beneficiário<input name="beneficiary" maxlength="190" required value="<?=h($settings[$kind]['beneficiary']??'')?>"></label><?php if(!empty($settings[$kind]['has_qr'])):?><img src="?page=pix_qr&amp;kind=<?=h($kind)?>" alt="QR Code PIX atual" style="width:220px;max-width:100%;height:auto;background:white;padding:8px"><label class="inline"><input type="checkbox" name="remove_qr" value="1"> Remover QR Code atual</label><?php endif?><label>Imagem do QR Code PIX (opcional, até 2 MB)<input type="file" name="qr_image" accept="image/png,image/jpeg,image/webp"></label><p class="muted small">Use QR Code reutilizável, sem valor fixo. Confira a chave e o beneficiário antes de salvar.</p><button>Salvar PIX</button></form><?php endforeach?></section>
 <section class="panel"><h2>Comprovantes em análise</h2><?php foreach(fetchAllRows("SELECT r.id,r.kind,r.amount,r.target_id,u.name FROM pix_receipts r JOIN users u ON u.id=r.user_id WHERE r.status='pendente' ORDER BY r.created_at") as $r):?><div class="item"><b><?=h($r['name'])?> · <?=h($r['kind'])?> #<?=h($r['target_id'])?> · <?=h(money($r['amount']))?></b><p><a class="btn secondary" href="?page=receipt&id=<?=h($r['id'])?>">Baixar comprovante</a></p><form method="post"><?php token()?><input type="hidden" name="action" value="pix_review"><input type="hidden" name="id" value="<?=h($r['id'])?>"><label>Motivo (obrigatório para recusar)<input name="reason" maxlength="255"></label><button name="decision" value="aprovado">Confirmar recebimento</button><button class="secondary" name="decision" value="recusado">Recusar</button></form></div><?php endforeach?></section><?php endif?>
 <section class="panel"><h2>Meus pagamentos</h2><?php foreach(['mensalidade'=>'Mensalidades','bar'=>'Bar'] as $kind=>$label):?><h3><?=h($label)?></h3><?php $rows=$kind==='mensalidade'?fetchAllRows('SELECT id,amount balance,month description FROM dues WHERE user_id=? AND paid_at IS NULL ORDER BY month',[$u['id']]):fetchAllRows('SELECT id,total-paid_amount balance,created_at description FROM bar_sales WHERE buyer_id=? AND total>paid_amount ORDER BY created_at',[$u['id']]);if(!$rows)echo '<p class="muted">Nenhuma pendência.</p>';foreach($rows as $row):$pending=one("SELECT id FROM pix_receipts WHERE kind=? AND target_id=? AND status='pendente'",[$kind,$row['id']]);?><div class="item"><b><?=h(money($row['balance']))?> · <?=h($row['description'])?></b><?php if($pending):?><p>Comprovante em análise.</p><?php elseif(isset($settings[$kind])):?><label>Chave PIX<input readonly value="<?=h($settings[$kind]['pix_key'])?>" onclick="this.select()"></label><p>Beneficiário: <?=h($settings[$kind]['beneficiary'])?></p><?php if(!empty($settings[$kind]['has_qr'])):?><img src="?page=pix_qr&amp;kind=<?=h($kind)?>" alt="QR Code PIX para <?=h($label)?>" style="display:block;width:240px;max-width:100%;height:auto;background:white;padding:8px;border-radius:8px"><a class="btn secondary" href="?page=pix_qr&amp;kind=<?=h($kind)?>" download="pix-<?=h($kind)?>">Salvar QR Code</a><?php endif?><button type="button" class="secondary" onclick="navigator.clipboard.writeText(this.parentElement.querySelector('input[readonly]').value).then(()=>this.textContent='Chave copiada').catch(()=>this.textContent='Selecione e copie a chave')">Copiar chave PIX</button><form method="post" enctype="multipart/form-data"><?php token()?><input type="hidden" name="action" value="pix_submit"><input type="hidden" name="kind" value="<?=h($kind)?>"><input type="hidden" name="id" value="<?=h($row['id'])?>"><label>Comprovante (imagem ou PDF)<input type="file" name="receipt" accept="image/jpeg,image/png,image/webp,application/pdf" required></label><button>Enviar comprovante</button></form><?php else:?><p>PIX ainda não configurado.</p><?php endif?></div><?php endforeach;endforeach?></section>
 <section class="panel"><h2>Histórico de comprovantes</h2><?php foreach(fetchAllRows('SELECT id,kind,amount,status,reason,created_at FROM pix_receipts WHERE user_id=? ORDER BY id DESC',[$u['id']]) as $r):?><div class="item"><?=h($r['kind'])?> · <?=h(money($r['amount']))?> · <?=h($r['status'])?><p><?=h($r['reason']??'')?></p><a href="?page=receipt&id=<?=h($r['id'])?>">Ver comprovante</a></div><?php endforeach?></section>
<?php elseif($page==='dashboard'):
 $taskStats=one("SELECT COUNT(*) total,SUM(status='pendente') pending,SUM(status='concluida') review,SUM(status='validada') done FROM tasks");
 $openReports=one("SELECT COUNT(*) n FROM reports WHERE status!='resolvido'")['n'];
 $next=fetchAllRows("SELECT t.*,a.name area,u.name member FROM tasks t LEFT JOIN areas a ON a.id=t.area_id JOIN users u ON u.id=t.assigned_to WHERE t.status='pendente' AND (t.assigned_to=? OR ?=1) ORDER BY t.due_at LIMIT 7",[$u['id'],canManage($u)?1:0]);
 $recentPosts=fetchAllRows('SELECT p.*,u.name author FROM posts p JOIN users u ON u.id=p.created_by ORDER BY p.created_at DESC LIMIT 3');
 ?>
 <section class="grid"><div class="metric"><small>Atividades totais</small><strong><?=h($taskStats['total'])?></strong></div><div class="metric"><small>Pendentes</small><strong class="gold"><?=h($taskStats['pending']??0)?></strong></div><div class="metric"><small>Em validação</small><strong><?=h($taskStats['review']??0)?></strong></div><div class="metric"><small>Ocorrências abertas</small><strong class="danger"><?=h($openReports)?></strong></div></section>
 <?php if(canFinance($u)):$bal=one("SELECT COALESCE(SUM(CASE WHEN kind='entrada' THEN amount ELSE -amount END),0) balance FROM cash_entries")['balance'];$debt=one('SELECT COALESCE(SUM(total-paid_amount),0) debt FROM bar_sales')['debt'];$overdue=one('SELECT COUNT(*) n FROM dues WHERE paid_at IS NULL AND due_date<CURDATE()')['n'];?>
 <?php $flow=one("SELECT COALESCE(SUM(CASE WHEN kind='entrada' THEN amount ELSE 0 END),0) income,COALESCE(SUM(CASE WHEN kind='saida' THEN amount ELSE 0 END),0) expense FROM cash_entries WHERE occurred_at>=DATE_FORMAT(CURDATE(),'%Y-%m-01') AND occurred_at<DATE_ADD(LAST_DAY(CURDATE()),INTERVAL 1 DAY)");$due=one("SELECT COALESCE(SUM(CASE WHEN paid_at IS NULL THEN amount ELSE 0 END),0) pending,COALESCE(SUM(CASE WHEN paid_at IS NOT NULL THEN amount ELSE 0 END),0) paid FROM dues WHERE month>=DATE_FORMAT(CURDATE(),'%Y-%m-01') AND month<DATE_ADD(LAST_DAY(CURDATE()),INTERVAL 1 DAY)");?>
 <h2>Financeiro do mês</h2><section class="grid"><div class="metric"><small>Receitas</small><strong class="good"><?=h(money($flow['income']))?></strong></div><div class="metric"><small>Despesas</small><strong class="danger"><?=h(money($flow['expense']))?></strong></div><div class="metric"><small>Resultado de caixa</small><strong><?=h(money($flow['income']-$flow['expense']))?></strong></div><div class="metric"><small>Mensalidades a receber</small><strong><?=h(money($due['pending']))?></strong></div><div class="metric"><small>Mensalidades recebidas (competência)</small><strong class="good"><?=h(money($due['paid']))?></strong></div></section><section class="grid" style="margin-top:16px"><div class="metric"><small>Saldo do caixa</small><strong><?=h(money($bal))?></strong></div><div class="metric"><small>Pendência do bar</small><strong class="gold"><?=h(money($debt))?></strong></div><div class="metric"><small>Mensalidades vencidas</small><strong class="danger"><?=h($overdue)?></strong></div><div class="metric"><small>Atividades validadas</small><strong class="good"><?=h($taskStats['done']??0)?></strong></div></section><?php endif?>
 <div class="cols"><section class="panel"><h2>Próximas atividades</h2><?php foreach($next as $t):?><div class="item"><b><?=h($t['title'])?></b><div class="muted small"><?=h($t['member'])?> · <?=h($t['area']??'Sede')?> · <?=h(date('d/m/Y H:i',strtotime($t['due_at'])))?></div></div><?php endforeach;if(!$next)echo '<p class="muted">Nenhuma atividade pendente.</p>';?><a class="btn secondary" href="<?=h(path('?page=tasks'))?>">Ver escalas</a></section><section class="panel"><h2>Últimos comunicados</h2><?php foreach($recentPosts as $post):?><div class="item"><b><?=h($post['title'])?></b><p><?=nl2br(h($post['body']))?></p><span class="small muted"><?=h($post['author'])?></span></div><?php endforeach;if(!$recentPosts)echo '<p class="muted">Nenhum comunicado publicado.</p>';?></section></div>
<?php elseif($page==='tasks'):
 $tasks=fetchAllRows('SELECT t.*,a.name area,u.name member,c.name creator FROM tasks t LEFT JOIN areas a ON a.id=t.area_id JOIN users u ON u.id=t.assigned_to JOIN users c ON c.id=t.created_by ORDER BY t.due_at DESC LIMIT 120');
 if(canManage($u)):?><section class="panel"><h2>Escalar limpeza ou atividade</h2><form method="post"><?php token()?><input type="hidden" name="action" value="task_create"><div class="split"><label>Título<input name="title" required placeholder="Limpeza da cozinha"></label><label>Tipo<select name="type"><option value="limpeza">Limpeza</option><option value="atividade">Outra atividade</option></select></label><label>Local<select name="area_id"><option value="">Sede (geral)</option><?php options($areas)?></select></label><label>Integrante escalado<select name="assigned_to" required><?php options($users)?></select></label><label>Data e hora<input type="datetime-local" name="due_at" required></label></div><label>Orientações<textarea name="description"></textarea></label><button>Adicionar à escala</button></form></section><?php endif?>
 <section class="panel"><h2>Escala de tarefas</h2><div class="scroll"><table><tr><th>Atividade</th><th>Responsável e prazo</th><th>Situação / comprovante</th></tr><?php foreach($tasks as $t):?><tr><td><b><?=h($t['title'])?></b><div class="small muted"><?=h($t['type'])?> · <?=h($t['area']??'Sede')?></div><p><?=nl2br(h($t['description']))?></p></td><td><?=h($t['member'])?><div class="muted small"><?=h(date('d/m/Y H:i',strtotime($t['due_at'])))?></div></td><td><span class="tag"><?=h(taskStatus($t['status']))?></span><p><?=h($t['completion_notes'])?></p><?php showPhoto($t['completion_photo']);if((int)$t['assigned_to']===(int)$u['id']&&$t['status']==='pendente'):?><form method="post" enctype="multipart/form-data"><?php token()?><input type="hidden" name="action" value="task_complete"><input type="hidden" name="id" value="<?=h($t['id'])?>"><label>Observação<textarea name="notes" placeholder="Como ficou o local?"></textarea></label><label>Foto após execução<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" required></label><button>Enviar conclusão</button></form><?php endif;if(canManage($u)&&$t['status']==='concluida'):?><form method="post"><?php token()?><input type="hidden" name="action" value="task_validate"><input type="hidden" name="id" value="<?=h($t['id'])?>"><button class="secondary">Validar execução</button></form><?php endif?></td></tr><?php endforeach?></table></div></section>
<?php elseif($page==='reports'):
 $reports=fetchAllRows('SELECT r.*,u.name author,a.name area FROM reports r JOIN users u ON u.id=r.user_id LEFT JOIN areas a ON a.id=r.area_id WHERE r.user_id=? OR ?=1 ORDER BY r.created_at DESC LIMIT 150',[$u['id'],canModerate($u)?1:0]);?>
 <div class="cols"><section class="panel"><h2>Relatar problema da sede</h2><form method="post" enctype="multipart/form-data"><?php token()?><input type="hidden" name="action" value="report_create"><label>Problema<input name="title" placeholder="Porta da cozinha danificada" required></label><label>Local<select name="area_id"><option value="">Outro local</option><?php options($areas)?></select></label><label>Descrição<textarea name="details" required></textarea></label><label>Foto do problema<input type="file" accept="image/jpeg,image/png,image/webp" name="photo"></label><button>Registrar ocorrência</button></form></section><section class="panel"><h2>Ocorrências registradas</h2><?php foreach($reports as $r):?><div class="item"><h3><?=h($r['title'])?></h3><div class="muted small"><?=h($r['author'])?> · <?=h($r['area']??'Sede')?> · <?=h($r['created_at'])?></div><p><?=nl2br(h($r['details']))?></p><?php showPhoto($r['photo']);?><p><span class="tag"><?=h(str_replace('_',' ',$r['status']))?></span></p><?php if(canModerate($u)):?><form method="post" class="inline"><?php token()?><input type="hidden" name="action" value="report_status"><input type="hidden" name="id" value="<?=h($r['id'])?>"><select name="status"><option value="aberto">Aberto</option><option value="em_andamento" <?=$r['status']==='em_andamento'?'selected':''?>>Em andamento</option><option value="resolvido" <?=$r['status']==='resolvido'?'selected':''?>>Resolvido</option></select><button class="secondary">Atualizar</button></form><?php endif?></div><?php endforeach?></section></div>
<?php elseif($page==='dues'):
 $dues=fetchAllRows('SELECT d.*,u.name member FROM dues d JOIN users u ON u.id=d.user_id ORDER BY d.due_date DESC LIMIT 200');
 $dueStats=one("SELECT SUM(paid_at IS NOT NULL) paid,SUM(paid_at IS NULL AND due_date<CURDATE()) overdue,SUM(paid_at IS NULL AND due_date>=CURDATE()) open FROM dues");
 ?>
 <section class="grid"><div class="metric"><small>Quitadas</small><strong class="good"><?=h($dueStats['paid']??0)?></strong></div><div class="metric"><small>Vencidas</small><strong class="danger"><?=h($dueStats['overdue']??0)?></strong></div><div class="metric"><small>A vencer</small><strong class="gold"><?=h($dueStats['open']??0)?></strong></div></section>
 <section class="panel"><h2>Lançar mensalidade</h2><form method="post"><?php token()?><input type="hidden" name="action" value="due_create"><div class="split"><label>Integrante<select name="user_id"><?php options($users)?></select></label><label>Competência<input type="month" name="month" value="<?=h(date('Y-m'))?>" required></label><label>Valor (R$)<input type="number" name="amount" step="0.01" min="0.01" required></label><label>Vencimento<input type="date" name="due_date" required></label></div><button>Lançar mensalidade</button></form></section>
 <section class="panel"><h2>Situação dos pagamentos</h2><div class="scroll"><table><tr><th>Integrante</th><th>Competência</th><th>Valor</th><th>Status</th><th>Ação</th></tr><?php foreach($dues as $d):$status=$d['paid_at']?'Pago':($d['due_date']<date('Y-m-d')?'Inadimplente':'A vencer');?><tr><td><?=h($d['member'])?></td><td><?=h(date('m/Y',strtotime($d['month'])))?><div class="muted small">Venc. <?=h(date('d/m/Y',strtotime($d['due_date'])))?></div></td><td><?=h(money($d['amount']))?></td><td><span class="tag <?=$status==='Pago'?'ok':($status==='Inadimplente'?'bad':'warn')?>"><?=h($status)?></span></td><td><?php if(!$d['paid_at']):?><form method="post"><?php token()?><input type="hidden" name="action" value="due_pay"><input type="hidden" name="id" value="<?=h($d['id'])?>"><button>Registrar pagamento</button></form><?php endif?></td></tr><?php endforeach?></table></div></section>
<?php elseif($page==='finance'):
 $cash=fetchAllRows('SELECT c.*,u.name operator FROM cash_entries c JOIN users u ON u.id=c.created_by ORDER BY c.occurred_at DESC LIMIT 150');
 $totals=one("SELECT COALESCE(SUM(IF(kind='entrada',amount,0)),0) income,COALESCE(SUM(IF(kind='saida',amount,0)),0) expense FROM cash_entries");?>
 <section class="grid"><div class="metric"><small>Entradas</small><strong class="good"><?=h(money($totals['income']))?></strong></div><div class="metric"><small>Saídas</small><strong class="danger"><?=h(money($totals['expense']))?></strong></div><div class="metric"><small>Saldo</small><strong><?=h(money($totals['income']-$totals['expense']))?></strong></div></section>
 <section class="panel"><h2>Nova movimentação</h2><form method="post"><?php token()?><input type="hidden" name="action" value="cash_create"><div class="split"><label>Tipo<select name="kind"><option value="entrada">Entrada</option><option value="saida">Despesa</option></select></label><label>Categoria<input name="category" placeholder="Manutenção" required></label><label>Valor (R$)<input type="number" name="amount" min="0.01" step="0.01" required></label><label>Descrição<input name="details" required></label></div><button>Lançar no caixa</button></form></section><section class="panel"><h2>Extrato do caixa</h2><div class="scroll"><table><tr><th>Data</th><th>Operação</th><th>Descrição</th><th>Valor</th></tr><?php foreach($cash as $c):?><tr><td><?=h($c['occurred_at'])?></td><td><?=h($c['category'])?><div class="small muted"><?=h($c['operator'])?></div></td><td><?=h($c['details'])?></td><td class="<?=$c['kind']==='entrada'?'good':'danger'?>"><?=h(($c['kind']==='entrada'?'+':'−').money($c['amount']))?></td></tr><?php endforeach?></table></div></section>
<?php elseif($page==='bar'):
 $products=fetchAllRows('SELECT * FROM bar_products ORDER BY name');
 $sales=fetchAllRows('SELECT s.*,u.name buyer FROM bar_sales s JOIN users u ON u.id=s.buyer_id ORDER BY s.created_at DESC LIMIT 120');
 $purchases=fetchAllRows('SELECT p.*,b.name product FROM bar_purchases p JOIN bar_products b ON b.id=p.product_id ORDER BY p.created_at DESC LIMIT 30');
 $barDebt=one('SELECT COALESCE(SUM(total-paid_amount),0) debt FROM bar_sales')['debt'];
 ?>
 <div class="grid"><div class="metric"><small>Produtos cadastrados</small><strong><?=count($products)?></strong></div><div class="metric"><small>Pendências a receber</small><strong class="danger"><?=h(money($barDebt))?></strong></div><div class="metric"><small>Vendas registradas</small><strong><?=count($sales)?>+</strong></div></div>
 <div class="cols"><section class="panel"><h2>Registrar consumo</h2><form method="post"><?php token()?><input type="hidden" name="action" value="bar_sale"><label>Quem consumiu<select name="buyer_id"><?php options($users)?></select></label><label>Produto<select name="product_id"><?php foreach($products as $product):?><option value="<?=h($product['id'])?>"><?=h($product['name'].' — '.money($product['price']).' ('.$product['stock'].' un.)')?></option><?php endforeach?></select></label><label>Quantidade<input type="number" name="quantity" min="1" value="1" required></label><label>Quanto pagou agora (R$)<input type="number" name="paid_amount" min="0" step="0.01" value="0" required></label><button>Lançar consumo</button></form></section>
 <section class="panel"><h2>Reposição do estoque</h2><form method="post"><?php token()?><input type="hidden" name="action" value="bar_purchase"><label>Produto<select name="product_id"><?php options($products)?></select></label><label>Quantidade comprada<input type="number" name="quantity" min="1" required></label><label>Custo total da compra (R$)<input type="number" name="total_cost" min="0" step="0.01" required></label><button>Registrar reposição e despesa</button></form><h3>Adicionar produto</h3><form method="post"><?php token()?><input type="hidden" name="action" value="bar_product"><label>Nome<input name="name" required></label><label>Preço de venda (R$)<input type="number" name="price" min="0" step="0.01" required></label><button class="secondary">Cadastrar</button></form></section></div>
 <section class="panel"><h2>Estoque atual</h2><div class="scroll"><table><tr><th>Produto</th><th>Preço</th><th>Disponível</th></tr><?php foreach($products as $p):?><tr><td><?=h($p['name'])?></td><td><?=h(money($p['price']))?></td><td><?=h($p['stock'])?></td></tr><?php endforeach?></table></div></section>
 <section class="panel"><h2>Consumo e pendências individuais</h2><div class="scroll"><table><tr><th>Integrante / data</th><th>Total</th><th>Pago</th><th>Em aberto</th><th>Receber</th></tr><?php foreach($sales as $s):$remaining=round($s['total']-$s['paid_amount'],2);?><tr><td><?=h($s['buyer'])?><div class="muted small"><?=h($s['created_at'])?> · #<?=h($s['id'])?></div></td><td><?=h(money($s['total']))?></td><td><?=h(money($s['paid_amount']))?></td><td class="<?=$remaining>0?'danger':'good'?>"><?=h(money($remaining))?></td><td><?php if($remaining>0):?><form method="post"><?php token()?><input type="hidden" name="action" value="bar_payment"><input type="hidden" name="id" value="<?=h($s['id'])?>"><input type="number" name="amount" step="0.01" min="0.01" max="<?=h($remaining)?>" placeholder="R$" required><button>Receber</button></form><?php endif?></td></tr><?php endforeach?></table></div></section>
 <section class="panel"><h2>Histórico de reabastecimento</h2><div class="scroll"><table><tr><th>Data</th><th>Produto</th><th>Quantidade</th><th>Custo</th></tr><?php foreach($purchases as $p):?><tr><td><?=h($p['created_at'])?></td><td><?=h($p['product'])?></td><td><?=h($p['quantity'])?></td><td><?=h(money($p['total_cost']))?></td></tr><?php endforeach?></table></div></section>
<?php elseif($page==='mural'):
 $posts=fetchAllRows('SELECT p.*,u.name author FROM posts p JOIN users u ON u.id=p.created_by ORDER BY p.created_at DESC LIMIT 100');
 if(canManage($u)):?><section class="panel"><h2>Publicar comunicado</h2><form method="post"><?php token()?><input type="hidden" name="action" value="post_create"><label>Título<input name="title" required></label><label>Mensagem<textarea name="body" required></textarea></label><button>Publicar no mural</button></form></section><?php endif?>
 <section class="panel"><h2>Mural da sede</h2><?php foreach($posts as $p):?><article class="item"><h3><?=h($p['title'])?></h3><div class="small muted"><?=h($p['author'])?> · <?=h($p['created_at'])?></div><p><?=nl2br(h($p['body']))?></p></article><?php endforeach;if(!$posts)echo '<p class="muted">Nenhum comunicado ainda.</p>';?></section>
<?php elseif($page==='events'):
 $events=fetchAllRows('SELECT e.*,u.name author FROM events e JOIN users u ON u.id=e.created_by ORDER BY e.starts_at DESC LIMIT 120');
 if(canManage($u)):?><section class="panel"><h2>Cadastrar evento</h2><form method="post"><?php token()?><input type="hidden" name="action" value="event_create"><label>Nome do evento<input name="title" required></label><label>Data e hora<input type="datetime-local" name="starts_at" required></label><label>Informações<textarea name="description"></textarea></label><button>Publicar evento</button></form></section><?php endif?>
 <section class="panel"><h2>Calendário de eventos</h2><?php foreach($events as $e):?><article class="item"><h3><?=h($e['title'])?></h3><div class="gold"><?=h(date('d/m/Y H:i',strtotime($e['starts_at'])))?></div><p><?=nl2br(h($e['description']))?></p><div class="small muted">Publicado por <?=h($e['author'])?></div></article><?php endforeach;if(!$events)echo '<p class="muted">Nenhum evento cadastrado.</p>';?></section>
<?php elseif($page==='users'):
 $all=fetchAllRows('SELECT id,COALESCE(nickname,name) name,email,grade,roles,active FROM users ORDER BY name');?>
 <section class="panel"><h2>Cadastrar integrante</h2><form method="post"><?php token()?><input type="hidden" name="action" value="user_create"><div class="split"><label>Nome completo (opcional)<input name="name"></label><label>Apelido no clube<input name="nickname" required maxlength="100"></label><label>E-mail<input type="email" name="email" required></label><label>Graduação<select name="grade"><option value="prospero">Próspero</option><option value="meio_escudo">Meio escudo</option><option value="escudado">Escudado</option></select></label></div><label>Cargos (opcional, múltiplos)</label><div class="split"><?php foreach(['presidente'=>'Presidente','vice_presidente'=>'Vice-presidente','diretor'=>'Diretor','subdiretor'=>'Subdiretor','sargento_armas'=>'Sargento de armas','admin'=>'Administrador','disciplina'=>'Disciplina'] as $v=>$label):?><label class="inline"><input type="checkbox" name="roles[]" value="<?=h($v)?>"><?=h($label)?></label><?php endforeach?></div><button>Cadastrar membro</button></form></section>
 <section class="panel"><h2>Integrantes registrados</h2><div class="scroll"><table><tr><th>Nome</th><th>Graduação</th><th>Cargos</th><th>Status</th></tr><?php foreach($all as $member):?><tr><td><?=h($member['name'])?><div class="muted small"><?=h($member['email'])?></div></td><td><?=h(str_replace('_',' ',$member['grade']))?></td><td><?=h(implode(', ',roles($member)))?></td><td><?=h($member['active']?'Ativo':'Inativo')?></td></tr><?php endforeach?></table></div></section>
<?php endif?></main></div></body></html>