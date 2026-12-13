<?php
require 'config.php';
$s=settings(); $pdo=db();
function v($k,$l='fr'){ global $s; return $s[$k]['v_'.$l]??''; }
function d($fr,$en){ return $en!==null&&$en!==''?' data-en="'.h($en).'"':''; }
function link_ok($u){ return preg_match('#^https?://#i',$u)?h($u):'#'; }
$projects=$pdo->query('SELECT * FROM projects WHERE visible=1 ORDER BY sort,id')->fetchAll();
$skills=[]; foreach($pdo->query('SELECT * FROM skills ORDER BY sort,id') as $r) $skills[$r['cat_fr']]['en']=$r['cat_en']; 
foreach($pdo->query('SELECT * FROM skills ORDER BY sort,id') as $r) $skills[$r['cat_fr']]['items'][]=$r['name'];
$edu=$pdo->query('SELECT * FROM education ORDER BY sort,id')->fetchAll();
$photo=v('photo')?'uploads/'.h(v('photo')):'assets/photo.jpg';
$cv=v('cv')?'uploads/'.h(v('cv')):'';
$words=['fr'=>explode('|',v('roles')?:'Développeur web'),'en'=>explode('|',v('roles','en')?:v('roles'))];
$name=h(v('first_name').' '.v('last_name'));
?><!DOCTYPE html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=$name?> — Portfolio</title>
<meta name="description" content="<?=h(v('intro'))?>">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css"></head><body>
<div id="cursor"></div><div id="cursor-ring"></div>
<div id="bar"></div>
<nav><div class="wrap"><b>MBJ</b><ul><li><a href="#apropos" data-en="About">À propos</a></li><li><a href="#competences" data-en="Skills">Compétences</a></li><li><a href="#projets" data-en="Projects">Projets</a></li><li><a href="#parcours" data-en="Education">Parcours</a></li><li><a href="#contact">Contact</a></li></ul><div style="display:flex;align-items:center;gap:12px"><button id="lang" aria-label="Changer de langue">EN</button><button id="burger" aria-label="Menu" aria-expanded="false"><span></span><span></span><span></span></button></div></div></nav>
<div id="nav-drawer"><a href="#apropos" data-en="About">À propos</a><a href="#competences" data-en="Skills">Compétences</a><a href="#projets" data-en="Projects">Projets</a><a href="#parcours" data-en="Education">Parcours</a><a href="#contact">Contact</a></div>

<header class="hero"><div class="wrap"><div>
<h1 class="rv"><?=h(v('first_name'))?><span><?=h(v('last_name'))?></span></h1>
<p class="role"><i id="typed"></i></p>
<p<?=d(v('intro'),v('intro','en'))?>><?=h(v('intro'))?></p>
<div class="cta"><a class="btn p" href="#projets" data-en="See my projects">Voir mes projets</a><?php if($cv): ?><a class="btn g" href="<?=$cv?>" download data-en="Download my CV">Télécharger mon CV</a><?php endif ?></div>
</div><div class="ph rv"><img id="me" src="<?=$photo?>" alt="Portrait de <?=$name?>"></div></div></header>

<div class="mq" aria-hidden="true"><div id="mq"></div></div>

<section id="apropos"><div class="wrap"><h2 class="rv" data-en="About me">À propos de moi</h2>
<div class="about rv"><p class="lead"<?=d(v('about'),v('about','en'))?>><?=nl2br(h(v('about')))?></p>
<div class="stats">
<div><strong data-n="<?=count($projects)?>">0</strong><span data-en="projects built">projets réalisés</span></div>
<div><strong data-n="<?=(int)v('stat_tables')?>" data-s="+">0</strong><span data-en="MySQL tables in my biggest project">tables MySQL dans mon plus gros projet</span></div>
<div><strong data-n="<?=(int)v('stat_langs')?>">0</strong><span data-en="programming languages">langages de programmation</span></div>
<div><strong data-n="<?=(int)v('stat_spoken')?>">0</strong><span data-en="spoken languages">langues parlées</span></div>
</div></div></div></section>

<section id="competences" style="background:var(--bg2)"><div class="wrap"><h2 class="rv" data-en="Skills">Compétences</h2>
<div class="sk rv"><?php foreach($skills as $cat=>$g): ?>
<div><h3<?=d($cat,$g['en'])?>><?=h($cat)?></h3><div class="chips"><?php foreach($g['items'] as $n) echo '<span>'.h($n).'</span>'; ?></div></div>
<?php endforeach ?></div></div></section>

