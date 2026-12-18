<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$categories = getCategoriesAvecCompte();
$derniersLivres = getDerniersLivres(6);

// Cookie : lien rapide vers la dernière catégorie consultée
$derniereCategorie = null;
if (isset($_COOKIE['derniere_categorie'])) {
    $idCookie = filter_var($_COOKIE['derniere_categorie'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($idCookie !== false) {
        $derniereCategorie = getCategorie($idCookie);
    }
}

$titrePage = 'Accueil';
require __DIR__ . '/includes/header.php';
?>
<h1>Bienvenue à la Médiathèque IPNET</h1>
<p>Consultez notre catalogue de livres, recherchez par titre ou par auteur et filtrez par catégorie.</p>

<?php if ($derniereCategorie !== null): ?>
    <p class="rappel">
        Reprendre là où vous étiez :
        <a href="catalogue.php?categorie=<?= e($derniereCategorie['id']) ?>">
            catégorie « <?= e($derniereCategorie['nom']) ?> »
        </a>
    </p>
<?php endif; ?>

<h2>Catégories</h2>
<?php if (empty($categories)): ?>
    <p>Aucune catégorie pour le moment.</p>
<?php else: ?>
    <ul class="liste-categories">
        <?php foreach ($categories as $cat): ?>
            <li>
                <a href="catalogue.php?categorie=<?= e($cat['id']) ?>"><?= e($cat['nom']) ?></a>
                (<?= e($cat['nb_livres']) ?> livre<?= (int) $cat['nb_livres'] > 1 ? 's' : '' ?>)
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<h2>Derniers livres ajoutés</h2>
<?php if (empty($derniersLivres)): ?>
    <p>Aucun livre dans le catalogue.</p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>Titre</th><th>Auteur</th><th>Année</th><th>Catégorie</th><th>Prix</th></tr>
        </thead>
        <tbody>
        <?php foreach ($derniersLivres as $livre): ?>
            <tr>
                <td><a href="detail.php?id=<?= e($livre['id']) ?>"><?= e($livre['titre']) ?></a></td>
                <td><?= e($livre['auteur']) ?></td>
                <td><?= e($livre['annee']) ?></td>
                <td><?= e($livre['categorie'] ?? 'Sans catégorie') ?></td>
                <td><?= e(formaterPrix($livre['prix'])) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
