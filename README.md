# PCUPGRADE PRO — site vitrine PHP / MySQL

## Contenu
- Espace visiteur : accueil, catalogue filtrable par catégorie, fiche produit, contact.
- Prix affichés en Ariary (prix vide = « Nous contacter »).
- Bouton WhatsApp avec message prérempli sur chaque produit.
- Espace admin simple : connexion, ajout, modification, suppression et visibilité des produits.
- Design clair avec accents rouge/noir.

## Installation locale
1. Copier le dossier `pcupgrade-pro` dans le répertoire web de XAMPP/WAMP ou sur l'hébergement.
2. Créer la base en important `database.sql` dans phpMyAdmin.
3. Modifier `config/config.php` : hôte, nom de base, utilisateur, mot de passe et numéro WhatsApp.
4. Créer le hash du mot de passe admin dans un terminal :
   `php -r "echo password_hash('VOTRE_MOT_DE_PASSE', PASSWORD_DEFAULT), PHP_EOL;"`
5. Dans phpMyAdmin, exécuter :
   `INSERT INTO admins(nom,email,password) VALUES ('Administrateur','votre-email','COLLER_LE_HASH_ICI');`
6. Ouvrir `/pcupgrade-pro/` pour le site et `/pcupgrade-pro/admin/` pour l'administration.

## Avant la mise en ligne
- Remplacer le numéro WhatsApp dans `config/config.php` par le numéro officiel au format international, sans `+`.
- Ajouter le vrai logo, les photos et les coordonnées exactes.
- Utiliser HTTPS et un mot de passe administrateur robuste.
- Vérifier les droits d'écriture du dossier `uploads/produits/`.
- Supprimer tout fichier de test et effectuer une sauvegarde de la base.

## Personnalisation
Les catégories initiales sont modifiables dans la table `categories`. Les photos produits se téléversent depuis l'administration.
