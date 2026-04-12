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
}