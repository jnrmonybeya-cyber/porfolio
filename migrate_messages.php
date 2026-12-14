<?php
require 'config.php';
db()->exec("CREATE TABLE IF NOT EXISTS messages (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  type       VARCHAR(60)  NOT NULL,
  delai      VARCHAR(60)  NOT NULL,
  nom        VARCHAR(120) NOT NULL,
  contact    VARCHAR(200) NOT NULL,
  message    TEXT,
  ip         VARCHAR(45),
  lu         TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
echo '<p style="font:16px sans-serif;color:green;padding:30px">✅ Table <b>messages</b> créée (ou déjà présente). <a href="index.php">Retour au site</a> · <a href="admin.php">Admin</a></p>';
