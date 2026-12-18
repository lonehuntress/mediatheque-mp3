<?php
declare(strict_types=1);

/**
 * Fonctions utilitaires et accès aux données.
 * TOUTES les requêtes SQL de l'application sont ici (aucun SQL dans les vues).
 */

/* ------------------------------------------------------------------
 * Utilitaires généraux
 * ------------------------------------------------------------------ */

/** Retourne l'instance PDO unique. */
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $pdo = require __DIR__ . '/../config/database.php';
    }
    return $pdo;
}

/** Échappe une valeur pour l'affichage HTML. */
function e(mixed $valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Préfixe relatif vers la racine du site ('' ou '../' dans admin/). */
function racine(): string
{
    return basename(dirname($_SERVER['SCRIPT_FILENAME'])) === 'admin' ? '../' : '';
}

/** Redirection HTTP puis arrêt du script. */
function rediriger(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/** Longueur d'une chaîne UTF-8 (fonctionne même sans l'extension mbstring). */
function longueur(string $texte): int
{
    return function_exists('mb_strlen') ? mb_strlen($texte) : (int) preg_match_all('/./us', $texte);
}

/** Tronque une chaîne UTF-8 à $max caractères. */
function tronquer(string $texte, int $max): string
{
    if (longueur($texte) <= $max) {
        return $texte;
    }
    if (function_exists('mb_substr')) {
        return mb_substr($texte, 0, $max);
    }
    preg_match('/^.{0,' . $max . '}/us', $texte, $m);
    return $m[0] ?? '';
}

/** Formate un prix en FCFA. */
function formaterPrix(float|string $prix): string
{
    return number_format((float) $prix, 0, ',', ' ') . ' FCFA';
}

/** Message flash (stocké en session, affiché une seule fois). */
function definirFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function lireFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/* ------------------------------------------------------------------
 * Protection CSRF
 * ------------------------------------------------------------------ */

function jetonCsrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function champCsrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e(jetonCsrf()) . '">';
}

function verifierCsrf(): bool
{
    $envoye = $_POST['csrf'] ?? '';
    return is_string($envoye)
        && isset($_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], $envoye);
}

/* ------------------------------------------------------------------
 * Validation
 * ------------------------------------------------------------------ */

/** Lit un entier positif depuis un tableau (GET/POST), ou null. */
function lireEntierPositif(array $source, string $cle): ?int
{
    $v = filter_var($source[$cle] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $v === false ? null : $v;
}

/**
 * Valide les données d'un livre.
 * @return array{0: array<string,string>, 1: array<string,mixed>} [erreurs, données nettoyées]
 */
function validerLivre(array $entree): array
{
    $erreurs = [];

    $titre  = trim((string) ($entree['titre'] ?? ''));
    $auteur = trim((string) ($entree['auteur'] ?? ''));
    $anneeBrute = trim((string) ($entree['annee'] ?? ''));
    $prixBrut   = str_replace(',', '.', trim((string) ($entree['prix'] ?? '')));
    $categorieBrute = $entree['categorie_id'] ?? '';
    $disponible = isset($entree['disponible']) ? 1 : 0;

    if ($titre === '') {
        $erreurs['titre'] = 'Le titre est obligatoire.';
    } elseif (longueur($titre) > 255) {
        $erreurs['titre'] = 'Le titre ne doit pas dépasser 255 caractères.';
    }

    if ($auteur === '') {
        $erreurs['auteur'] = 'L\'auteur est obligatoire.';
    } elseif (longueur($auteur) > 150) {
        $erreurs['auteur'] = 'L\'auteur ne doit pas dépasser 150 caractères.';
    }

    $anneeMax = (int) date('Y') + 1;
    $annee = filter_var($anneeBrute, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1000, 'max_range' => $anneeMax]]);
    if ($anneeBrute === '') {
        $erreurs['annee'] = 'L\'année est obligatoire.';
    } elseif ($annee === false) {
        $erreurs['annee'] = "L'année doit être un entier compris entre 1000 et {$anneeMax}.";
    }

    $prix = filter_var($prixBrut, FILTER_VALIDATE_FLOAT);
    if ($prixBrut === '') {
        $erreurs['prix'] = 'Le prix est obligatoire.';
    } elseif ($prix === false || $prix < 0 || $prix > 999999.99) {
        $erreurs['prix'] = 'Le prix doit être un nombre compris entre 0 et 999999,99.';
    }

    $categorieId = filter_var($categorieBrute, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($categorieId === false) {
        $erreurs['categorie_id'] = 'Veuillez choisir une catégorie.';
    } elseif (!categorieExisteParId($categorieId)) {
        $erreurs['categorie_id'] = 'La catégorie choisie n\'existe pas.';
    }

    $donnees = [
        'titre'        => $titre,
        'auteur'       => $auteur,
        'annee'        => $annee === false ? 0 : $annee,
        'categorie_id' => $categorieId === false ? null : $categorieId,
        'prix'         => $prix === false ? 0.0 : round((float) $prix, 2),
        'disponible'   => $disponible,
    ];

    return [$erreurs, $donnees];
}

/* ------------------------------------------------------------------
 * Accès aux données : catégories
 * ------------------------------------------------------------------ */

