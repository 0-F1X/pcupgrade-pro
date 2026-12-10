-- À exécuter UNE SEULE FOIS si votre base existe déjà (importée avec l'ancienne version).
-- phpMyAdmin > base pcupgrade_pro > onglet SQL > coller > Exécuter.

CREATE TABLE IF NOT EXISTS login_attempts (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ip VARCHAR(45) NOT NULL,
  attempted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_ip_time (ip, attempted_at)
);

ALTER TABLE produits ADD INDEX idx_visible_created (visible, created_at);
