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
$photo=v('photo')?'uploads/'.h(v('photo')):'assets/photo-opt.jpg';
$cv=v('cv')?'uploads/'.h(v('cv')):'';
$words=['fr'=>explode('|',v('roles')?:'Développeur web'),'en'=>explode('|',v('roles','en')?:v('roles'))];
$name=h(v('first_name').' '.v('last_name'));
$wa='https://wa.me/22652945620?text='.rawurlencode('Bonjour, je souhaite vous proposer un stage.');

/* ── Traitement formulaire ── */
$form_ok=false; $form_err='';
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['form_besoin'])){
  if(!empty($_POST['website'])){ $form_ok=true;
  } else {
    check();
    $ip=$_SERVER['REMOTE_ADDR']??'';
    $cnt=$pdo->prepare('SELECT COUNT(*) FROM messages WHERE ip=? AND created_at>DATE_SUB(NOW(),INTERVAL 1 HOUR)');
    $cnt->execute([$ip]);
    if($cnt->fetchColumn()>=3){ $form_err='Trop de demandes. Réessaie dans une heure.';
    } else {
      $allowed_types=['stage','freelance','site','app'];
      $allowed_delai=['urgent','1mois','2-3mois','flexible'];
      $type =in_array($_POST['type']??'',$allowed_types)?$_POST['type']:'stage';
      $delai=in_array($_POST['delai']??'',$allowed_delai)?$_POST['delai']:'flexible';
      $nom    =mb_substr(trim($_POST['nom']??''),0,120);
      $contact=mb_substr(trim($_POST['contact']??''),0,200);
      $msg    =mb_substr(trim($_POST['message']??''),0,1000);
      if(!$nom||!$contact){ $form_err='Merci de renseigner ton nom et ton contact.';
      } else {
        $pdo->prepare('INSERT INTO messages (type,delai,nom,contact,message,ip) VALUES (?,?,?,?,?,?)')->execute([$type,$delai,$nom,$contact,$msg,$ip]);
        $form_ok=true;
      }
    }
  }
}