function getCategories(): array
{
    $stmt = db()->prepare('SELECT id, nom FROM categories ORDER BY nom ASC');
    $stmt->execute();
    return $stmt->fetchAll();
}

/** Catégories avec leur nombre de livres (page d'accueil). */
function getCategoriesAvecCompte(): array
{
    $stmt = db()->prepare(
        'SELECT c.id, c.nom, COUNT(l.id) AS nb_livres
         FROM categories c
         LEFT JOIN livres l ON l.categorie_id = c.id
         GROUP BY c.id, c.nom
         ORDER BY c.nom ASC'
    );
    $stmt->execute();
    return $stmt->fetchAll();
}

function getCategorie(int $id): ?array
{
    $stmt = db()->prepare('SELECT id, nom FROM categories WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $ligne = $stmt->fetch();
    return $ligne === false ? null : $ligne;
}

function categorieExisteParId(int $id): bool
{
    return getCategorie($id) !== null;
}

function categorieExisteParNom(string $nom): bool
{
    $stmt = db()->prepare('SELECT COUNT(*) FROM categories WHERE nom = :nom');
    $stmt->execute([':nom' => $nom]);
    return (int) $stmt->fetchColumn() > 0;
}

function ajouterCategorie(string $nom): int
{
    $stmt = db()->prepare('INSERT INTO categories (nom) VALUES (:nom)');
    $stmt->execute([':nom' => $nom]);
    return (int) db()->lastInsertId();
}

/* ------------------------------------------------------------------
 * Accès aux données : livres
 * ------------------------------------------------------------------ */

function getDerniersLivres(int $limite = 6): array
{
    $stmt = db()->prepare(
        'SELECT l.id, l.titre, l.auteur, l.annee, l.prix, l.disponible, c.nom AS categorie
         FROM livres l
         LEFT JOIN categories c ON c.id = l.categorie_id
         ORDER BY l.id DESC
         LIMIT :limite'
    );
    $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

/** Échappe les jokers LIKE (% et _) saisis par l'utilisateur. */
function echapperLike(string $texte): string
{
    return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $texte);
}

/** Recherche par titre/auteur et/ou filtre par catégorie. */
function rechercherLivres(string $terme = '', ?int $categorieId = null): array
{
    $sql = 'SELECT l.id, l.titre, l.auteur, l.annee, l.prix, l.disponible, c.nom AS categorie
            FROM livres l
            LEFT JOIN categories c ON c.id = l.categorie_id
            WHERE 1 = 1';
    $params = [];

    if ($terme !== '') {
        $sql .= ' AND (l.titre LIKE :terme_titre OR l.auteur LIKE :terme_auteur)';
        $motif = '%' . echapperLike($terme) . '%';
        $params[':terme_titre']  = $motif;
        $params[':terme_auteur'] = $motif;
    }
    if ($categorieId !== null) {
        $sql .= ' AND l.categorie_id = :categorie';
        $params[':categorie'] = $categorieId;
    }
    $sql .= ' ORDER BY l.titre ASC';

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getLivre(int $id): ?array
{
    $stmt = db()->prepare(
        'SELECT l.id, l.titre, l.auteur, l.annee, l.categorie_id, l.prix, l.disponible, c.nom AS categorie
         FROM livres l
         LEFT JOIN categories c ON c.id = l.categorie_id
         WHERE l.id = :id'
    );
    $stmt->execute([':id' => $id]);
    $ligne = $stmt->fetch();
    return $ligne === false ? null : $ligne;
}

function ajouterLivre(array $d): int
{
    $stmt = db()->prepare(
        'INSERT INTO livres (titre, auteur, annee, categorie_id, prix, disponible)
         VALUES (:titre, :auteur, :annee, :categorie_id, :prix, :disponible)'
    );
    $stmt->execute([
        ':titre'        => $d['titre'],
        ':auteur'       => $d['auteur'],
        ':annee'        => $d['annee'],
        ':categorie_id' => $d['categorie_id'],
        ':prix'         => $d['prix'],
        ':disponible'   => $d['disponible'],
    ]);
    return (int) db()->lastInsertId();
}

function modifierLivre(int $id, array $d): void
{
    $stmt = db()->prepare(
        'UPDATE livres
         SET titre = :titre, auteur = :auteur, annee = :annee,
             categorie_id = :categorie_id, prix = :prix, disponible = :disponible
         WHERE id = :id'
    );
    $stmt->execute([
        ':titre'        => $d['titre'],
        ':auteur'       => $d['auteur'],
        ':annee'        => $d['annee'],
        ':categorie_id' => $d['categorie_id'],
        ':prix'         => $d['prix'],
        ':disponible'   => $d['disponible'],
        ':id'           => $id,
    ]);
}

function supprimerLivre(int $id): bool
{
    $stmt = db()->prepare('DELETE FROM livres WHERE id = :id');
    $stmt->execute([':id' => $id]);
    return $stmt->rowCount() > 0;
}

/* ------------------------------------------------------------------
 * Accès aux données : utilisateurs
 * ------------------------------------------------------------------ */

function getUtilisateurParLogin(string $login): ?array
{
    $stmt = db()->prepare('SELECT id, login, mot_de_passe, role FROM utilisateurs WHERE login = :login');
    $stmt->execute([':login' => $login]);
    $ligne = $stmt->fetch();
    return $ligne === false ? null : $ligne;
}
