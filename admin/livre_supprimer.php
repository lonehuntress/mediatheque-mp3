<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
exigerConnexion();

// L'identifiant vient de l'URL (GET) ou du formulaire de confirmation (POST)
$id = lireEntierPositif($_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET, 'id');
$livre = $id !== null ? getLivre($id) : null;

if ($livre === null) {
    definirFlash('erreur', 'Livre introuvable.');
    rediriger('livres.php');
}

// Suppression effective : uniquement en POST, après confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierCsrf()) {
        definirFlash('erreur', 'Session expirée. Veuillez réessayer.');
        rediriger('livres.php');
    }
    try {
        supprimerLivre($id);
        definirFlash('succes', 'Le livre a bien été supprimé.');
    } catch (PDOException $ex) {
        error_log('Suppression livre : ' . $ex->getMessage());
        definirFlash('erreur', 'La suppression a échoué.');
    }
    rediriger('livres.php');
}

$titrePage = 'Supprimer un livre';
require __DIR__ . '/../includes/header.php';
?>
<h1>Supprimer un livre</h1>
<p>Voulez-vous vraiment supprimer le livre suivant ? Cette action est définitive.</p>

<table class="fiche">
    <tr><th>Titre</th><td><?= e($livre['titre']) ?></td></tr>
    <tr><th>Auteur</th><td><?= e($livre['auteur']) ?></td></tr>
    <tr><th>Année</th><td><?= e($livre['annee']) ?></td></tr>
</table>

<form method="post" action="livre_supprimer.php" class="formulaire-inline">
    <?= champCsrf() ?>
    <input type="hidden" name="id" value="<?= e($livre['id']) ?>">
    <button type="submit" class="danger">Confirmer la suppression</button>
    <a href="livres.php">Annuler</a>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>
