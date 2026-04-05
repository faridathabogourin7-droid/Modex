<?php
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

    header("Location: index.php?page=annonce");
    exit;
}


// ❌ REMOVE
if ($action === 'remove') {

    $user_id = $_SESSION['user']['id'];
    $ad_id = get('id');

    removeFavorite($user_id, $ad_id);

    // Redirection vers la page favoris + message
    header("Location: index.php?page=favori&action=list&removed=1");
    exit;
}


// 📄 LIST
if ($action === 'list') {

    $user_id = $_SESSION['user']['id'];

    $favoris = getFavoritesByUser($user_id);

    require __DIR__ . '/../views/favoris/list.php';
}
