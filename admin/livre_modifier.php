<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
exigerConnexion();

$id = lireEntierPositif($_GET, 'id');
$livre = $id !== null ? getLivre($id) : null;

if ($livre === null) {
    definirFlash('erreur', 'Livre introuvable.');
    rediriger('livres.php');
}

$categories = getCategories();
$erreurs = [];
$erreurGenerale = '';

// Formulaire pré-rempli avec les données existantes
$valeurs = [
    'titre'        => (string) $livre['titre'],
    'auteur'       => (string) $livre['auteur'],
    'annee'        => (string) $livre['annee'],
    'categorie_id' => (string) ($livre['categorie_id'] ?? ''),
    'prix'         => (string) $livre['prix'],
    'disponible'   => (int) $livre['disponible'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierCsrf()) {
        $erreurGenerale = 'Session expirée. Veuillez réessayer.';
    } else {
        [$erreurs, $donnees] = validerLivre($_POST);
        $valeurs = [
            'titre'        => trim((string) ($_POST['titre'] ?? '')),
            'auteur'       => trim((string) ($_POST['auteur'] ?? '')),
            'annee'        => trim((string) ($_POST['annee'] ?? '')),
            'categorie_id' => (string) ($_POST['categorie_id'] ?? ''),
            'prix'         => trim((string) ($_POST['prix'] ?? '')),
            'disponible'   => isset($_POST['disponible']) ? 1 : 0,
        ];

        if (empty($erreurs)) {
            try {
                modifierLivre($id, $donnees);
                definirFlash('succes', 'Le livre a bien été modifié.');
                rediriger('livres.php');
            } catch (PDOException $ex) {
                error_log('Modification livre : ' . $ex->getMessage());
                $erreurGenerale = 'Une erreur est survenue lors de l\'enregistrement.';
            }
        }
    }
}

$titrePage = 'Modifier un livre';
require __DIR__ . '/../includes/header.php';
?>
<h1>Modifier le livre n° <?= e($livre['id']) ?></h1>

<?php if ($erreurGenerale !== ''): ?>
    <p class="message message-erreur"><?= e($erreurGenerale) ?></p>
<?php endif; ?>

<form method="post" action="livre_modifier.php?id=<?= e($livre['id']) ?>" class="formulaire" novalidate>
    <?= champCsrf() ?>

    <label for="titre">Titre</label>
    <input type="text" id="titre" name="titre" value="<?= e($valeurs['titre']) ?>" maxlength="255" required>
    <?php if (isset($erreurs['titre'])): ?><span class="erreur"><?= e($erreurs['titre']) ?></span><?php endif; ?>

    <label for="auteur">Auteur</label>
    <input type="text" id="auteur" name="auteur" value="<?= e($valeurs['auteur']) ?>" maxlength="150" required>
    <?php if (isset($erreurs['auteur'])): ?><span class="erreur"><?= e($erreurs['auteur']) ?></span><?php endif; ?>

    <label for="annee">Année de publication</label>
    <input type="text" id="annee" name="annee" value="<?= e($valeurs['annee']) ?>" inputmode="numeric" required>
    <?php if (isset($erreurs['annee'])): ?><span class="erreur"><?= e($erreurs['annee']) ?></span><?php endif; ?>

    <label for="categorie_id">Catégorie</label>
    <select id="categorie_id" name="categorie_id" required>
        <option value="">-- Choisir --</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= e($cat['id']) ?>" <?= (string) $valeurs['categorie_id'] === (string) $cat['id'] ? 'selected' : '' ?>>
                <?= e($cat['nom']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($erreurs['categorie_id'])): ?><span class="erreur"><?= e($erreurs['categorie_id']) ?></span><?php endif; ?>

    <label for="prix">Prix (FCFA)</label>
    <input type="text" id="prix" name="prix" value="<?= e($valeurs['prix']) ?>" inputmode="decimal" required>
    <?php if (isset($erreurs['prix'])): ?><span class="erreur"><?= e($erreurs['prix']) ?></span><?php endif; ?>

    <label class="case">
        <input type="checkbox" name="disponible" value="1" <?= (int) $valeurs['disponible'] === 1 ? 'checked' : '' ?>>
        Disponible
    </label>

    <button type="submit">Mettre à jour</button>
    <a href="livres.php">Annuler</a>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>
