<?php
// Adapter ces 4 valeurs à ton serveur (WampServer : root, mot de passe vide)
const DB_HOST='localhost', DB_NAME='portfolio', DB_USER='root', DB_PASS='';

session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax']);
session_start();
function db(){ static $p; return $p ??= new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,
  [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]); }
function h($s){ return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8'); }
function csrf(){ return $_SESSION['t'] ??= bin2hex(random_bytes(16)); }
function check(){ if(!hash_equals(csrf(),$_POST['t']??'')){ http_response_code(400); exit('Jeton invalide, recharge la page.'); } }
function up($f,$ok=['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp']){
  if(empty($_FILES[$f]['name'])||$_FILES[$f]['error']!==0||$_FILES[$f]['size']>8e6) return null;
  $e=strtolower(pathinfo($_FILES[$f]['name'],PATHINFO_EXTENSION));
  if(!isset($ok[$e])||$ok[$e]!==(new finfo(FILEINFO_MIME_TYPE))->file($_FILES[$f]['tmp_name'])) return null;
  $n=bin2hex(random_bytes(8)).'.'.$e;
  return move_uploaded_file($_FILES[$f]['tmp_name'],__DIR__.'/uploads/'.$n)?$n:null; }
function settings(){ $r=[]; foreach(db()->query('SELECT * FROM settings') as $x) $r[$x['k']]=$x; return $r; }
