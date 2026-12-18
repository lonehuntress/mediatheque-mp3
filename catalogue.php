<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

// Paramètres GET (nettoyés)
$terme = trim((string) ($_GET['q'] ?? ''));
$terme = tronquer($terme, 100);
$categorieId = lireEntierPositif($_GET, 'categorie');
$categories = getCategories();

// Si la catégorie demandée n'existe pas, on ignore le filtre
$categorieCourante = $categorieId !== null ? getCategorie($categorieId) : null;
if ($categorieCourante === null) {
    $categorieId = null;
}

// Cookie : mémoriser la dernière catégorie consultée pendant 7 jours
// (doit être envoyé avant toute sortie HTML)
if ($categorieCourante !== null) {
    setcookie('derniere_categorie', (string) $categorieCourante['id'], [
        'expires'  => time() + 7 * 24 * 3600,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

$livres = rechercherLivres($terme, $categorieId);

$titrePage = 'Catalogue';
require __DIR__ . '/includes/header.php';
?>
<h1>Catalogue des livres</h1>

<form method="get" action="catalogue.php" class="formulaire-recherche">
    <label for="q">Titre ou auteur</label>
    <input type="text" id="q" name="q" value="<?= e($terme) ?>" maxlength="100">

    <label for="categorie">Catégorie</label>
    <select id="categorie" name="categorie">
        <option value="">Toutes</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= e($cat['id']) ?>" <?= $categorieId === (int) $cat['id'] ? 'selected' : '' ?>>
                <?= e($cat['nom']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Rechercher</button>
    <a href="catalogue.php">Réinitialiser</a>
</form>

<p><?= e(count($livres)) ?> résultat<?= count($livres) > 1 ? 's' : '' ?>.</p>

<?php if (empty($livres)): ?>
    <p>Aucun livre ne correspond à votre recherche.</p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>Titre</th><th>Auteur</th><th>Année</th><th>Catégorie</th><th>Prix</th><th>Disponibilité</th></tr>
        </thead>
        <tbody>
        <?php foreach ($livres as $livre): ?>
            <tr>
                <td><a href="detail.php?id=<?= e($livre['id']) ?>"><?= e($livre['titre']) ?></a></td>
                <td><?= e($livre['auteur']) ?></td>
                <td><?= e($livre['annee']) ?></td>
                <td><?= e($livre['categorie'] ?? 'Sans catégorie') ?></td>
                <td><?= e(formaterPrix($livre['prix'])) ?></td>
                <td><?= (int) $livre['disponible'] === 1 ? 'Disponible' : 'Indisponible' ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
