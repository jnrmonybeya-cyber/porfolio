CREATE DATABASE IF NOT EXISTS portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio;

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-- Informations générales, photo et CV (k = clé, fr/en = valeurs)
CREATE TABLE IF NOT EXISTS settings (
  k VARCHAR(60) PRIMARY KEY,
  v_fr TEXT, v_en TEXT
);
CREATE TABLE IF NOT EXISTS projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title_fr VARCHAR(160) NOT NULL, title_en VARCHAR(160),
  sub_fr VARCHAR(160), sub_en VARCHAR(160),
  desc_fr TEXT, desc_en TEXT,
  bullets_fr TEXT, bullets_en TEXT,
  tags VARCHAR(255), url VARCHAR(255), repo VARCHAR(255), image VARCHAR(120),
  sort INT DEFAULT 0, visible TINYINT(1) DEFAULT 1,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS skills (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cat_fr VARCHAR(80) NOT NULL, cat_en VARCHAR(80),
  name VARCHAR(80) NOT NULL, sort INT DEFAULT 0
);
CREATE TABLE IF NOT EXISTS education (
  id INT AUTO_INCREMENT PRIMARY KEY,
  period VARCHAR(40), title_fr VARCHAR(200) NOT NULL, title_en VARCHAR(200),
  place_fr VARCHAR(200), place_en VARCHAR(200), sort INT DEFAULT 0
);
CREATE TABLE IF NOT EXISTS messages (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  type       VARCHAR(60)  NOT NULL,
  delai      VARCHAR(60)  NOT NULL,
  nom        VARCHAR(120) NOT NULL,
  contact    VARCHAR(200) NOT NULL,
  message    TEXT,
  ip         VARCHAR(45),
  lu         TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO settings (k,v_fr,v_en) VALUES
('first_name','Mony-Beya',NULL),('last_name','Ben Mobebi Junior',NULL),
('roles','Développeur web|Futur ingénieur logiciel|Passionné de mobile','Web developer|Future software engineer|Mobile enthusiast'),
('intro','Étudiant en 3e année de génie logiciel à Ouagadougou. Je conçois des applications web et je cherche un stage pour valider ma licence.','Third-year software engineering student in Ouagadougou. I build web applications and I''m looking for an internship to complete my degree.'),
('about','Je suis en 3e année de licence en ingénierie des travaux, option génie logiciel, à l''Université Aube Nouvelle. J''aime programmer pour le web et le mobile, je travaille bien en équipe, je suis ponctuel et déterminé. Je joue aussi au basketball, qui m''a appris à jouer pour le collectif.','I''m in the third year of a degree in engineering works, software engineering track, at Université Aube Nouvelle. I love programming for the web and mobile, I work well in a team, and I''m punctual and determined. I also play basketball, which taught me to play for the group.'),
('available','Disponible pour un stage en développement web ou mobile.','Available for a web or mobile development internship.'),
('email','jnrmonybeya@gmail.com',NULL),('phone','+226 52 94 56 20',NULL),
('linkedin','https://www.linkedin.com/in/junior-mony-beya-30172b438/',NULL),
('github','https://github.com/jnrmonybeya-cyber/',NULL),
('stat_tables','30',NULL),('stat_langs','8',NULL),('stat_spoken','3',NULL),
('photo','',NULL),('cv','cv-mony-beya.pdf',NULL);

INSERT INTO projects (title_fr,title_en,sub_fr,sub_en,desc_fr,desc_en,bullets_fr,bullets_en,tags,sort) VALUES
('Plateforme institutionnelle, secteur énergie','Institutional platform, energy sector','Freelance, 2026','Freelance, 2026',
 'Site public et back-office d''administration pour une société d''électricité. Détails limités, sans données du client.','Public website and admin back-office for an electricity company. Limited details, no client data.',
 '22 pages publiques, 24 modules d''administration, 3 niveaux de rôles\nCarte interactive et tableaux de bord\nSécurité : CSRF, requêtes préparées, hachage, limitation de débit',
 '22 public pages, 24 admin modules, 3 role levels\nInteractive map and dashboards\nSecurity: CSRF, prepared queries, hashing, rate limiting','PHP 8,MySQL,JavaScript,Leaflet,Chart.js',1),
('Fasso-Immo','Fasso-Immo','Fin de 2e année, projet universitaire','End of 2nd year, university project','Application web de gestion d''une agence immobilière en architecture MVC.','Real estate agency management web app on an MVC architecture.','','','PHP,MVC,MySQL',2),
('BelChicken','BelChicken','Projet web','Web project','Site vitrine et e-commerce pour un fast-food : menu dynamique, panier, réservation en ligne et espace administrateur.','Showcase and e-commerce site for a fast-food: dynamic menu, cart, online booking and admin area.','','','HTML5,CSS3,JavaScript,PHP 8,MySQL,Bootstrap 5',3),
('Afroquain','Afroquain','Projet personnel','Personal project','Site de recettes de cuisine réalisé en PHP.','Recipe website written in PHP.','','','PHP,HTML,CSS',4);

INSERT INTO skills (cat_fr,cat_en,name,sort) VALUES
('Langages','Languages','PHP',1),('Langages','Languages','JavaScript',1),('Langages','Languages','Java',1),('Langages','Languages','Python',1),('Langages','Languages','C',1),('Langages','Languages','C++',1),('Langages','Languages','HTML',1),('Langages','Languages','CSS',1),
('Framework et base de données','Framework and database','Laravel',2),('Framework et base de données','Framework and database','MySQL',2),
('Outils','Tools','VS Code',3),('Outils','Tools','Git',3),('Outils','Tools','GitHub',3),('Outils','Tools','Ubuntu',3),('Outils','Tools','WampServer',3),('Outils','Tools','Claude Code',3),
('Langues','Spoken languages','Français (excellent)',4),('Langues','Spoken languages','Anglais (intermédiaire)',4),('Langues','Spoken languages','Sango (maternelle)',4);

INSERT INTO education (period,title_fr,title_en,place_fr,place_en,sort) VALUES
('En cours','Licence 3, ingénierie des travaux, option génie logiciel','Degree, year 3: engineering works, software engineering','Université Aube Nouvelle, Ouagadougou','Université Aube Nouvelle, Ouagadougou',1),
('2023 – 2024','Baccalauréat français général','French general baccalaureate','Mathématiques, Physique, SVT. Lycée français Charles de Gaulle, Bangui','Maths, Physics, Life sciences. Lycée français Charles de Gaulle, Bangui',2),
('2020 – 2021','Brevet des collèges','Middle school diploma (Brevet)','École privée catholique Saint-Charles, Bangui','École privée catholique Saint-Charles, Bangui',3);
