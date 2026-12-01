CREATE DATABASE IF NOT EXISTS pcupgrade_pro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pcupgrade_pro;

CREATE TABLE admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(120) NOT NULL UNIQUE
);

CREATE TABLE produits (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  categorie_id INT UNSIGNED NULL,
  nom VARCHAR(190) NOT NULL,
  description TEXT NULL,
  prix DECIMAL(14,0) NULL,
  image VARCHAR(255) NULL,
  visible TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_produits_categories FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL
);

INSERT INTO categories (nom) VALUES
('Ordinateurs de bureau'),
('Ordinateurs portables'),
('Matériels informatiques'),
('Tables de bureau');

-- Créer le premier administrateur avec un hash généré par PHP :
-- php -r "echo password_hash('VOTRE_MOT_DE_PASSE', PASSWORD_DEFAULT), PHP_EOL;"
-- Puis exécuter (remplacer le hash) :
-- INSERT INTO admins(nom,email,password) VALUES ('Administrateur','admin@pcupgradepro.mg','COLLER_LE_HASH_ICI');
