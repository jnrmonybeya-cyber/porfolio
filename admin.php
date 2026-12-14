<?php
require 'config.php';
// Champs : [colonne, libellé, type] — type : '' texte, t textarea, n nombre, c case, f fichier
$T=[
 'projects'=>['Projets',[
   ['title_fr','Titre (FR)'],['title_en','Titre (EN)'],
   ['sub_fr','Sous-titre (FR)'],['sub_en','Sous-titre (EN)'],
   ['desc_fr','Description courte (FR)','t'],['desc_en','Description courte (EN)','t'],
   ['problem_fr','Problème (FR)','t'],['problem_en','Problème (EN)','t'],
   ['solution_fr','Ma solution (FR)','t'],['solution_en','Ma solution (EN)','t'],
   ['result_fr','Résultat (FR)','t'],['result_en','Résultat (EN)','t'],
   ['role_fr','Mon rôle (FR)'],['role_en','Mon rôle (EN)'],
   ['tags','Technologies (séparées par des virgules)'],
   ['url','Démo en ligne (https://...)'],['repo','Lien GitHub (https://...)'],
   ['image','Photo / capture du projet','f'],
   ['sort','Ordre d\'affichage','n'],['visible','Visible sur le site','c']]],
 'skills'=>['Compétences',[['cat_fr','Catégorie (FR)'],['cat_en','Catégorie (EN)'],['name','Compétence'],['sort','Ordre de la catégorie','n']]],
 'education'=>['Parcours',[['period','Période'],['title_fr','Intitulé (FR)'],['title_en','Intitulé (EN)'],['place_fr','Lieu (FR)'],['place_en','Lieu (EN)'],['sort','Ordre','n']]],
];
$S=[['first_name','Prénom'],['last_name','Nom'],['roles','Titres animés (séparés par |)','b'],['intro','Texte d\'accueil','tb'],['about','À propos','tb'],['available','Disponibilité pour le stage','b'],['email','E-mail'],['phone','Téléphone'],['linkedin','Lien LinkedIn'],['github','Lien GitHub'],['stat_tables','Chiffre : tables MySQL'],['stat_langs','Chiffre : langages'],['stat_spoken','Chiffre : langues parlées'],['photo','Photo de profil','f'],['cv','CV (PDF)','f']];
$p=$_GET['p']??'settings'; $m='';

if(isset($_GET['out'])){ session_destroy(); header('Location: admin.php'); exit; }
if(empty($_SESSION['a'])){
  if($_SERVER['REQUEST_METHOD']==='POST'){ check();
    if(($_SESSION['try']??0)>=5 && time()-($_SESSION['tt']??0)<300) $m='Trop d\'essais, réessaie dans 5 minutes.';
    else { $s=db()->prepare('SELECT * FROM admins WHERE username=?'); $s->execute([$_POST['u']??'']); $a=$s->fetch();
      if($a && password_verify($_POST['p']??'',$a['password_hash'])){ session_regenerate_id(true); $_SESSION['a']=$a['id']; $_SESSION['try']=0; header('Location: admin.php'); exit; }
      $_SESSION['try']=($_SESSION['try']??0)+1; $_SESSION['tt']=time(); $m='Identifiants incorrects.'; } }
  page('Connexion'); echo '<form method="post" class="box"><h2>Espace administrateur</h2>'.($m?'<p class="err">'.h($m).'</p>':'').'<input type="hidden" name="t" value="'.csrf().'"><label>Identifiant<input name="u" required autofocus></label><label>Mot de passe<input name="p" type="password" required></label><button>Se connecter</button></form>'; exit; }