<section id="projets"><div class="wrap ph-head"><div><h2 class="rv" data-en="Projects">Projets</h2><p class="lead" data-en="Drag, scroll or use the arrows.">Fais glisser, défile ou utilise les flèches.</p></div>
<div class="arr"><button id="pv" aria-label="Précédent"><svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg></button><button id="nx" aria-label="Suivant"><svg viewBox="0 0 24 24"><polyline points="9 6 15 12 9 18"/></svg></button></div></div>
<div class="track" id="track"><?php foreach($projects as $i=>$p): ?>
<article class="card"><?php if($p['image']): ?><img class="vis" src="uploads/<?=h($p['image'])?>" alt="" style="object-fit:cover;width:100%"><?php else: ?><div class="vis v<?=$i%4+1?>"></div><?php endif ?>
<div class="cb"><h3<?=d($p['title_fr'],$p['title_en'])?>><?=h($p['title_fr'])?></h3><small<?=d($p['sub_fr'],$p['sub_en'])?>><?=h($p['sub_fr'])?></small>
<p<?=d($p['desc_fr'],$p['desc_en'])?>><?=h($p['desc_fr'])?></p>
<?php if(trim($p['bullets_fr'])): $bf=array_filter(array_map('trim',explode("\n",$p['bullets_fr']))); $be=array_map('trim',explode("\n",$p['bullets_en']??'')); ?>
<ul><?php foreach(array_values($bf) as $k=>$b) echo '<li'.d($b,$be[$k]??'').'>'.h($b).'</li>'; ?></ul><?php endif ?>
<div class="chips"><?php foreach(array_filter(array_map('trim',explode(',',$p['tags']))) as $t) echo '<span>'.h($t).'</span>'; ?></div>
<?php if($p['url']||$p['repo']): ?><div class="cta" style="margin-top:16px"><?php if($p['url']): ?><a class="btn p" target="_blank" rel="noopener" href="<?=link_ok($p['url'])?>" data-en="View project">Voir le projet</a><?php endif; if($p['repo']): ?><a class="btn g" target="_blank" rel="noopener" href="<?=link_ok($p['repo'])?>" data-en="Source code">Code source</a><?php endif ?></div><?php endif ?>
</div></article><?php endforeach ?></div>
<div class="dots" id="dots"></div></section>

<section id="parcours" style="background:var(--bg2)"><div class="wrap"><h2 class="rv" data-en="Education">Parcours</h2>
<div class="tl-wrap"><div class="tl rv"><?php foreach($edu as $i=>$e): ?>
<div<?=$i===0?' class="now"':''?>><time><?=h($e['period'])?></time><h3<?=d($e['title_fr'],$e['title_en'])?>><?=h($e['title_fr'])?></h3><p<?=d($e['place_fr'],$e['place_en'])?>><?=h($e['place_fr'])?></p></div>
<?php endforeach ?></div></div></section>

<section id="contact" class="ct"><div class="wrap"><h2 class="rv" data-en="Let's work <b>together</b>">Travaillons <b>ensemble</b></h2>
<p class="lead rv"<?=d(v('available'),v('available','en'))?>><?=h(v('available'))?></p>
<div class="links rv">
<?php if(v('email')): ?><a href="mailto:<?=h(v('email'))?>"><small>E-mail</small><span><?=h(v('email'))?></span></a><?php endif; if(v('phone')): ?>
<a href="tel:<?=h(preg_replace('/[^+\d]/','',v('phone')))?>"><small data-en="Phone">Téléphone</small><span><?=h(v('phone'))?></span></a><?php endif; if(v('linkedin')): ?>
<a href="<?=link_ok(v('linkedin'))?>" target="_blank" rel="noopener"><small>LinkedIn</small><span>LinkedIn</span></a><?php endif; if(v('github')): ?>
<a href="<?=link_ok(v('github'))?>" target="_blank" rel="noopener"><small>GitHub</small><span>GitHub</span></a><?php endif ?>
</div><?php if($cv): ?><a class="btn p" href="<?=$cv?>" download data-en="Download my CV">Télécharger mon CV</a><?php endif ?></div></section>
<footer>© <?=date('Y')?> <?=$name?> · Ouagadougou, Burkina Faso · <a href="admin.php">Admin</a></footer>
<script>window.WORDS=<?=json_encode($words,JSON_UNESCAPED_UNICODE|JSON_HEX_TAG)?>;</script>
<script src="assets/app.js"></script>
</body></html>
