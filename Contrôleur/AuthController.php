<?php
// Controleur/AuthController.php

require_once __DIR__ . '/../Modèle/Database.php';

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
                $rawRole = strtolower(trim($user['role']));
                $role = match($rawRole) {
                    'admin' => 'admin',
                    'seller', 'vendeur' => 'seller',
                    'supplier', 'fournisseur' => 'supplier',
                    default => 'guest'
                };

                // Reset any stale session values before login
                $_SESSION = [];
                session_regenerate_id(true);

                $_SESSION['user'] = [
                    'id'     => $user['id'],
                    'nom'    => $user['nom'],
                    'prenom' => $user['prenom'],
                    'email'  => $user['email'],
                    'role'   => $role,
                ];

                // Redirection selon le rôle de l'utilisateur
                if ($role === 'admin') {
                    header('Location: /gestion_de_stock/Vue/dashboard/admin.php');
                } elseif ($role === 'seller') {
                    header('Location: /gestion_de_stock/Vue/vendeurs/index.php');
                } elseif ($role === 'supplier') {
                    header('Location: /gestion_de_stock/Vue/fournisseur/index.php');
                } else {
                    header('Location: /gestion_de_stock/index.php');
                }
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
        session_unset();
        header('Location: /gestion_de_stock/Vue/auth/login.php');
        exit;
    }
}

$controller = new AuthController();
$controller->handle();