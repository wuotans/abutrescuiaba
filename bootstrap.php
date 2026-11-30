<?php
declare(strict_types=1);
session_start(['cookie_httponly'=>true, 'cookie_samesite'=>'Lax', 'use_strict_mode'=>true]);
date_default_timezone_set('America/Cuiaba');
$configFile = __DIR__ . '/config.php';
if (!is_file($configFile)) {
 http_response_code(503); exit('Configure config.php a partir de config.example.php');
}
$config = require $configFile;
$pdo = new PDO($config['db_dsn'],$config['db_user'],$config['db_pass'],[
 PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
 PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
 PDO::ATTR_EMULATE_PREPARES=>false
]);
function db(): PDO { global $pdo; return $pdo; }
function cfg(string $key): mixed { global $config; return $config[$key] ?? null; }
function h(mixed $v): string {return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function path(string $p=''):string{return rtrim((string)cfg('base_path'),'/').'/'.ltrim($p,'/');}
function go(string $p=''):never{header('Location: '.path($p));exit;}
function fetchAllRows(string $sql,array $args=[]):array{$s=db()->prepare($sql);$s->execute($args);return $s->fetchAll();}
function one(string $sql,array $args=[]):?array{$s=db()->prepare($sql);$s->execute($args);$r=$s->fetch();return $r?:null;}
function execSql(string $sql,array $args=[]):int{$s=db()->prepare($sql);$s->execute($args);return $s->rowCount();}
function currentUser():?array {
 if(empty($_SESSION['uid']))return null;
 $u=one('SELECT id,name,email,grade,roles,active FROM users WHERE id=?',[(int)$_SESSION['uid']]);
 if(!$u || !$u['active']){unset($_SESSION['uid']);return null;}return $u;
}
function requireUser():array{$u=currentUser();if(!$u)go('?page=login');return $u;}
function roles(array $u):array{$v=json_decode((string)$u['roles'],true);return is_array($v)?$v:[];}
function hasRole(array $u,array $allowed):bool{return (bool)array_intersect(roles($u),$allowed);}
function canManage(array $u):bool{return hasRole($u,['presidente','vice_presidente','diretor','subdiretor','admin']);}
function canFinance(array $u):bool{return hasRole($u,['presidente','vice_presidente','diretor','subdiretor','admin']);}
function canModerate(array $u):bool{return hasRole($u,['presidente','vice_presidente','diretor','subdiretor','admin','disciplina','sargento_armas']);}
function forbidUnless(bool $condition):void{if(!$condition){http_response_code(403);exit('Acesso negado.');}}
function csrf():string{if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
function assertCsrf():void{if(!hash_equals(csrf(),(string)($_POST['_csrf']??''))){http_response_code(419);exit('Sessão expirada: atualize a página.');}}
function flash(string $message):void{$_SESSION['flash']=$message;}
function audit(string $action,string $entity,int $id):void{execSql('INSERT INTO audit_log(user_id,action,entity,entity_id) VALUES(?,?,?,?)',[(int)$_SESSION['uid'],$action,$entity,$id]);}
function uploadPhoto(string $key):?string{
 if(empty($_FILES[$key]['name']))return null;
 $file=$_FILES[$key]; if($file['error']!==UPLOAD_ERR_OK || $file['size']>5*1024*1024)throw new RuntimeException('Foto inválida ou maior que 5 MB.');
 $mime=(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
 $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;
 if(!$ext || !getimagesize($file['tmp_name']))throw new RuntimeException('Envie JPG, PNG ou WebP.');
 $name=bin2hex(random_bytes(18)).'.'.$ext;
 $folder=cfg('upload_dir');if(!is_dir($folder))mkdir($folder,0750,true);
 if(!move_uploaded_file($file['tmp_name'],$folder.'/'.$name))throw new RuntimeException('Falha no upload.');
 return $name;
}
function money(mixed $n):string{return 'R$ '.number_format((float)$n,2,',','.');}
function validId(mixed $n):int {return max(0,(int)$n);}
