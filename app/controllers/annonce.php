<?php
<<<<<<< HEAD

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

=======
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../models/ad.php';

$action = get('action') ?? 'index';


// 📄 LISTE
if ($action === 'index') {

    $search = get('search');
    $sort = get('sort');

    $sql = "SELECT * FROM ads WHERE 1";

    // 🔍 Recherche
    if (!empty($search)) {
        $search = "%$search%";
        $sql .= " AND (title LIKE '$search' OR description LIKE '$search')";
    }

    // 📌 Tri
    if ($sort === "price_asc") {
        $sql .= " ORDER BY price ASC";
    } elseif ($sort === "price_desc") {
        $sql .= " ORDER BY price DESC";
    } else {
        $sql .= " ORDER BY created_at DESC";
    }

>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
    $result = $mysqli->query($sql);
    $annonces = $result->fetch_all(MYSQLI_ASSOC);

    require __DIR__ . '/../views/annonces/list.php';
}


<<<<<<< HEAD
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

=======

// 🔍 AJAX Search
if ($action === 'ajaxSearch') {

    $search = post('search');
    $sort = post('sort');

    $sql = "SELECT * FROM ads WHERE 1";

    if (!empty($search)) {
        $search = "%$search%";
        $sql .= " AND (title LIKE '$search' OR description LIKE '$search')";
    }

    if ($sort === "price_asc") {
        $sql .= " ORDER BY price ASC";
    } elseif ($sort === "price_desc") {
        $sql .= " ORDER BY price DESC";
    } else {
        $sql .= " ORDER BY created_at DESC";
    }

    $result = $mysqli->query($sql);
    $annonces = $result->fetch_all(MYSQLI_ASSOC);

    require __DIR__ . '/../views/annonces/partials/list_items.php';
>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
    exit;
}


<<<<<<< HEAD
/* =========================
   ➕ CREATE
========================= */
=======
// ➕ CREATE
>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
elseif ($action === 'create') {

    require_once __DIR__ . '/../middlewares/auth.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $title = post('title');
        $description = post('description');
        $price = post('price');
<<<<<<< HEAD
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
=======

       if (!empty($_FILES['image']['name'])) {
    // Nouvelle image uploadée
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp, __DIR__ . '/../../public/uploads/' . $image);
} else {
    // Aucune nouvelle image → on garde l’ancienne
    $image = $annonce['image_path'];
}

        $user_id = $_SESSION['user']['id'];

        $stmt = $mysqli->prepare(
            "INSERT INTO ads (title, description, price, image_path, user_id)
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param("ssdsi", $title, $description, $price, $image, $user_id);
        $stmt->execute();

        header("Location: index.php?page=annonce");
        exit;
>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
    }

    require __DIR__ . '/../views/annonces/create.php';
}


<<<<<<< HEAD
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
=======
// ✏️ EDIT
>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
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
<<<<<<< HEAD

        $image = $annonce['image_path'];

        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $image = time() . "_" . $_FILES['image']['name'];
            move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../../public/uploads/' . $image);
        }

        $stmt = $mysqli->prepare("UPDATE ads SET title=?, description=?, price=?, image_path=? WHERE id=?");
=======
         $image = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        if (!empty($_FILES['image']['name'])) {
    // Une nouvelle image a été uploadée
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, __DIR__ . '/../../public/uploads/' . $image);
} else {
    // Aucune nouvelle image → on garde l’ancienne
    $image = $annonce['image_path'];
}


        $stmt = $mysqli->prepare(
            "UPDATE ads SET title=?, description=?, price=?, image_path=? WHERE id=?"
        );

>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
        $stmt->bind_param("ssdsi", $title, $description, $price, $image, $id);
        $stmt->execute();

        header("Location: index.php?page=annonce");
        exit;
    }

    require __DIR__ . '/../views/annonces/edit.php';
}


<<<<<<< HEAD
/* =========================
   🗑️ DELETE
========================= */
=======
// 🗑️ DELETE
>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
elseif ($action === 'delete') {

    require_once __DIR__ . '/../middlewares/auth.php';

    $id = get('id');
    $annonce = getAdById($id);

<<<<<<< HEAD
    if ($annonce && $annonce['user_id'] == $_SESSION['user']['id']) {

        $stmt = $mysqli->prepare("DELETE FROM ads WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    header("Location: index.php?page=annonce");
    exit;
}
=======
    if (!$annonce || $annonce['user_id'] != $_SESSION['user']['id']) {
        die("Accès refusé");
    }

    $stmt = $mysqli->prepare("DELETE FROM ads WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: index.php?page=annonce");
    exit;
}


// 📄 SHOW
elseif ($action === 'show') {

    $id = get('id');

    if (!$id) {
        die("ID manquant");
    }

    // 🔥 Incrémenter la vue AVANT de récupérer l’annonce
    incrementView($id);

    $annonce = getAdById($id);

    if (!$annonce) {
        die("Annonce introuvable");
    }

    require __DIR__ . '/../views/annonces/show.php';
}
>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
