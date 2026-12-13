<?php
// À exécuter UNE fois (http://localhost/portfolio/install.php), puis supprimer ce fichier.
require 'config.php';
$msg='';
try { $pdo=new PDO('mysql:host='.DB_HOST.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
  $done=$pdo->query("SHOW DATABASES LIKE '".DB_NAME."'")->fetch() && $pdo->query("SHOW TABLES FROM `".DB_NAME."` LIKE 'admins'")->fetch()
        && $pdo->query('SELECT COUNT(*) FROM `'.DB_NAME.'`.admins')->fetchColumn()>0;
} catch(Throwable $e){ exit('Connexion MySQL impossible : '.h($e->getMessage())); }
if($done) exit('Déjà installé. Supprime install.php.');
if($_SERVER['REQUEST_METHOD']==='POST'){ check();
  $u=trim($_POST['u']??''); $p=$_POST['p']??'';
  if($u===''||strlen($p)<10) $msg='Identifiant requis et mot de passe de 10 caractères minimum.';
  else { $pdo->exec(file_get_contents(__DIR__.'/database/schema.sql'));
    $pdo->prepare('INSERT INTO `'.DB_NAME.'`.admins (username,password_hash) VALUES (?,?)')->execute([$u,password_hash($p,PASSWORD_DEFAULT)]);
    exit('Installation terminée. Supprime install.php puis ouvre <a href="admin.php">admin.php</a>.'); } }
?><!DOCTYPE html><meta charset="utf-8"><title>Installation</title>
<body style="font:16px system-ui;max-width:420px;margin:60px auto;padding:0 20px">
<h2>Installation du portfolio</h2><p>Crée la base de données, les tables, le contenu de départ et ton compte administrateur.</p>
<?php if($msg) echo '<p style="color:#b00">'.h($msg).'</p>'; ?>
<form method="post"><input type="hidden" name="t" value="<?=csrf()?>">
<p><label>Identifiant<br><input name="u" required style="width:100%;padding:8px"></label></p>
<p><label>Mot de passe (10 caractères minimum)<br><input name="p" type="password" required style="width:100%;padding:8px"></label></p>
<button style="padding:10px 20px">Installer</button></form>
