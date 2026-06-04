<?php
/**
 * Connexion PDO à la base de données MySQL.
 * IMPORTANT : Modifier les constantes ci-dessous avant le déploiement en production.
 */

// Identifiants de connexion — à adapter selon l'environnement
define('DB_HOST', 'mysql-antiqueweb.alwaysdata.net');
define('DB_NAME', 'antiqueweb_db');
define('DB_USER', 'antiqueweb_jury');         // Modifier en production
define('DB_PASS', 'jesuislejury123');             // Modifier en production
define('DB_CHARSET', 'utf8mb4');

/**
 * Retourne une instance PDO configurée.
 * Lance une exception en cas d'échec de connexion.
 *
 * @return PDO
 */
function getPDO(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // En production, ne pas afficher le message d'erreur brut
            error_log('Erreur de connexion PDO : ' . $e->getMessage());
            die('Connexion à la base de données impossible. Veuillez réessayer plus tard.');
        }
    }

    return $pdo;
}
