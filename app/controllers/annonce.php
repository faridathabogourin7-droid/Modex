<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../models/ad.php';
require_once __DIR__ . '/../models/favorite.php';

// 🔹 Action
$action = get('action') ?? 'index';


/* =========================
   📄 LISTE + RECHERCHE
========================= */
if ($action === 'index') {

    $search = get('search') ?? '';
    $sort = get('sort') ?? 'latest';

    $searchSQL = "";
    if (!empty($search)) {
        $search = mysqli_real_escape_string($mysqli, $search);
        $searchSQL = " AND (title LIKE '%$search%' OR description LIKE '%$search%')";
    }

    $orderSQL = " ORDER BY created_at DESC";

    if ($sort === "price_asc") {
        $orderSQL = " ORDER BY price ASC";
    } elseif ($sort === "price_desc") {
        $orderSQL = " ORDER BY price DESC";
    }

    $sql = "SELECT * FROM ads WHERE 1 $searchSQL $orderSQL";

    $result = $mysqli->query($sql);
    $annonces = $result->fetch_all(MYSQLI_ASSOC);

    require __DIR__ . '/../views/annonces/list.php';
}


/* =========================
   🔥 AJAX SEARCH
========================= */
elseif ($action === 'ajaxSearch') {

    $search = post('search') ?? '';
    $sort = post('sort') ?? 'latest';

    $searchSQL = "";
    if (!empty($search)) {
        $search = mysqli_real_escape_string($mysqli, $search);
        $searchSQL = " AND (title LIKE '%$search%' OR description LIKE '%$search%')";
    }

    $orderSQL = " ORDER BY created_at DESC";

    if ($sort === "price_asc") {
        $orderSQL = " ORDER BY price ASC";
    } elseif ($sort === "price_desc") {
        $orderSQL = " ORDER BY price DESC";
    }

    $sql = "SELECT * FROM ads WHERE 1 $searchSQL $orderSQL";

    $result = $mysqli->query($sql);
    $annonces = $result->fetch_all(MYSQLI_ASSOC);

    // 🔥 IMPORTANT → seulement le contenu (pas header/footer)
    require __DIR__ . '/../views/annonces/partials/list_items.php';

    exit;
}


/* =========================
   ➕ CREATE
========================= */
elseif ($action === 'create') {

    require_once __DIR__ . '/../middlewares/auth.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $title = post('title');
        $description = post('description');
        $price = post('price');
        $user_id = $_SESSION['user']['id'];

        $image = "default.png";

        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $image = time() . "_" . $_FILES['image']['name'];
            move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../../public/uploads/' . $image);
        }

        if (createAd($title, $description, $price, $user_id, $image)) {
            header("Location: index.php?page=annonce&success=1");
            exit;
        }
    }

    require __DIR__ . '/../views/annonces/create.php';
}


/* =========================
   🔍 SHOW
========================= */
elseif ($action === 'show') {

    $id = get('id');
    $annonce = getAdById($id);

    if (!$annonce) {
        header("Location: index.php?page=annonce");
        exit;
    }

    // 🔥 Contact vendeur
    if (get('contact') == 1) {

        if (!isset($_SESSION['user'])) {
            header("Location: index.php?page=auth&action=login");
            exit;
        }

        header("Location: index.php?page=message&action=conversation&ad_id="
            . $annonce['id'] . "&receiver_id=" . $annonce['user_id']);
        exit;
    }

    incrementView($id);

    require __DIR__ . '/../views/annonces/show.php';
}


/* =========================
   📝 EDIT
========================= */
elseif ($action === 'edit') {

    require_once __DIR__ . '/../middlewares/auth.php';

    $id = get('id');
    $annonce = getAdById($id);

    if (!$annonce || $annonce['user_id'] != $_SESSION['user']['id']) {
        die("Accès refusé");
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $title = post('title');
        $description = post('description');
        $price = post('price');

        $image = $annonce['image_path'];

        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $image = time() . "_" . $_FILES['image']['name'];
            move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../../public/uploads/' . $image);
        }

        $stmt = $mysqli->prepare("UPDATE ads SET title=?, description=?, price=?, image_path=? WHERE id=?");
        $stmt->bind_param("ssdsi", $title, $description, $price, $image, $id);
        $stmt->execute();

        header("Location: index.php?page=annonce");
        exit;
    }

    require __DIR__ . '/../views/annonces/edit.php';
}


/* =========================
   🗑️ DELETE
========================= */
elseif ($action === 'delete') {

    require_once __DIR__ . '/../middlewares/auth.php';

    $id = get('id');
    $annonce = getAdById($id);

    if ($annonce && $annonce['user_id'] == $_SESSION['user']['id']) {

        $stmt = $mysqli->prepare("DELETE FROM ads WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    header("Location: index.php?page=annonce");
    exit;
}