function page($t){
  $nb=0;
  try{ $nb=(int)db()->query('SELECT COUNT(*) FROM messages WHERE lu=0')->fetchColumn(); }catch(Exception $e){}
  $badge=$nb>0?"<span style='background:#e53935;color:#fff;border-radius:99px;padding:1px 7px;font-size:11px;margin-left:4px'>$nb</span>":'';
  echo '<!DOCTYPE html><html lang="fr"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.h($t).'</title><style>body{font:15px/1.5 system-ui;background:#f2f5fa;color:#17243d;margin:0}.box,main{max-width:780px;margin:30px auto;background:#fff;padding:24px;border-radius:12px;box-shadow:0 2px 12px #0001}nav{background:#0d1b33;display:flex;gap:4px;flex-wrap:wrap;padding:8px 14px;align-items:center}nav a{color:#cfe0ff;text-decoration:none;padding:8px 14px;border-radius:8px;font-size:14px}nav a.on,nav a:hover{background:#2a66c8;color:#fff}label{display:block;margin:12px 0;font-weight:600}input,textarea{width:100%;padding:9px;border:1px solid #c5d1e6;border-radius:8px;font:inherit;margin-top:4px;box-sizing:border-box}input[type=checkbox]{width:auto}button,.b{background:#2a66c8;color:#fff;border:0;padding:10px 18px;border-radius:8px;cursor:pointer;text-decoration:none;font:inherit;display:inline-block}.d{background:#b3261e}.err{color:#b3261e}.ok{color:#17753c}.row{display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #e3eaf6;padding:10px 0;gap:10px}img.th{max-height:70px;border-radius:8px;display:block;margin-top:6px}.l{display:grid;grid-template-columns:1fr 1fr;gap:0 14px}@media(max-width:600px){.l{grid-template-columns:1fr}}</style><body>';
  echo '<nav><a href="admin.php?p=settings">Paramètres</a><a href="admin.php?p=projects">Projets</a><a href="admin.php?p=skills">Compétences</a><a href="admin.php?p=education">Parcours</a><a href="messages.php">Messages'.$badge.'</a><a href="admin.php?p=password">Mot de passe</a><a href="admin.php?out=1" style="margin-left:auto">Déconnexion</a></nav><main>';
}
function field($f,$v){ [$c,$l,$ty]=$f+[2=>'']; $x=h($v[$c]??'');
  if($ty==='t') return "<label>$l<textarea name=\"$c\" rows=\"4\">$x</textarea></label>";
  if($ty==='c') return "<label><input type=\"checkbox\" name=\"$c\" value=\"1\"".(($v[$c]??1)?' checked':'')."> $l</label>";
  if($ty==='f') return "<label>$l (laisser vide pour garder l'actuel)<input type=\"file\" name=\"$c\">".($x&&$c!=='cv'?"<img class=\"th\" src=\"uploads/$x\" alt=\"\">":($x?"<small>Fichier actuel : $x</small>":'')).'</label>';
  return "<label>$l<input name=\"$c\" ".($ty==='n'?'type="number"':'')." value=\"$x\"></label>"; }

if($_SERVER['REQUEST_METHOD']==='POST'){ check();
  if($p==='settings'){
    foreach($S as $f){ $k=$f[0]; $ty=$f[2]??'';
      if($ty==='f'){ $n=$k==='cv'?up($k,['pdf'=>'application/pdf']):up($k); if(!$n) continue; $fr=$n; $en=null; }
      else { $fr=trim($_POST[$k.'_fr']??$_POST[$k]??''); $en=isset($_POST[$k.'_en'])?trim($_POST[$k.'_en']):null; }
      db()->prepare('INSERT INTO settings (k,v_fr,v_en) VALUES (?,?,?) ON DUPLICATE KEY UPDATE v_fr=VALUES(v_fr),v_en=VALUES(v_en)')->execute([$k,$fr,$en]); }
    $m='Informations enregistrées.';
  } elseif($p==='password'){
    $a=db()->query('SELECT * FROM admins WHERE id='.(int)$_SESSION['a'])->fetch();
    if(!password_verify($_POST['o']??'',$a['password_hash'])) $m='Ancien mot de passe incorrect.';
    elseif(strlen($_POST['n']??'')<10) $m='10 caractères minimum.';
    else { db()->prepare('UPDATE admins SET password_hash=? WHERE id=?')->execute([password_hash($_POST['n'],PASSWORD_DEFAULT),$a['id']]); $m='Mot de passe modifié.'; }
  } elseif(isset($T[$p])){
    if(isset($_POST['del'])) db()->prepare("DELETE FROM $p WHERE id=?")->execute([(int)$_POST['del']]);
    else { $vals=[];$cols=[];
      foreach($T[$p][1] as $f){ [$c,,$ty]=$f+[2=>'']; 
        if($ty==='f'){ $n=up($c); if(!$n) continue; $v=$n; } elseif($ty==='c') $v=isset($_POST[$c])?1:0; elseif($ty==='n') $v=(int)($_POST[$c]??0); else $v=trim($_POST[$c]??'');
        if(in_array($c,['url','repo'])&&$v!==''&&!preg_match('#^https?://#i',$v)) $v='https://'.$v;
        $cols[]=$c; $vals[]=$v; }
      if(!empty($_POST['id'])){ $vals[]=(int)$_POST['id']; db()->prepare("UPDATE $p SET ".implode('=?,',$cols)."=? WHERE id=?")->execute($vals); }
      else db()->prepare("INSERT INTO $p (".implode(',',$cols).') VALUES ('.implode(',',array_fill(0,count($cols),'?')).')')->execute($vals); }
    $m='Enregistré.'; }
}
page('Administration');
if($m) echo '<p class="'.($m&&strpos($m,'ncorr')===false?'ok':'err').'" style="margin-bottom:16px">'.h($m).'</p>';
$tk='<input type="hidden" name="t" value="'.csrf().'">';
if($p==='settings'){ $st=settings(); echo "<h2>Informations du site</h2><form method=\"post\" enctype=\"multipart/form-data\">$tk";
  foreach($S as $f){ $k=$f[0]; $ty=$f[2]??''; $v=$st[$k]['v_fr']??''; $e=$st[$k]['v_en']??'';
    if($ty==='f') echo field([$k,$f[1],'f'],[$k=>$v]);
    elseif($ty==='b'||$ty==='tb'){ $t2=$ty==='tb'; echo '<div class="l">'.field([$k.'_fr',$f[1].' (FR)',$t2?'t':''],[$k.'_fr'=>$v]).field([$k.'_en',$f[1].' (EN)',$t2?'t':''],[$k.'_en'=>$e]).'</div>'; }
    else echo field([$k,$f[1]],[$k=>$v]); }
  echo '<button>Enregistrer</button></form>';
} elseif($p==='password'){ echo "<h2>Changer le mot de passe</h2><form method=\"post\">$tk<label>Ancien<input type=\"password\" name=\"o\" required></label><label>Nouveau (10 caractères minimum)<input type=\"password\" name=\"n\" required></label><button>Modifier</button></form>";
} elseif(isset($T[$p])){ [$ti,$fs]=$T[$p]; $id=(int)($_GET['id']??0); $new=isset($_GET['new']);
  if($id||$new){ $v=[]; if($id){ $s=db()->prepare("SELECT * FROM $p WHERE id=?"); $s->execute([$id]); $v=$s->fetch()?:[]; }
    echo "<h2>".($id?'Modifier':'Ajouter')."</h2><form method=\"post\" enctype=\"multipart/form-data\" action=\"?p=$p\">$tk<input type=\"hidden\" name=\"id\" value=\"$id\">";
    /* Pour les projets, afficher FR/EN côte à côte sur les champs textuels */
    if($p==='projects'){
      $paired=[]; $seen=[];
      foreach($fs as $f){
        $col=$f[0];
        if(substr($col,-3)==='_fr'){ $base=substr($col,0,-3); $paired[$base]=['fr'=>$f]; $seen[$col]=true; }
        elseif(substr($col,-3)==='_en'){ $base=substr($col,0,-3); if(isset($paired[$base])) $paired[$base]['en']=$f; else $paired[$col]=['solo'=>$f]; $seen[$col]=true; }
        else $paired[$col]=['solo'=>$f];
      }
      foreach($paired as $base=>$grp){
        if(isset($grp['fr'])&&isset($grp['en'])){
          $ty=$grp['fr'][2]??'';
          echo '<div class="l">'.field([$grp['fr'][0],$grp['fr'][1],$ty],$v).field([$grp['en'][0],$grp['en'][1],$ty],$v).'</div>';
        } elseif(isset($grp['solo'])) echo field($grp['solo'],$v);
        elseif(isset($grp['fr'])) echo field($grp['fr'],$v);
      }
    } else {
      foreach($fs as $f) echo field($f,$v);
    }
    echo '<button>Enregistrer</button> <a href="?p='.$p.'">Annuler</a></form>';
  } else { echo "<h2>$ti</h2><p><a class=\"b\" href=\"?p=$p&new=1\">+ Ajouter</a></p>";
    foreach(db()->query("SELECT * FROM $p ORDER BY sort,id") as $r) echo '<div class="row"><span>'.h($p==='skills'?$r['cat_fr'].' : '.$r['name']:$r[$fs[0][0]]).'</span><span><a class="b" href="?p='.$p.'&id='.$r['id'].'">Modifier</a> <form method="post" style="display:inline" onsubmit="return confirm(\'Supprimer ?\')">'.$tk.'<button class="d" name="del" value="'.$r['id'].'">Supprimer</button></form></span></div>'; } }
echo '</main>';
