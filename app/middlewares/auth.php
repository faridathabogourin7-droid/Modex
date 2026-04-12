<?php
<<<<<<< HEAD
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../models/user.php'; // On suppose que vos fonctions user sont ici

$action = $_GET['action'] ?? 'login';

// --- ACTION : INSCRIPTION ---
if ($action === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $errors = [];

    // Validation simple
    if (empty($name) || empty($email) || strlen($password) < 10) {
        $errors[] = "Veuillez remplir tous les champs (MDP : 10 caractères min).";
    }

    if (empty($errors)) {
        // 1. Inscription en base de données
        // Note : Remplacez 'registerUser' par le nom exact de votre fonction dans models/user.php
        $success = registerUser($name, $email, $password); 

        if ($success) {
            // --- DEBUT DU BONUS MAIL ---
            $to = $email; 
            $subject = "Bienvenue sur Modex !";
            $message = "Bonjour " . htmlspecialchars($name) . ",\n\nVotre compte a bien été créé sur Modex. Merci de nous avoir rejoint !";
            $headers = "From: no-reply@modex.com";

            // Envoi du mail
            mail($to, $subject, $message, $headers);
            // --- FIN DU BONUS MAIL ---

            header("Location: index.php?page=auth&action=login&registered=1");
            exit;
        } else {
            $errors[] = "Erreur lors de l'inscription (Email déjà utilisé ?).";
        }
    }
    require __DIR__ . '/../views/auth/register.php';
}

// --- ACTION : CONNEXION ---
if ($action === 'login') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        // Remplacez 'loginUser' par le nom exact de votre fonction dans models/user.php
        $user = loginUser($email, $password);

        if ($user) {
            $_SESSION['user'] = $user;
            header("Location: index.php?page=annonce");
            exit;
        } else {
            $errors[] = "Identifiants incorrects.";
        }
    }
    require __DIR__ . '/../views/auth/login.php';
}

// --- ACTION : DECONNEXION ---
if ($action === 'logout') {
    session_destroy();
=======
require_once __DIR__ . '/../../config/session.php';

if (!isset($_SESSION['user'])) {
>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
    header("Location: index.php?page=auth&action=login");
    exit;
}