<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../models/user.php';

$action = get('action');

// 📝 REGISTER
if ($action === 'register') {

    $errors = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $name = trim(post('name'));
        $email = trim(post('email'));
        $password = trim($_POST['password']);

        // Vérifications
        if (empty($name)) {
            $errors[] = "Le nom est obligatoire.";
        }

        if (empty($email)) {
            $errors[] = "L'email est obligatoire.";
        }

        if (empty($password)) {
            $errors[] = "Le mot de passe est obligatoire.";
        } elseif (strlen($password) < 10) {
            $errors[] = "Le mot de passe doit contenir au moins 10 caractères.";
        }

        // Si aucune erreur → création du compte
        if (empty($errors)) {
            createUser($name, $email, $password);
            header("Location: index.php?page=auth&action=login");
            exit;
        }
    }

    require __DIR__ . '/../views/auth/register.php';
}



// 🔐 LOGIN
if ($action === 'login') {

    $errors = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $email = trim(post('email'));
        $password = trim($_POST['password']);

        // Vérifications
        if (empty($email)) {
            $errors[] = "L'email est obligatoire.";
        }

        if (empty($password)) {
            $errors[] = "Le mot de passe est obligatoire.";
        } elseif (strlen($password) < 10) {
            $errors[] = "Le mot de passe doit contenir au moins 10 caractères.";
        }

        // Si aucune erreur → tentative de connexion
        if (empty($errors)) {

            $stmt = $mysqli->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();

            $user = $stmt->get_result()->fetch_assoc();

            if ($user && password_verify($password, $user['password'])) {

                session_regenerate_id(true);

                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'email' => $user['email'],
                    'name' => $user['name']
                ];

                header("Location: index.php?page=annonce");
                exit;

            } else {
                $errors[] = "Identifiants incorrects.";
            }
        }
    }

    require __DIR__ . '/../views/auth/login.php';
<<<<<<< HEAD
}
=======
}
>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
