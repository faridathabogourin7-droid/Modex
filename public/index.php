<?php

<<<<<<< HEAD
error_reporting(E_ALL);

ini_set('display_errors', 1);

// 1. Chargement des configurations et de la session

require_once __DIR__ . '/../config/session.php';

require_once __DIR__ . '/../config/database.php';

require_once __DIR__ . '/../config/security.php';



// 2. Détermination de la page à afficher

$page = $_GET['page'] ?? 'annonce';



// 3. Affichage du Header (Barre de navigation noire) - APPARAÎT UNE SEULE FOIS
$isAjax = isset($_GET['action']) && $_GET['action'] === 'ajaxSearch';
if (!$isAjax) {
    require_once __DIR__ . '/../app/views/layouts/header.php';
}


// 4. Zone de contenu dynamique

echo '<div class="main-content" style="min-height: 80vh;">';



switch ($page) {

    case 'annonce':

        require_once __DIR__ . '/../app/controllers/annonce.php';

        break;



    case 'favori':

        require_once __DIR__ . '/../app/controllers/favori.php';

        break;



    case 'auth':

        require_once __DIR__ . '/../app/controllers/auth.php';

        break;



    case 'message':

        require_once __DIR__ . '/../app/controllers/message.php';

        break;



    case 'logout':

        require_once __DIR__ . '/../app/controllers/logout.php';

        break;



    default:

        // Page par défaut si la page demandée n'existe pas

        require_once __DIR__ . '/../app/controllers/annonce.php';

        break;

}



echo '</div>';



// 5. Affichage du Footer - APPARAÎT UNE SEULE FOIS

require_once __DIR__ . '/../app/views/layouts/footer.php';
=======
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

    default:
        echo "Page introuvable";
        break;
}
>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
