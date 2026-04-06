<?php

// 🔐 Sécurité session
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);

require_once '../config/session.php';
require_once '../config/security.php';

// 📌 Récupération paramètres sécurisés
$page = get('page') ?? 'annonce';
$action = get('action') ?? 'index';


$allowed_pages = ['auth', 'annonce', 'favori', 'message', 'logout'];

if (!in_array($page, $allowed_pages)) {
    die("Accès interdit");
}
// 🔥 ROUTING
switch ($page) {

    case 'auth':
        require_once '../app/controllers/auth.php';
        break;

    case 'annonce':
        require_once '../app/controllers/annonce.php';
        break;

    case 'favori':
        require_once '../app/controllers/favori.php';
        break;

    case 'message':
        require_once '../app/controllers/message.php';
        break;

    case 'logout':
        require_once '../app/controllers/logout.php';
        break;

        case 'list':
    listMessages();
    break;

    
    default:
        echo "Page introuvable";
        break;
}