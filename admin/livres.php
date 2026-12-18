<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
exigerConnexion();

$livres = rechercherLivres();

$titrePage = 'Gestion des livres';
require __DIR__ . '/../includes/header.php';
?>
<h1>Gestion des livres</h1>
<p><a class="bouton" href="livre_ajouter.php">Ajouter un livre</a></p>

<?php if (empty($livres)): ?>
    <p>Aucun livre enregistré.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Titre</th><th>Auteur</th><th>Année</th>
                <th>Catégorie</th><th>Prix</th><th>Dispo.</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($livres as $livre): ?>
            <tr>
                <td><?= e($livre['id']) ?></td>
                <td><?= e($livre['titre']) ?></td>
                <td><?= e($livre['auteur']) ?></td>
                <td><?= e($livre['annee']) ?></td>
                <td><?= e($livre['categorie'] ?? 'Sans catégorie') ?></td>
                <td><?= e(formaterPrix($livre['prix'])) ?></td>
                <td><?= (int) $livre['disponible'] === 1 ? 'Oui' : 'Non' ?></td>
                <td>
                    <a href="livre_modifier.php?id=<?= e($livre['id']) ?>">Modifier</a> |
                    <a href="livre_supprimer.php?id=<?= e($livre['id']) ?>">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
