<?php
declare(strict_types=1);

/**
 * Gestion de la session et de l'authentification.
 * À inclure (via header.php ou directement) avant toute sortie HTML.
 */

require_once __DIR__ . '/fonctions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/** Vrai si un administrateur est connecté. */
function estConnecte(): bool
{
    return isset($_SESSION['utilisateur']) && $_SESSION['utilisateur'] !== '';
}

/** Redirige vers login.php si l'utilisateur n'est pas connecté. */
function exigerConnexion(): void
{
    if (!estConnecte()) {
        rediriger(racine() . 'login.php');
    }
}
