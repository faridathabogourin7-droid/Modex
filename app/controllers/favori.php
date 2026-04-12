<?php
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
    header("Location: index.php?page=annonce");
    exit;
}

if ($action === 'remove') {
    $ad_id = get('id');
    removeFavorite($user_id, $ad_id);
    header("Location: index.php?page=favori&action=list&removed=1");
    exit;
}

if ($action === 'list') {
    $favoris = getFavoritesByUser($user_id);
    require __DIR__ . '/../views/favoris/list.php';
}
