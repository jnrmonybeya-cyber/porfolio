<?php
require 'config.php';

/* ── Authentification ── */
if(empty($_SESSION['a'])){header('Location: admin.php');exit;}

$pdo=db();
$msg='';

/* ── Actions POST ── */
if($_SERVER['REQUEST_METHOD']==='POST'){
  check();
  if(isset($_POST['mark'])){
    $s=$pdo->prepare('UPDATE messages SET lu=1 WHERE id=?');
    $s->execute([(int)$_POST['mark']]);
    $msg='Marqué comme lu.';
  }
  if(isset($_POST['del'])){
    $s=$pdo->prepare('DELETE FROM messages WHERE id=?');
    $s->execute([(int)$_POST['del']]);
    $msg='Message supprimé.';
  }
  if(isset($_POST['del_all_read'])){
    $pdo->exec('DELETE FROM messages WHERE lu=1');
    $msg='Messages lus supprimés.';
  }
}

/* ── Lecture ── */
$filtre=$_GET['f']??'tous';
$where=$filtre==='non_lu' ? 'WHERE lu=0' : ($filtre==='lu' ? 'WHERE lu=1' : '');
$msgs=$pdo->query("SELECT * FROM messages $where ORDER BY created_at DESC")->fetchAll();
$nb_non_lu=$pdo->query('SELECT COUNT(*) FROM messages WHERE lu=0')->fetchColumn();

$labels=['stage'=>'Stage','freelance'=>'Freelance','site'=>'Site web','app'=>'App admin'];
$delais=['urgent'=>'Urgent','1mois'=>'1 mois','2-3mois'=>'2–3 mois','flexible'=>'Flexible'];

