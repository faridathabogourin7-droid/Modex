<?php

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
