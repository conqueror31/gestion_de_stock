<?php
// Controleur/AuthController.php

require_once __DIR__ . '/../Modele/Database.php';

class AuthController {

    private PDO $pdo;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $db        = new Database();
        $this->pdo = $db->getConnection();
    }

    public function handle(): void {
        $action = $_POST['action'] ?? $_GET['action'] ?? 'login';

        match($action) {
            'login'  => $this->login(),
            'logout' => $this->logout(),
            default  => $this->showLogin()
        };
    }

    private function showLogin(): void {
        require __DIR__ . '/../Vue/auth/login.php';
    }

    private function login(): void {
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');
        $error    = '';

        if (!$email || !$password) {
            $error = 'Veuillez remplir tous les champs.';
        } else {
            $stmt = $this->pdo->prepare(
                "SELECT id, nom, prenom, email, passwordHash, role FROM users WHERE email = :email LIMIT 1"
            );
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['passwordHash'])) {
                $_SESSION['user'] = [
                    'id'     => $user['id'],
                    'nom'    => $user['nom'],
                    'prenom' => $user['prenom'],
                    'email'  => $user['email'],
                    'role'   => $user['role'],
                ];

                // Redirection selon le rôle
                match($user['role']) {
                    'admin'    => header('Location: ../Vue/dashboard/index.php'),
                    'seller'   => header('Location: ../Controleur/SaleController.php'),
                    'supplier' => header('Location: ../Vue/dashboard/index.php'),
                    default    => header('Location: ../Vue/auth/login.php')
                };
                exit;
            } else {
                $error = 'Email ou mot de passe incorrect.';
            }
        }

        // Si erreur, réafficher le formulaire avec le message
        require __DIR__ . '/../Vue/auth/login.php';
    }

    private function logout(): void {
        session_destroy();
        header('Location: ../Controleur/AuthController.php');
        exit;
    }
}

$controller = new AuthController();
$controller->handle();