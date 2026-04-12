<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/security.php';

$action = get('action') ?? 'index';


// PUBLIC (pas besoin login)
if ($action === 'index') {

    $result = $mysqli->query("SELECT * FROM ads ORDER BY created_at DESC");
    $annonces = $result->fetch_all(MYSQLI_ASSOC);

    require __DIR__ . '/../views/annonces/list.php';
}

//creation d'utilisateur
function createUser($name, $email, $password) {
    global $mysqli;

    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $mysqli->prepare(
        "INSERT INTO users (name, email, password)
         VALUES (?, ?, ?)"
    );

    return $stmt->bind_param("sss", $name, $email, $hashed) && $stmt->execute();
<<<<<<< HEAD
=======
}

// PRIVÉ
if ($action === 'create') {

    require_once __DIR__ . '/../middlewares/auth.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $title = post('title');
        $description = post('description');
        $price = post('price');
        $user_id = $_SESSION['user']['id'];

        $stmt = $mysqli->prepare(
            "INSERT INTO ads (title, description, price, user_id)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param("ssdi", $title, $description, $price, $user_id);
        $stmt->execute();

        header("Location: index.php?page=annonce");
        exit;
    }

    require __DIR__ . '/../views/annonces/create.php';
>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
}