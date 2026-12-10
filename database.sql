CREATE DATABASE IF NOT EXISTS pcupgrade_pro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pcupgrade_pro;

CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(120) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS produits (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  categorie_id INT UNSIGNED NULL,
  nom VARCHAR(190) NOT NULL,
  description TEXT NULL,
  prix DECIMAL(14,0) NULL,
  image VARCHAR(255) NULL,
  visible TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_visible_created (visible, created_at),
  CONSTRAINT fk_produits_categories FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Limitation des essais de connexion (5 échecs / 15 minutes par adresse IP)
CREATE TABLE IF NOT EXISTS login_attempts (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ip VARCHAR(45) NOT NULL,
  attempted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_ip_time (ip, attempted_at)
);

INSERT IGNORE INTO categories (nom) VALUES
('Ordinateurs de bureau'),
('Ordinateurs portables'),
('Matériels informatiques'),
('Tables de bureau');

-- Le compte administrateur se crée depuis le navigateur : /admin/setup.php
