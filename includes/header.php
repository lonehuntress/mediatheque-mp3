<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

$r = racine();
$titrePage = $titrePage ?? 'Médiathèque IPNET';
$flash = lireFlash();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titrePage) ?> - Médiathèque IPNET</title>
    <link rel="stylesheet" href="<?= e($r) ?>css/style.css">
</head>
<body>
<header class="entete">
    <div class="conteneur entete-contenu">
        <a class="logo" href="<?= e($r) ?>index.php">Médiathèque IPNET</a>
        <nav>
            <a href="<?= e($r) ?>index.php">Accueil</a>
            <a href="<?= e($r) ?>catalogue.php">Catalogue</a>
            <?php if (estConnecte()): ?>
                <a href="<?= e($r) ?>admin/livres.php">Gestion des livres</a>
                <a href="<?= e($r) ?>admin/categories.php">Catégories</a>
                <a href="<?= e($r) ?>logout.php">Déconnexion (<?= e($_SESSION['utilisateur']) ?>)</a>
            <?php else: ?>
                <a href="<?= e($r) ?>login.php">Connexion</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="conteneur">
<?php if ($flash !== null): ?>
    <p class="message message-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></p>
<?php endif; ?>