/* ── URL canonique ── */
$proto  = (!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off')?'https':'http';
$host   = $_SERVER['HTTP_HOST']??'localhost';
$canon  = $proto.'://'.$host.'/portfolio/';
$og_img = $proto.'://'.$host.'/portfolio/assets/og-image.jpg';
?><!DOCTYPE html>
<html lang="fr"><head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- ── SEO principal ── -->
<title>Mony-Beya Junior | Développeur web PHP/Laravel, recherche de stage | Ouagadougou</title>
<meta name="description" content="Étudiant en génie logiciel à Ouagadougou, je crée des applications web sécurisées en PHP et MySQL. Disponible pour un stage.">
<meta name="keywords" content="développeur web, PHP, Laravel, MySQL, stage, Ouagadougou, Burkina Faso, génie logiciel">
<meta name="author" content="Mony-Beya Ben Mobebi Junior">
<link rel="canonical" href="<?=h($canon)?>">

<!-- ── OpenGraph (Facebook, LinkedIn, WhatsApp…) ── -->
<meta property="og:type"        content="website">
<meta property="og:url"         content="<?=h($canon)?>">
<meta property="og:title"       content="Mony-Beya Junior | Développeur web PHP/Laravel — stage Ouagadougou">
<meta property="og:description" content="Étudiant en génie logiciel à Ouagadougou, je crée des applications web sécurisées en PHP et MySQL. Disponible pour un stage.">
<meta property="og:image"       content="<?=h($og_img)?>">
<meta property="og:image:width"  content="1200">
<meta property="og:image:height" content="630">
<meta property="og:locale"      content="fr_FR">
<meta property="og:locale:alternate" content="en_US">
<meta property="og:site_name"   content="Portfolio — Mony-Beya Junior">

<!-- ── Twitter Card ── -->
<meta name="twitter:card"        content="summary_large_image">
<meta name="twitter:title"       content="Mony-Beya Junior | Développeur web PHP/Laravel">
<meta name="twitter:description" content="Étudiant en génie logiciel à Ouagadougou. Applications web sécurisées PHP/MySQL. Disponible pour un stage.">
<meta name="twitter:image"       content="<?=h($og_img)?>">

<!-- ── Favicon ── -->
<link rel="icon" type="image/svg+xml" href="assets/favicon.svg">
<link rel="shortcut icon"             href="assets/favicon.svg">

<!-- ── Données structurées (Google) ── -->
<script type="application/ld+json">
{
  "@context":"https://schema.org",
  "@type":"Person",
  "name":"Mony-Beya Ben Mobebi Junior",
  "jobTitle":"Étudiant en génie logiciel — Développeur web PHP/Laravel",
  "url":"<?=h($canon)?>",
  "image":"<?=h($og_img)?>",
  "email":"<?=h(v('email'))?>",
  "telephone":"<?=h(v('phone'))?>",
  "address":{"@type":"PostalAddress","addressLocality":"Ouagadougou","addressCountry":"BF"},
  "sameAs":[
    "<?=h(v('linkedin'))?>",
    "<?=h(v('github'))?>"
  ]
}
</script>

<!-- ── Polices ── -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">

<!-- ── Styles ── -->
<link rel="stylesheet" href="assets/style.css">
</head><body>

<div id="cursor"></div>
<div id="cursor-ring"></div>
<div id="bar"></div>

<!-- ══════════════ NAV ══════════════ -->
<nav>
  <div class="wrap">
    <b>MBJ</b>
    <ul>
      <li><a href="#apropos"    data-en="About">À propos</a></li>
      <li><a href="#projets"    data-en="Projects">Projets</a></li>
      <li><a href="#competences" data-en="Skills">Compétences</a></li>
      <li><a href="#parcours"   data-en="Education">Parcours</a></li>
      <li><a href="#besoin"     data-en="Your need?">Votre besoin ?</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
    <div class="nav-actions">
      <a href="#besoin" class="btn-contact" data-en="Contact me">Me contacter</a>
      <button id="lang" aria-label="Changer de langue">EN</button>
      <button id="burger" aria-label="Menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</nav>

<div id="nav-drawer">
  <a href="#apropos"    data-en="About">À propos</a>
  <a href="#projets"    data-en="Projects">Projets</a>
  <a href="#competences" data-en="Skills">Compétences</a>
  <a href="#parcours"   data-en="Education">Parcours</a>
  <a href="#besoin"     data-en="Your need?">Votre besoin ?</a>
  <a href="#contact">Contact</a>
  <a href="#besoin" class="drawer-cta" data-en="Contact me">Me contacter</a>
</div>

<!-- ══════════════ HERO ══════════════ -->
<header class="hero">
  <div class="wrap">

    <!-- Texte -->
    <div class="hero-text">
      <p class="hero-eyebrow" data-en="Software Engineering Student · Ouagadougou">
        Étudiant en génie logiciel · Ouagadougou
      </p>
      <h1 class="hero-promise" data-en="I build secure web applications,<br>from the database to the screen.">
        Je construis des applications web sécurisées,<br>de la base de données à l'écran.
      </h1>
      <p class="hero-sub" data-en="I'm looking for an internship in software and web development. Available and motivated.">
        Je cherche un stage en programmation logiciel et web. Disponible et motivé.
      </p>
      <p class="role"><i id="typed"></i></p>
      <div class="cta">
        <a class="btn p" href="<?=h($wa)?>" target="_blank" rel="noopener"
           data-en="Offer me an internship">Me proposer un stage</a>
        <a class="btn g" href="#projets" data-en="See my projects">Voir mes projets</a>
        <a class="btn wa" href="<?=h($wa)?>" target="_blank" rel="noopener" aria-label="WhatsApp">
          <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" width="18" height="18"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" fill="currentColor"/></svg>
          WhatsApp
        </a>
      </div>
      <!-- Preuves -->
      <div class="proof">
        <div class="proof-item">
          <strong><?=count($projects)?></strong>
          <span data-en="projects built">projets réalisés</span>
        </div>
        <div class="proof-item">
          <strong data-n="<?=(int)v('stat_tables')?>" data-s="+">0</strong>
          <span data-en="MySQL tables — biggest project">tables MySQL — plus gros projet</span>
        </div>
        <div class="proof-item">
          <strong data-n="<?=(int)v('stat_spoken')?>">0</strong>
          <span data-en="languages spoken">langues parlées</span>
        </div>
      </div>
    </div>

    <!-- Photo -->
    <div class="ph">
      <img id="me" src="<?=$photo?>" alt="Portrait de <?=$name?>">
    </div>

  </div>
</header>

<!-- ══════════════ MARQUEE ══════════════ -->
<div class="mq" aria-hidden="true"><div id="mq"></div></div>

<!-- ══════════════ À PROPOS ══════════════ -->
<section id="apropos">
  <div class="wrap">
    <h2 class="rv" data-en="About me">À propos de moi</h2>
    <div class="about rv">
      <p class="lead"<?=d(v('about'),v('about','en'))?>><?=nl2br(h(v('about')))?></p>
      <div class="stats">
        <div><strong data-n="<?=count($projects)?>">0</strong><span data-en="projects built">projets réalisés</span></div>
        <div><strong data-n="<?=(int)v('stat_tables')?>" data-s="+">0</strong><span data-en="MySQL tables in my biggest project">tables MySQL dans mon plus gros projet</span></div>
        <div><strong data-n="<?=(int)v('stat_langs')?>">0</strong><span data-en="programming languages">langages de programmation</span></div>
        <div><strong data-n="<?=(int)v('stat_spoken')?>">0</strong><span data-en="spoken languages">langues parlées</span></div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════ PROJETS ══════════════ -->
<section id="projets" style="background:var(--bg2)">
  <div class="wrap">
    <div class="ph-head">
      <div>
        <h2 class="rv" data-en="Projects">Projets</h2>
        <p class="lead" data-en="Click a card to see the full story.">Cliquez sur une carte pour voir le détail.</p>
      </div>
      <div class="arr">
        <button id="pv" aria-label="Précédent"><svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg></button>
        <button id="nx" aria-label="Suivant"><svg viewBox="0 0 24 24"><polyline points="9 6 15 12 9 18"/></svg></button>
      </div>
    </div>

    <div class="stack-scene" id="stack">
    <?php foreach($projects as $i=>$p):
      $tags_arr=array_filter(array_map('trim',explode(',',$p['tags']))); ?>
    <article class="card" data-idx="<?=$i?>" role="button" tabindex="0"
      aria-label="<?=h($p['title_fr'])?> — voir les détails">
      <div class="card-vis <?=$p['image']?'has-img':'v'.($i%4+1)?>">
        <?php if($p['image']): ?><img src="uploads/<?=h($p['image'])?>" alt="" loading="lazy"><?php endif ?>
        <div class="card-preview" aria-hidden="true">
          <span data-en="Click for details">Cliquer pour le détail</span>
        </div>
      </div>
      <div class="cb">
        <h3<?=d($p['title_fr'],$p['title_en'])?>><?=h($p['title_fr'])?></h3>
        <p class="card-sub"<?=d($p['sub_fr'],$p['sub_en'])?>><?=h($p['sub_fr'])?></p>
        <?php if(!empty($p['role_fr'])): ?>
        <div class="card-role">
          <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
          <span<?=d($p['role_fr'],$p['role_en'])?>><?=h($p['role_fr'])?></span>
        </div>
        <?php endif ?>
        <?php if($tags_arr): ?>
        <div class="chips">
          <?php foreach(array_slice($tags_arr,0,4) as $t) echo '<span>'.h($t).'</span>';
                if(count($tags_arr)>4) echo '<span>+'.( count($tags_arr)-4).'</span>'; ?>
        </div>
        <?php endif ?>
      </div>
    </article>
    <?php endforeach ?>
    </div>

    <p class="stack-counter" id="stack-counter"></p>
    <div class="dots" id="dots"></div>
  </div>
</section>

<!-- Modal détails projet -->
<div id="proj-modal" role="dialog" aria-modal="true" aria-label="Détails du projet">
  <div class="modal-box">
    <div class="modal-vis" id="modal-vis">
      <button class="modal-close" id="modal-close" aria-label="Fermer">
        <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" fill="none" stroke-width="2.5">
          <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
      </button>
    </div>
    <div class="modal-body">
      <h3 id="modal-title"></h3>
      <p class="modal-sub" id="modal-sub"></p>
      <div class="modal-role" id="modal-role" style="display:none">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
        <span id="modal-role-text"></span>
      </div>
      <div class="modal-psr" id="modal-psr"></div>
      <div class="modal-chips" id="modal-chips"></div>
      <div class="modal-links" id="modal-links"></div>
    </div>
  </div>
</div>

<script>
window.PROJECTS=<?=json_encode(array_map(function($p,$i){return[
  'title_fr'=>$p['title_fr'],'title_en'=>$p['title_en']??'',
  'sub_fr'=>$p['sub_fr'],'sub_en'=>$p['sub_en']??'',
  'role_fr'=>$p['role_fr']??'','role_en'=>$p['role_en']??'',
  'problem_fr'=>$p['problem_fr']??'','problem_en'=>$p['problem_en']??'',
  'solution_fr'=>$p['solution_fr']??'','solution_en'=>$p['solution_en']??'',
  'result_fr'=>$p['result_fr']??'','result_en'=>$p['result_en']??'',
  'tags'=>$p['tags']??'','url'=>$p['url']??'','repo'=>$p['repo']??'',
  'image'=>$p['image']??'','vis_class'=>'v'.($i%4+1),
];},array_values($projects),array_keys($projects)),JSON_UNESCAPED_UNICODE|JSON_HEX_TAG)?>;
</script>

<!-- ══════════════ COMPÉTENCES ══════════════ -->
<section id="competences">
  <div class="wrap">
    <h2 class="rv" data-en="Skills">Compétences</h2>

    <?php
    /* ── Helpers niveau langue ── */
    function sk_level($name){
      if(!preg_match('/\((.*?)\)/u',$name,$m)) return null;
      $t=mb_strtolower($m[1]);
      $map=['maternelle'=>5,'excellent'=>5,'courant'=>4,'avancé'=>4,'intermédiaire'=>3,'débutant'=>2,'notions'=>1];
      foreach($map as $k=>$v) if(str_contains($t,$k)) return [$v, trim(preg_replace('/\s*\(.*\)/u','',$name)), $m[1]];
      return null;
    }
    function sk_badge($name){
      $w=preg_split('/\s+/u',trim($name));
      return mb_strtoupper(count($w)>1 ? implode('',array_map(fn($x)=>mb_substr($x,0,1),$w)) : mb_substr($name,0,3));
    }
    ?>

    <div class="sk-grid rv">
    <?php $cardIdx=0; foreach($skills as $cat=>$g):
      $items=$g['items'];
      $isPrimary=($cardIdx===0);
      $levels=array_map('sk_level',$items);
      $isLangs=!in_array(null,$levels,true);
      $isTools=($cardIdx===2); /* 3e carte = Outils */
    ?>
      <article class="sk-card<?=$isPrimary?' sk-primary':''?>">
        <div class="sk-head">
          <h3<?=d($cat,$g['en'])?>><?=h($cat)?></h3>
          <span class="sk-count"><?=count($items)?></span>
        </div>

        <?php if($isLangs): ?>
        <!-- Langues avec barres de niveau -->
        <div class="sk-langs">
          <?php foreach($levels as $lv): if(!$lv) continue; [$n,$name,$word]=$lv; ?>
          <div class="sk-lang">
            <div class="sk-lang-info">
              <b><?=h($name)?></b>
              <small><?=h(mb_convert_case($word,MB_CASE_TITLE))?></small>
            </div>
            <div class="sk-dots" aria-label="Niveau <?=$n?>/5" role="img">
              <?php for($k=1;$k<=5;$k++) echo '<span class="sk-dot'.($k<=$n?' on':'').'"></span>'; ?>
            </div>
          </div>
          <?php endforeach ?>
        </div>

        <?php elseif($isTools): ?>
        <!-- Outils : pastilles -->
        <div class="sk-chips">
          <?php foreach($items as $n) echo '<span class="sk-chip">'.h($n).'</span>'; ?>
        </div>

        <?php else: ?>
        <!-- Web / Programmation : tuiles avec badge -->
        <div class="sk-tiles">
          <?php foreach($items as $n): ?>
          <div class="sk-tile">
            <span class="sk-badge"><?=h(sk_badge($n))?></span>
            <?=h($n)?>
          </div>
          <?php endforeach ?>
        </div>
        <?php endif ?>

      </article>
    <?php $cardIdx++; endforeach ?>
    </div>
  </div>
</section>

<!-- ══════════════ PARCOURS ══════════════ -->
<section id="parcours" style="background:var(--bg2)">
  <div class="wrap">
    <h2 class="rv" data-en="Education">Parcours</h2>
    <div class="tl-wrap">
      <div class="tl rv">
        <?php foreach($edu as $i=>$e): ?>
        <div<?=$i===0?' class="now"':''?>>
          <time><?=h($e['period'])?></time>
          <h3<?=d($e['title_fr'],$e['title_en'])?>><?=h($e['title_fr'])?></h3>
          <p<?=d($e['place_fr'],$e['place_en'])?>><?=h($e['place_fr'])?></p>
        </div>
        <?php endforeach ?>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════ FORMULAIRE BESOIN ══════════════ -->
<section id="besoin" class="besoin-section">
  <div class="wrap">
    <div class="besoin-intro rv">
      <h2 data-en="What do you need?">Quel est votre besoin ?</h2>
      <p class="lead" data-en="Tell me about your project in 2 minutes. I'll reply within 24 hours.">
        Décrivez-moi votre projet en 2 minutes. Je réponds sous 24 h.
      </p>
    </div>

    <?php if($form_ok): ?>
    <div class="besoin-confirm rv">
      <div class="confirm-icon">✓</div>
      <h3 data-en="Request sent!">Demande envoyée !</h3>
      <p data-en="I'll get back to you within 24 hours.">Je te réponds dans les 24 heures.</p>
      <a href="#besoin" class="btn g" data-en="Send another">Envoyer une autre demande</a>
    </div>
    <?php else: ?>
    <form class="besoin-form rv" method="post" action="#besoin" novalidate>
      <input type="hidden" name="form_besoin" value="1">
      <input type="hidden" name="t" value="<?=csrf()?>">
      <input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off">
      <?php if($form_err): ?>
      <p class="form-err"><?=h($form_err)?></p>
      <?php endif ?>

      <fieldset class="step">
        <legend data-en="1 — What type of project?">1 — Quel type de besoin ?</legend>
        <div class="chip-group">
          <label class="chip-radio"><input type="radio" name="type" value="stage" checked><span data-en="Internship">Stage</span></label>
          <label class="chip-radio"><input type="radio" name="type" value="freelance"><span data-en="Freelance mission">Mission freelance</span></label>
          <label class="chip-radio"><input type="radio" name="type" value="site"><span data-en="Website">Site web</span></label>
          <label class="chip-radio"><input type="radio" name="type" value="app"><span data-en="App with admin panel">Application avec espace admin</span></label>
        </div>
      </fieldset>

      <fieldset class="step">
        <legend data-en="2 — When do you need it?">2 — Pour quand ?</legend>
        <div class="chip-group">
          <label class="chip-radio"><input type="radio" name="delai" value="urgent"><span data-en="Urgent (this week)">Urgent (cette semaine)</span></label>
          <label class="chip-radio"><input type="radio" name="delai" value="1mois"><span data-en="Within 1 month">Dans 1 mois</span></label>
          <label class="chip-radio"><input type="radio" name="delai" value="2-3mois"><span data-en="2–3 months">2–3 mois</span></label>
          <label class="chip-radio"><input type="radio" name="delai" value="flexible" checked><span data-en="Flexible">Flexible</span></label>
        </div>
      </fieldset>

      <fieldset class="step">
        <legend data-en="3 — Who are you?">3 — Qui êtes-vous ?</legend>
        <div class="form-row">
          <label>
            <span data-en="Your name *">Votre nom *</span>
            <input type="text" name="nom" required maxlength="120" placeholder="Jean Dupont" value="<?=h($_POST['nom']??'')?>">
          </label>
          <label>
            <span data-en="E-mail or WhatsApp *">E-mail ou WhatsApp *</span>
            <input type="text" name="contact" required maxlength="200" placeholder="email@exemple.com ou +226…" value="<?=h($_POST['contact']??'')?>">
          </label>
        </div>
        <label class="full">
          <span data-en="Short message (optional)">Message court (facultatif)</span>
          <textarea name="message" rows="3" maxlength="1000" placeholder="Contexte, contraintes, questions…"><?=h($_POST['message']??'')?></textarea>
        </label>
      </fieldset>

      <div class="form-submit">
        <button type="submit" class="btn p" data-en="Send my request">Envoyer ma demande</button>
        <a href="<?=h($wa)?>" target="_blank" rel="noopener" class="btn wa">
          <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" width="18" height="18"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" fill="currentColor"/></svg>
          ou WhatsApp
        </a>
      </div>
    </form>
    <?php endif ?>
  </div>
</section>

<!-- ══════════════ CONTACT ══════════════ -->
<section id="contact" class="ct">
  <div class="wrap">
    <h2 class="rv" data-en="Let's work <b>together</b>">Travaillons <b>ensemble</b></h2>
    <p class="lead rv"<?=d(v('available'),v('available','en'))?>><?=h(v('available'))?></p>
    <div class="links rv">
      <?php if(v('email')): ?>
      <a href="mailto:<?=h(v('email'))?>"><small>E-mail</small><span><?=h(v('email'))?></span></a>
      <?php endif; if(v('phone')): ?>
      <a href="tel:<?=h(preg_replace('/[^+\d]/','',v('phone')))?>"><small data-en="Phone">Téléphone</small><span><?=h(v('phone'))?></span></a>
      <?php endif; if(v('linkedin')): ?>
      <a href="<?=link_ok(v('linkedin'))?>" target="_blank" rel="noopener"><small>LinkedIn</small><span>LinkedIn</span></a>
      <?php endif; if(v('github')): ?>
      <a href="<?=link_ok(v('github'))?>" target="_blank" rel="noopener"><small>GitHub</small><span>GitHub</span></a>
      <?php endif ?>
      <a href="<?=h($wa)?>" target="_blank" rel="noopener"><small>WhatsApp</small><span>+226 52 94 56 20</span></a>
    </div>
    <?php if($cv): ?>
    <a class="btn p" href="<?=$cv?>" download data-en="Download my CV" style="margin-top:16px">Télécharger mon CV</a>
    <?php endif ?>
  </div>
</section>

<!-- ══════════════ FOOTER ══════════════ -->
<footer>© <?=date('Y')?> <?=$name?> · Ouagadougou, Burkina Faso · <a href="admin.php">Admin</a></footer>

<!-- ══════════════ WHATSAPP FLOTTANT ══════════════ -->
<a href="<?=h($wa)?>" target="_blank" rel="noopener" class="wa-float" aria-label="WhatsApp">
  <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" width="22" height="22"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" fill="currentColor"/></svg>
  <span data-en="Offer me an internship">Me proposer un stage</span>
</a>

<script>window.WORDS=<?=json_encode($words,JSON_UNESCAPED_UNICODE|JSON_HEX_TAG)?>;</script>
<script src="assets/app.js"></script>
</body></html>
