<?php
require 'config.php';
$pdo = db();

// Ajout des nouvelles colonnes si elles n'existent pas
$cols = array_column($pdo->query('SHOW COLUMNS FROM projects')->fetchAll(), 'Field');
$add = [];
foreach (['problem_fr','problem_en','solution_fr','solution_en','result_fr','result_en','role_fr','role_en'] as $c) {
    if (!in_array($c, $cols)) $add[] = "ADD COLUMN `$c` TEXT";
}
if ($add) {
    $pdo->exec('ALTER TABLE projects ' . implode(', ', $add));
    echo "<p>✅ Colonnes ajoutées : " . implode(', ', array_map(fn($a)=>trim(str_replace(['ADD COLUMN','`'],'',$a)),$add)) . "</p>";
} else {
    echo "<p>ℹ️ Colonnes déjà présentes.</p>";
}

// Migration bullets → problem si problem vide
$rows = $pdo->query('SELECT id, bullets_fr, bullets_en, problem_fr FROM projects')->fetchAll();
$migrated = 0;
foreach ($rows as $r) {
    if (empty($r['problem_fr']) && !empty($r['bullets_fr'])) {
        $pdo->prepare('UPDATE projects SET problem_fr=?, problem_en=? WHERE id=?')
            ->execute([$r['bullets_fr'], $r['bullets_en'], $r['id']]);
        $migrated++;
    }
}
echo "<p>✅ $migrated projet(s) migré(s) depuis bullets.</p>";

// Mise à jour des 4 projets avec contenu structuré
$projects = [
    1 => [
        'problem_fr'  => "Une société d'électricité avait besoin d'une présence web professionnelle et d'un back-office pour gérer ses contenus et ses clients, sans outil existant adapté.",
        'problem_en'  => "An electricity company needed a professional web presence and a back-office to manage content and customers, with no existing suitable tool.",
        'solution_fr' => "J'ai conçu et développé un site public (22 pages) et un espace d'administration complet (24 modules, 3 niveaux de rôles) en PHP 8 / MySQL, avec carte interactive Leaflet et tableaux de bord Chart.js.",
        'solution_en' => "I designed and built a public website (22 pages) and a full admin panel (24 modules, 3 role levels) in PHP 8 / MySQL, with an interactive Leaflet map and Chart.js dashboards.",
        'result_fr'   => "Livraison complète d'une plateforme sécurisée (CSRF, requêtes préparées, limitation de débit, hachage). Plus de 30 tables MySQL. Déployée et opérationnelle.",
        'result_en'   => "Full delivery of a secured platform (CSRF, prepared queries, rate limiting, hashing). Over 30 MySQL tables. Deployed and operational.",
        'role_fr'     => "Développeur seul — conception de la base de données, développement front et back, déploiement.",
        'role_en'     => "Solo developer — database design, front-end and back-end development, deployment.",
    ],
    2 => [
        'problem_fr'  => "Projet universitaire de fin de 2e année : modéliser et implémenter une application de gestion d'agence immobilière en respectant l'architecture MVC.",
        'problem_en'  => "End-of-2nd-year university project: model and implement a real estate agency management app following MVC architecture.",
        'solution_fr' => "Application PHP sans framework avec séparation stricte Modèle / Vue / Contrôleur, gestion des biens, des clients et des contrats, interface d'administration.",
        'solution_en' => "PHP application without a framework with strict Model / View / Controller separation, managing properties, clients and contracts, with an admin interface.",
        'result_fr'   => "Projet validé avec mention. Architecture propre, code maintenable, documentation fournie.",
        'result_en'   => "Project validated with distinction. Clean architecture, maintainable code, documentation provided.",
        'role_fr'     => "Développeur seul — analyse, conception UML, développement complet.",
        'role_en'     => "Solo developer — analysis, UML design, full development.",
    ],
    3 => [
        'problem_fr'  => "Un fast-food souhaitait une présence en ligne pour présenter son menu, permettre les réservations et gérer les commandes sans passer par une plateforme tierce.",
        'problem_en'  => "A fast-food restaurant wanted an online presence to display its menu, accept bookings and manage orders without relying on a third-party platform.",
        'solution_fr' => "Site vitrine et e-commerce : menu dynamique administrable, panier JavaScript, formulaire de réservation en ligne, espace admin complet.",
        'solution_en' => "Showcase and e-commerce site: administrable dynamic menu, JavaScript cart, online booking form, full admin panel.",
        'result_fr'   => "Site livré et fonctionnel. Interface admin utilisée par le client au quotidien. Responsive, rapide.",
        'result_en'   => "Site delivered and functional. Admin interface used daily by the client. Responsive and fast.",
        'role_fr'     => "Développeur seul — design, intégration HTML/CSS, back-end PHP, base de données.",
        'role_en'     => "Solo developer — design, HTML/CSS integration, PHP back-end, database.",
    ],
    4 => [
        'problem_fr'  => "Projet personnel pour pratiquer PHP et MySQL : créer un site de recettes permettant de parcourir, rechercher et afficher des recettes de cuisine africaine.",
        'problem_en'  => "Personal project to practise PHP and MySQL: build a recipe website for browsing, searching and displaying African cuisine recipes.",
        'solution_fr' => "Site en PHP procédural avec base de données MySQL, recherche par mot-clé, catégories et affichage des recettes avec ingrédients et étapes.",
        'solution_en' => "Procedural PHP site with MySQL database, keyword search, categories and recipe display with ingredients and steps.",
        'result_fr'   => "Projet fonctionnel, publié. M'a permis de consolider mes bases en PHP et en gestion de base de données.",
        'result_en'   => "Working project, published. Helped me consolidate my PHP and database management foundations.",
        'role_fr'     => "Développeur seul — idée, conception, développement.",
        'role_en'     => "Solo developer — idea, design, development.",
    ],
];

foreach ($projects as $id => $data) {
    $pdo->prepare('UPDATE projects SET problem_fr=?,problem_en=?,solution_fr=?,solution_en=?,result_fr=?,result_en=?,role_fr=?,role_en=? WHERE id=?')
        ->execute([$data['problem_fr'],$data['problem_en'],$data['solution_fr'],$data['solution_en'],$data['result_fr'],$data['result_en'],$data['role_fr'],$data['role_en'],$id]);
}
echo "<p>✅ 4 projets mis à jour avec Problème / Solution / Résultat / Rôle.</p>";
echo '<p><a href="index.php">→ Voir le site</a> · <a href="admin.php">→ Admin</a></p>';
