<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
exigerConnexion();

$erreur = '';
$nom = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim((string) ($_POST['nom'] ?? ''));

    if (!verifierCsrf()) {
        $erreur = 'Session expirée. Veuillez réessayer.';
    } elseif ($nom === '') {
        $erreur = 'Le nom de la catégorie est obligatoire.';
    } elseif (longueur($nom) > 100) {
        $erreur = 'Le nom ne doit pas dépasser 100 caractères.';
    } elseif (categorieExisteParNom($nom)) {
        $erreur = 'Cette catégorie existe déjà.';
    } else {
        try {
            ajouterCategorie($nom);
            definirFlash('succes', 'La catégorie a bien été ajoutée.');
            rediriger('categories.php');
        } catch (PDOException $ex) {
            error_log('Ajout catégorie : ' . $ex->getMessage());
            $erreur = 'Une erreur est survenue lors de l\'enregistrement.';
        }
    }
}

$categories = getCategoriesAvecCompte();

$titrePage = 'Catégories';
require __DIR__ . '/../includes/header.php';
?>
<h1>Gestion des catégories</h1>

<?php if ($erreur !== ''): ?>
    <p class="message message-erreur"><?= e($erreur) ?></p>
<?php endif; ?>

<form method="post" action="categories.php" class="formulaire-inline">
    <?= champCsrf() ?>
    <label for="nom">Nouvelle catégorie</label>
    <input type="text" id="nom" name="nom" value="<?= e($nom) ?>" maxlength="100" required>
    <button type="submit">Ajouter</button>
</form>

<h2>Liste des catégories</h2>
<?php if (empty($categories)): ?>
    <p>Aucune catégorie.</p>
<?php else: ?>
    <table>
        <thead><tr><th>ID</th><th>Nom</th><th>Nombre de livres</th></tr></thead>
        <tbody>
        <?php foreach ($categories as $cat): ?>
            <tr>
                <td><?= e($cat['id']) ?></td>
                <td><?= e($cat['nom']) ?></td>
                <td><?= e($cat['nb_livres']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
