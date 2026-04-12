<?php
<<<<<<< HEAD
require_once __DIR__ . '/../models/favorite.php';

// Sécurité : si pas de session, on arrête tout et on redirige
if (!isset($_SESSION['user'])) {
    header("Location: index.php?page=auth&action=login");
    exit;
}

$user_id = $_SESSION['user']['id'];
$action = get('action') ?? 'list';

if ($action === 'add') {
    $ad_id = get('id');
    addFavorite($user_id, $ad_id);
=======
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../models/favorite.php';
require_once __DIR__ . '/../middlewares/auth.php';

$action = get('action') ?? 'list';


// ➕ ADD
if ($action === 'add') {

    $user_id = $_SESSION['user']['id'];
    $ad_id = get('id');

    addFavorite($user_id, $ad_id);

>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
    header("Location: index.php?page=annonce");
    exit;
}

<<<<<<< HEAD
if ($action === 'remove') {
    $ad_id = get('id');
    removeFavorite($user_id, $ad_id);
=======

// ❌ REMOVE
if ($action === 'remove') {

    $user_id = $_SESSION['user']['id'];
    $ad_id = get('id');

    removeFavorite($user_id, $ad_id);

    // Redirection vers la page favoris + message
>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
    header("Location: index.php?page=favori&action=list&removed=1");
    exit;
}

<<<<<<< HEAD
if ($action === 'list') {
    $favoris = getFavoritesByUser($user_id);
    require __DIR__ . '/../views/favoris/list.php';
}
=======

// 📄 LIST
if ($action === 'list') {

    $user_id = $_SESSION['user']['id'];

    $favoris = getFavoritesByUser($user_id);

    require __DIR__ . '/../views/favoris/list.php';
}
>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
