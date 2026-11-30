<?php
require __DIR__.'/bootstrap.php';
if ((int)one('SELECT COUNT(*) AS n FROM users')['n']>0){http_response_code(403);exit('Instalação já concluída.');}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 assertCsrf();
 $name=trim((string)($_POST['name']??''));$email=trim((string)($_POST['email']??''));$password=(string)($_POST['password']??'');
 if(strlen($name)<3||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<12)$error='Informe nome, e-mail e senha de pelo menos 12 caracteres.';
 else{
  execSql('INSERT INTO users(name,email,password_hash,grade,roles) VALUES(?,?,?,?,?)',[$name,$email,password_hash($password,PASSWORD_DEFAULT),'escudado',json_encode(['admin'],JSON_THROW_ON_ERROR)]);
  header('Location: index.php?page=login');exit;
 }
}
?><!doctype html><html lang="pt-BR"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Configuração inicial</title><link rel="stylesheet" href="assets/style.css"><main class="auth"><form method="post" class="panel"><h1>Configuração inicial</h1><p>Crie o primeiro administrador. Apague ou bloqueie setup.php após o uso.</p><?php if($error):?><p class="error"><?=h($error)?></p><?php endif?><input type="hidden" name="_csrf" value="<?=h(csrf())?>"><label>Nome<input name="name" required></label><label>E-mail<input type="email" name="email" required></label><label>Senha (mínimo 12 caracteres)<input type="password" name="password" minlength="12" required></label><button>Criar administrador</button></form></main></html>
