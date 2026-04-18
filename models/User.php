<?php
/**
 * Modèle User — gestion des utilisateurs en base de données.
 * Toutes les requêtes utilisent des requêtes préparées PDO.
 */
class User
{
    /**
     * Recherche un utilisateur par son adresse email.
     *
     * @param PDO    $pdo
     * @param string $email
     * @return array|false
     */
    public static function findByEmail(PDO $pdo, string $email): array|false
    {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }

    /**
     * Recherche un utilisateur par son identifiant.
     *
     * @param PDO $pdo
     * @param int $id
     * @return array|false
     */
    public static function findById(PDO $pdo, int $id): array|false
    {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Crée un nouvel utilisateur en base.
     *
     * @param PDO    $pdo
     * @param string $email
     * @param string $password   Mot de passe déjà hashé
     * @param string $firstName
     * @param string $lastName
     * @param string $role       'client' ou 'employe'
     * @return int  Identifiant du nouvel utilisateur
     */
    public static function create(
        PDO    $pdo,
        string $email,
        string $password,
        string $firstName,
        string $lastName,
        string $role = 'client'
    ): int {
        $stmt = $pdo->prepare(
            'INSERT INTO users (email, password, first_name, last_name, role)
             VALUES (:email, :password, :first_name, :last_name, :role)'
        );
        $stmt->execute([
            ':email'      => $email,
            ':password'   => $password,
            ':first_name' => $firstName,
            ':last_name'  => $lastName,
            ':role'       => $role,
        ]);
        return (int) $pdo->lastInsertId();
    }
}
