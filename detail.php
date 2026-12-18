<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$id = lireEntierPositif($_GET, 'id');
$livre = $id !== null ? getLivre($id) : null;

if ($livre === null) {
    http_response_code(404);
    $titrePage = 'Livre introuvable';
    require __DIR__ . '/includes/header.php';
    echo '<h1>Livre introuvable</h1><p>Le livre demandé n\'existe pas.</p>';
    echo '<p><a href="catalogue.php">Retour au catalogue</a></p>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$titrePage = $livre['titre'];
require __DIR__ . '/includes/header.php';
?>
<h1><?= e($livre['titre']) ?></h1>

<table class="fiche">
    <tr><th>Auteur</th><td><?= e($livre['auteur']) ?></td></tr>
    <tr><th>Année de publication</th><td><?= e($livre['annee']) ?></td></tr>
    <tr><th>Catégorie</th><td><?= e($livre['categorie'] ?? 'Sans catégorie') ?></td></tr>
    <tr><th>Prix</th><td><?= e(formaterPrix($livre['prix'])) ?></td></tr>
    <tr><th>Disponibilité</th><td><?= (int) $livre['disponible'] === 1 ? 'Disponible' : 'Indisponible' ?></td></tr>
</table>

<p>
    <a href="catalogue.php">Retour au catalogue</a>
    <?php if ($livre['categorie_id'] !== null): ?>
        | <a href="catalogue.php?categorie=<?= e($livre['categorie_id']) ?>">Voir la catégorie « <?= e($livre['categorie']) ?> »</a>
    <?php endif; ?>
</p>
<?php require __DIR__ . '/includes/footer.php'; ?>
