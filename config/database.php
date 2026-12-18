<?php
declare(strict_types=1);

/**
 * Configuration de la connexion à MySQL.
 * Ce fichier RETOURNE une instance PDO ; l'unicité de l'instance est
 * garantie par la fonction db() (includes/fonctions.php) qui n'inclut
 * ce fichier qu'une seule fois.
 */

$hote    = 'localhost';
$base    = 'mediatheque';
$user    = 'root';
$mdp     = '';
$charset = 'utf8mb4';

$dsn = "mysql:host={$hote};dbname={$base};charset={$charset}";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    return new PDO($dsn, $user, $mdp, $options);
} catch (PDOException $e) {
    // Détails techniques dans le journal serveur, jamais à l'écran.
    error_log('Connexion BD impossible : ' . $e->getMessage());
    http_response_code(500);
    exit('Le service est momentanément indisponible. Veuillez réessayer plus tard.');
}
