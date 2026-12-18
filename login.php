<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (estConnecte()) {
    rediriger('admin/livres.php');
}

$erreur = '';
$login = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim((string) ($_POST['login'] ?? ''));
    $motDePasse = (string) ($_POST['mot_de_passe'] ?? '');

    if (!verifierCsrf()) {
        $erreur = 'Session expirée. Veuillez réessayer.';
    } elseif ($login === '' || $motDePasse === '') {
        $erreur = 'Veuillez renseigner le login et le mot de passe.';
    } else {
        $utilisateur = getUtilisateurParLogin($login);

        // Message identique que le login existe ou non (pas de fuite d'information)
        if ($utilisateur !== null && password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
            session_regenerate_id(true);
            $_SESSION['utilisateur'] = $utilisateur['login'];
            $_SESSION['role'] = $utilisateur['role'];
            definirFlash('succes', 'Connexion réussie. Bienvenue, ' . $utilisateur['login'] . '.');
            rediriger('admin/livres.php');
        }
        $erreur = 'Identifiants incorrects.';
    }
}

$titrePage = 'Connexion';
require __DIR__ . '/includes/header.php';
?>
<h1>Connexion bibliothécaire</h1>

<?php if ($erreur !== ''): ?>
    <p class="message message-erreur"><?= e($erreur) ?></p>
<?php endif; ?>

<form method="post" action="login.php" class="formulaire" autocomplete="off">
    <?= champCsrf() ?>
    <label for="login">Login</label>
    <input type="text" id="login" name="login" value="<?= e($login) ?>" maxlength="50" required>

    <label for="mot_de_passe">Mot de passe</label>
    <input type="password" id="mot_de_passe" name="mot_de_passe" required>

    <button type="submit">Se connecter</button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
