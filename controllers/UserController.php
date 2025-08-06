<?php
require_once '../models/UserModel.php';

class UserController {
    public function register() {
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sécurisation XSS
            $username = htmlspecialchars(trim($_POST['username'] ?? ''));
            $password = $_POST['password'] ?? '';
            $email    = htmlspecialchars(trim($_POST['email'] ?? ''));
            $fonction = htmlspecialchars(trim($_POST['fonction'] ?? ''));

            // Vérifications back-end
            if (!preg_match('/^[A-Z][a-z]{2,29}$/', $username)) {
                $errors['username'] = "Nom d'utilisateur invalide.";
            }
            if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\\d)(?=.*[$@%*+\\-_!]).{6,}$/', $password)) {
                $errors['password'] = "Mot de passe non conforme.";
            }
            if (!preg_match('/^([\\w.-]+)@([\\w-]+)\\.([a-zA-Z]{2,})$/', $email)) {
                $errors['email'] = "Email invalide.";
            }
            if (!preg_match('/^.{3,30}$/u', $fonction)) {
                $errors['fonction'] = "Fonction invalide.";
            }

            // Vérification unicité email
            if (empty($errors)) {
                $userModel = new UserModel();
                if ($userModel->emailExists($email)) {
                    $errors['email'] = "Un compte existe déjà pour cet email.";
                }
            }

            if (empty($errors)) {
                // Hashage du mot de passe
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $userModel->createUser($username, $passwordHash, $email, $fonction);
                header('Location: ../views/login.php?register=success');
                exit;
            } else {
                // Affichage du formulaire avec erreurs
                require '../views/register.php';
            }
        } else {
            require '../views/register.php';
        }
    }

    public function login() {
        session_start();
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = htmlspecialchars(trim($_POST['username'] ?? ''));
            $email = htmlspecialchars(trim($_POST['email'] ?? ''));
            $password = $_POST['password'] ?? '';

            // Vérification back-end
            if (!preg_match('/^[A-Z][a-z]{2,29}$/', $username)) {
                $errors['username'] = "Nom d'utilisateur invalide.";
            }
            if (!preg_match('/^([\w.-]+)@([\w-]+)\.([a-zA-Z]{2,})$/', $email)) {
                $errors['email'] = "Email invalide.";
            }
            if (strlen($password) < 6) {
                $errors['password'] = "Mot de passe trop court.";
            }

            if (empty($errors)) {
                $userModel = new UserModel();
                $user = $userModel->getUserByUsernameAndEmail($username, $email);
                if ($user && password_verify($password, $user['pwd_user'])) {
                    // Authentification OK
                    $_SESSION['user'] = [
                        'id' => $user['id_user'],
                        'username' => $user['login_user'],
                        'email' => $user['email_user'],
                        'fonction' => $user['fonction']
                    ];
                    header('Location: ../views/home.php');
                    exit;
                } else {
                    $errors['password'] = "Identifiants invalides.";
                }
            }
            // Affichage du formulaire avec erreurs
            require '../views/login.php';
        } else {
            require '../views/login.php';
        }
    }
}

// Routing simple
$action = $_GET['action'] ?? '';
$controller = new UserController();
if ($action === 'register') {
    $controller->register();
} elseif ($action === 'login') {
    $controller->login();
}