function page_msg($t){echo '<!DOCTYPE html><html lang="fr"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.htmlspecialchars($t,ENT_QUOTES).'</title><style>
*{box-sizing:border-box;margin:0}body{font:15px/1.5 system-ui;background:#f2f5fa;color:#17243d}
.box,main{max-width:900px;margin:30px auto;background:#fff;padding:28px;border-radius:14px;box-shadow:0 2px 14px #0001}
nav{background:#0d1b33;display:flex;gap:4px;flex-wrap:wrap;padding:8px 14px;align-items:center}
nav a{color:#cfe0ff;text-decoration:none;padding:8px 14px;border-radius:8px;font-size:14px}
nav a.on,nav a:hover{background:#1a56db;color:#fff}
.badge{background:#e53935;color:#fff;border-radius:99px;padding:1px 8px;font-size:12px;margin-left:4px}
h2{font-size:22px;margin-bottom:4px}
.filters{display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap}
.filters a{padding:6px 16px;border-radius:99px;border:1.5px solid #c5d1e6;text-decoration:none;font-size:13px;color:#3d5278;transition:.2s}
.filters a.on{background:#1a56db;border-color:#1a56db;color:#fff}
.card{border:1px solid #e3eaf6;border-radius:12px;padding:20px;margin-bottom:14px;position:relative;transition:box-shadow .2s}
.card.unread{border-left:4px solid #1a56db;background:#f7f9ff}
.card:hover{box-shadow:0 4px 16px rgba(26,86,219,.1)}
.meta{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:10px;font-size:13px}
.tag{display:inline-block;padding:3px 10px;border-radius:99px;font:600 12px system-ui}
.tag-type{background:#eaf0fb;color:#1a56db}
.tag-delai{background:#f0fdf4;color:#166534}
.tag-unread{background:#1a56db;color:#fff}
.tag-read{background:#e5e7eb;color:#6b7280}
.nom{font-weight:700;font-size:16px}
.contact a{color:#1a56db}
.msg-txt{color:#3d5278;margin:8px 0;font-size:14px;white-space:pre-wrap}
.date{font-size:12px;color:#9ca3af}
.actions{display:flex;gap:8px;margin-top:12px;flex-wrap:wrap}
button,.b{background:#1a56db;color:#fff;border:0;padding:8px 16px;border-radius:8px;cursor:pointer;font:inherit;font-size:13px}
.d{background:#b3261e}.ok{color:#166534;font-weight:600}.err{color:#b3261e}
.bulk{display:flex;justify-content:flex-end;margin-bottom:12px}
</style><body>';}

page_msg('Messages reçus');
?>
<nav>
  <a href="admin.php">⚙ Admin</a>
  <a href="messages.php" class="on">
    Messages<?php if($nb_non_lu>0): ?><span class="badge"><?=$nb_non_lu?></span><?php endif ?>
  </a>
  <a href="admin.php?out=1" style="margin-left:auto">Déconnexion</a>
</nav>
<main>
  <h2>Messages reçus</h2>
  <p style="color:#6b7fa3;font-size:14px;margin-bottom:20px"><?=count($msgs)?> message(s) · <?=$nb_non_lu?> non lu(s)</p>

  <?php if($msg): ?><p class="ok" style="margin-bottom:16px">✓ <?=htmlspecialchars($msg,ENT_QUOTES)?></p><?php endif ?>

  <div class="filters">
    <a href="?f=tous"   class="<?=$filtre==='tous'?'on':''?>">Tous (<?=$pdo->query('SELECT COUNT(*) FROM messages')->fetchColumn()?>)</a>
    <a href="?f=non_lu" class="<?=$filtre==='non_lu'?'on':''?>">Non lus (<?=$nb_non_lu?>)</a>
    <a href="?f=lu"     class="<?=$filtre==='lu'?'on':''?>">Lus (<?=$pdo->query('SELECT COUNT(*) FROM messages WHERE lu=1')->fetchColumn()?>)</a>
  </div>

  <?php if($pdo->query('SELECT COUNT(*) FROM messages WHERE lu=1')->fetchColumn()>0): ?>
  <div class="bulk">
    <form method="post">
      <input type="hidden" name="t" value="<?=csrf()?>">
      <button name="del_all_read" class="d" onclick="return confirm('Supprimer tous les messages lus ?')">Supprimer les messages lus</button>
    </form>
  </div>
  <?php endif ?>

  <?php if(!$msgs): ?>
  <p style="color:#9ca3af;text-align:center;padding:40px 0">Aucun message pour l'instant.</p>
  <?php endif ?>

  <?php foreach($msgs as $m): ?>
  <div class="card <?=$m['lu']?'':'unread'?>">
    <div class="meta">
      <span class="tag tag-type"><?=htmlspecialchars($labels[$m['type']]??$m['type'],ENT_QUOTES)?></span>
      <span class="tag tag-delai"><?=htmlspecialchars($delais[$m['delai']]??$m['delai'],ENT_QUOTES)?></span>
      <?php if(!$m['lu']): ?><span class="tag tag-unread">Nouveau</span><?php else: ?><span class="tag tag-read">Lu</span><?php endif ?>
    </div>
    <p class="nom"><?=htmlspecialchars($m['nom'],ENT_QUOTES)?></p>
    <p class="contact">Contact : <a href="<?=filter_var($m['contact'],FILTER_VALIDATE_EMAIL)?'mailto:':'tel:'?><?=htmlspecialchars($m['contact'],ENT_QUOTES)?>"><?=htmlspecialchars($m['contact'],ENT_QUOTES)?></a></p>
    <?php if(trim($m['message'])): ?>
    <p class="msg-txt"><?=htmlspecialchars(trim($m['message']),ENT_QUOTES)?></p>
    <?php endif ?>
    <p class="date">Reçu le <?=date('d/m/Y à H:i',strtotime($m['created_at']))?> · IP : <?=htmlspecialchars($m['ip'],ENT_QUOTES)?></p>
    <div class="actions">
      <?php if(!$m['lu']): ?>
      <form method="post" style="display:inline">
        <input type="hidden" name="t" value="<?=csrf()?>">
        <button name="mark" value="<?=(int)$m['id']?>">✓ Marquer comme lu</button>
      </form>
      <?php endif ?>
      <form method="post" style="display:inline">
        <input type="hidden" name="t" value="<?=csrf()?>">
        <button name="del" value="<?=(int)$m['id']?>" class="d"
                onclick="return confirm('Supprimer ce message ?')">Supprimer</button>
      </form>
      <a href="mailto:<?=htmlspecialchars($m['contact'],ENT_QUOTES)?>" class="b" style="text-decoration:none">Répondre par e-mail</a>
    </div>
  </div>
  <?php endforeach ?>
</main>
</body></html>
