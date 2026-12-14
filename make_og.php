<?php
/**
 * Génère assets/og-image.jpg (1200×630) et assets/photo-opt.jpg (400px)
 * Exécuter une seule fois : http://localhost/portfolio/make_og.php
 */

/* ── 1. Photo de profil optimisée 400px ── */
$src='assets/photo.jpg';
if(file_exists($src)){
  [$w,$h,$type]=getimagesize($src);
  $orig=match($type){
    IMAGETYPE_JPEG=>imagecreatefromjpeg($src),
    IMAGETYPE_PNG =>imagecreatefrompng($src),
    IMAGETYPE_WEBP=>imagecreatefromwebp($src),
    default=>null
  };
  if($orig){
    $nw=400; $nh=intval($h*$nw/$w);
    $out=imagecreatetruecolor($nw,$nh);
    imagecopyresampled($out,$orig,0,0,0,0,$nw,$nh,$w,$h);
    imagejpeg($out,'assets/photo-opt.jpg',82);
    imagedestroy($orig); imagedestroy($out);
    echo "<p>✅ photo-opt.jpg créée ({$nw}×{$nh}px)</p>";
  }
}

/* ── 2. Image OpenGraph 1200×630 ── */
$og=imagecreatetruecolor(1200,630);

// Fond dégradé bleu → bleu foncé
for($y=0;$y<630;$y++){
  $r=intval(26+(13-26)*$y/630);
  $g=intval(86+(68-86)*$y/630);
  $b=intval(219+(184-219)*$y/630);
  $col=imagecolorallocate($og,$r,$g,$b);
  imageline($og,0,$y,1200,$y,$col);
}

// Cercle déco haut-droite
$deco=imagecolorallocatealpha($og,255,255,255,110);
imagefilledellipse($og,1050,100,400,400,$deco);

// Rectangle blanc bas-gauche
$white=imagecolorallocate($og,255,255,255);
$blue_light=imagecolorallocate($og,147,197,253); // sky2

// Nom
$font=5; // police GD interne (pas de TTF nécessaire)
$line1='Mony-Beya Ben Mobebi Junior';
$line2='Developpeur web PHP/Laravel';
$line3='Stage | Ouagadougou, Burkina Faso';
$tag ='github.com/jnrmonybeya-cyber';

imagestring($og,$font,80,200,$line1,$white);
imagestring($og,$font,80,260,$line2,$white);
imagestring($og,$font,80,310,$line3,$white);

// Séparateur
$sep=imagecolorallocate($og,147,197,253);
imageline($og,80,350,500,350,$sep);

imagestring($og,3,80,370,$tag,$sep);

// Logo MBJ en bas à gauche
$box_col=imagecolorallocatealpha($og,255,255,255,20);
imagefilledrectangle($og,80,500,180,580,$box_col);
imagestring($og,$font,100,525,'MBJ',$white);

imagejpeg($og,'assets/og-image.jpg',88);
imagedestroy($og);
echo "<p>✅ og-image.jpg créée (1200×630px)</p>";
echo '<p><a href="index.php">→ Retour au site</a></p>';
