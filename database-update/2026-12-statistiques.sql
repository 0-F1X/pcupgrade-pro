-- Suivi des demandes (WhatsApp / e-mail) pour la page Statistiques de l'admin.
-- Facultatif : la table est aussi créée automatiquement au premier clic suivi.
CREATE TABLE IF NOT EXISTS contact_events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  canal VARCHAR(10) NOT NULL,
  type VARCHAR(12) NOT NULL,
  produit_id INT NULL,
  source VARCHAR(12) NOT NULL DEFAULT 'bouton',
  page VARCHAR(120) NOT NULL DEFAULT '',
  created_at DATETIME NOT NULL,
  INDEX idx_events_date (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
