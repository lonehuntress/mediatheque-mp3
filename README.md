# Médiathèque IPNET : catalogue dynamique (TP 3 - IT 231)

Application web en PHP 8 et MySQL (PDO) permettant de consulter un catalogue de livres
et, pour le bibliothécaire connecté, de gérer ce catalogue (CRUD complet).

- UE : IT 231 - Développement Web I
- Chargé du cours : M. EDOU
- Année académique : 2026 - 2027
- Auteur : WARE Larouh Joo le Houppier

## 1. Prérequis

- PHP 8.0 ou supérieur, avec les extensions `pdo` et `pdo_mysql`
- MySQL 8 (ou MariaDB 10+)
- Un serveur web (Apache via XAMPP/WAMP/Laragon) ou le serveur intégré de PHP
- Un navigateur récent

## 2. Procédure d'import de la base de données

1. Démarrer MySQL (ou MariaDB).
2. Importer le script fourni, qui crée la base `mediatheque`, les tables et les données de test :

   ```bash
   mysql -u root -p < sql/mediatheque.sql
   ```

   Avec phpMyAdmin : onglet **Importer**, choisir `sql/mediatheque.sql`, puis **Exécuter**.
3. Vérifier les paramètres de connexion dans `config/database.php`
   (par défaut : hôte `localhost`, utilisateur `root`, mot de passe vide, base `mediatheque`).
4. Lancer l'application :
   - avec XAMPP/WAMP : copier le dossier `mediatheque-mp2` dans `htdocs` (ou `www`),
     puis ouvrir `http://localhost/mediatheque-mp2/` ;
   - ou avec le serveur intégré de PHP, depuis le dossier du projet :

     ```bash
     php -S localhost:8000
     ```

     puis ouvrir `http://localhost:8000/`.

> Le script peut être réexécuté : il supprime et recrée les tables.

## 3. Identifiants administrateur de test

| Champ        | Valeur       |
|--------------|--------------|
| Login        | `admin`      |
| Mot de passe | `Admin@2026` |

Le mot de passe est stocké sous forme de hash bcrypt (`password_hash`).
Page de connexion : `login.php`.

## 4. Liste des fonctionnalités

**Partie publique**
- `index.php` : accueil avec les catégories (et leur nombre de livres) et les derniers livres ajoutés.
- `catalogue.php` : liste des livres, recherche par titre ou auteur et filtre par catégorie (méthode GET).
- `detail.php?id=X` : fiche détaillée d'un livre.
- Cookie `derniere_categorie` (7 jours) : la dernière catégorie consultée est mémorisée ;
  l'accueil affiche alors un lien rapide vers cette catégorie.

**Authentification**
- `login.php` : connexion avec vérification par `password_verify()`, session `$_SESSION['utilisateur']`.
- `logout.php` : destruction de la session.
- Toutes les pages `admin/` sont protégées : redirection vers `login.php` si non connecté.

**Espace administrateur**
- `admin/livres.php` : tableau de tous les livres avec actions Modifier / Supprimer.
- `admin/livre_ajouter.php` : ajout avec validation côté serveur.
- `admin/livre_modifier.php?id=X` : modification avec formulaire pré-rempli.
- `admin/livre_supprimer.php?id=X` : suppression avec page de confirmation (POST).
- `admin/categories.php` : liste et ajout de catégories.

## 5. Sécurité mise en place

- Connexion PDO avec `PDO::ERRMODE_EXCEPTION` et requêtes préparées natives (`ATTR_EMULATE_PREPARES = false`).
- Toutes les requêtes SQL passent par `prepare()` / `execute()`.
- Validation des entrées : `trim()`, `filter_var()`, contrôle des types, bornes et champs obligatoires.
- Échappement de toutes les sorties avec `htmlspecialchars()` (fonction `e()`).
- Mots de passe hashés avec `password_hash()` et vérifiés avec `password_verify()`.
- Régénération de l'identifiant de session à la connexion (`session_regenerate_id`).
- Protection CSRF par jeton sur tous les formulaires POST.
- Message de connexion identique que le login existe ou non.
- Messages d'erreur génériques pour l'utilisateur ; détails techniques écrits dans le journal du serveur.

## 6. Structure du projet

```text
mediatheque-mp2/
├── config/
│   └── database.php        # retourne l'instance PDO
├── sql/
│   └── mediatheque.sql     # création des tables + données de test
├── includes/
│   ├── header.php
│   ├── footer.php
│   ├── auth.php            # estConnecte(), exigerConnexion()
│   └── fonctions.php       # utilitaires + toutes les requêtes SQL
├── admin/
│   ├── livres.php
│   ├── livre_ajouter.php
│   ├── livre_modifier.php
│   ├── livre_supprimer.php
│   └── categories.php
├── css/
│   └── style.css
├── index.php
├── catalogue.php
├── detail.php
├── login.php
├── logout.php
└── README.md
```

Aucune requête SQL n'est écrite dans les fichiers de vue : elles sont toutes regroupées
dans `includes/fonctions.php`.
