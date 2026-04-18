<?php
/**
 * Contrôleur d'authentification — connexion, inscription, déconnexion.
 */

require_once __DIR__ . '/../models/User.php';

class AuthController
{
    /**
     * Affiche le formulaire de connexion (GET) ou traite la soumission (POST).
     */
    public function login(): void
    {
        if (!empty($_SESSION['user_id'])) {
            header('Location: ' . BASE . '/catalogue');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email']    ?? '');
            $password = trim($_POST['password'] ?? '');

            $pdo  = getPDO();
            $user = User::findByEmail($pdo, $email);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                $_SESSION['flash']     = ['type' => 'success', 'message' => 'Bienvenue, ' . $user['first_name'] . ' !'];

                header('Location: ' . BASE . '/catalogue');
                exit;
            }

            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Email ou mot de passe incorrect.'];
            header('Location: ' . BASE . '/connexion');
            exit;
        }

        $pageTitle = 'Connexion';
        ob_start();
        require __DIR__ . '/../views/connexion.php';
        $content = ob_get_clean();
        require __DIR__ . '/../views/layout.php';
    }

    /**
     * Affiche le formulaire d'inscription (GET) ou traite la création de compte (POST).
     */
    public function register(): void
    {
        if (!empty($_SESSION['user_id'])) {
            header('Location: ' . BASE . '/catalogue');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $firstName = trim($_POST['first_name'] ?? '');
            $lastName  = trim($_POST['last_name']  ?? '');
            $email     = trim($_POST['email']      ?? '');
            $password  = $_POST['password']         ?? '';
            $confirm   = $_POST['password_confirm'] ?? '';

            $errors = [];

            if ($firstName === '' || $lastName === '') {
                $errors[] = 'Le prénom et le nom sont obligatoires.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Adresse email invalide.';
            }
            if (strlen($password) < 6) {
                $errors[] = 'Le mot de passe doit contenir au moins 6 caractères.';
            }
            if ($password !== $confirm) {
                $errors[] = 'Les mots de passe ne correspondent pas.';
            }

            $pdo = getPDO();

            if (empty($errors) && User::findByEmail($pdo, $email)) {
                $errors[] = 'Cette adresse email est déjà utilisée.';
            }

            if (!empty($errors)) {
                $_SESSION['flash'] = ['type' => 'error', 'message' => implode(' ', $errors)];
                $_SESSION['form_data'] = [
                    'first_name' => $firstName,
                    'last_name'  => $lastName,
                    'email'      => $email,
                ];
                header('Location: ' . BASE . '/inscription');
                exit;
            }

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $userId = User::create($pdo, $email, $hashedPassword, $firstName, $lastName);

            $_SESSION['user_id']   = $userId;
            $_SESSION['user_role'] = 'client';
            $_SESSION['user_name'] = $firstName . ' ' . $lastName;
            $_SESSION['flash']     = ['type' => 'success', 'message' => 'Bienvenue, ' . $firstName . ' ! Votre compte a été créé avec succès.'];

            header('Location: ' . BASE . '/catalogue');
            exit;
        }

        $formData = $_SESSION['form_data'] ?? [];
        unset($_SESSION['form_data']);

        $pageTitle = 'Créer un compte';
        ob_start();
        require __DIR__ . '/../views/inscription.php';
        $content = ob_get_clean();
        require __DIR__ . '/../views/layout.php';
    }

    /**
     * Déconnecte l'utilisateur et détruit la session.
     */
    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        header('Location: ' . BASE . '/');
        exit;
    }
}
