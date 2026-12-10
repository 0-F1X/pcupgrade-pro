# PCUPGRADE PRO — site vitrine PHP / MySQL

Site catalogue pour matériel informatique et mobilier de bureau, avec espace d'administration.

## Fonctionnalités
- **Visiteurs** : accueil, catalogue avec filtre par catégorie, recherche et pagination, fiche produit (produits similaires), contact.
- Prix en Ariary (prix vide = « Nous contacter »), bouton WhatsApp avec message prérempli.
- **Administration** (`/admin/`) : produits (ajout, modification, suppression, photo, visibilité), catégories, changement de mot de passe.

## Sécurité intégrée
Requêtes préparées, échappement systématique, jetons CSRF sur tous les formulaires (suppression en POST),
limitation des essais de connexion, session sécurisée (HttpOnly, SameSite), contrôle strict des images envoyées,
aucun script exécutable dans `uploads/`.

## Installation locale (XAMPP)
1. Copier le dossier `pcupgrade-pro` dans `C:\xampp\htdocs\`.
2. Démarrer Apache et MySQL dans XAMPP, puis importer `database.sql` dans phpMyAdmin.
   *(Base déjà créée avec l'ancienne version ? Exécutez seulement `database-update.sql`.)*
3. Copier `config/config.example.php` en `config/config.php`, puis le modifier : base de données, numéro WhatsApp, e-mail, adresse.
4. Ouvrir `http://localhost/pcupgrade-pro/admin/` : s'il n'y a pas encore d'administrateur, un lien mène à la création du compte.
5. **Supprimer ensuite le fichier `admin/setup.php`.**

## Mise en ligne
- Dans `config/config.php` : `APP_DEBUG` à `false`, vrais identifiants MySQL, numéro WhatsApp officiel (format international, sans `+`).
- Activer HTTPS (le cookie de session devient alors « secure » automatiquement).
- Vérifier les droits d'écriture de `uploads/produits/`.
- Sauvegarder régulièrement la base de données et le dossier `uploads/produits/`.

## Structure
```
admin/        espace d'administration
assets/       css et js
config/       config.example.php (modèle) — config.php est ignoré par Git
includes/     en-têtes, pieds de page, cartes produit, carrousel
uploads/      photos des produits (non versionnées)
```
