<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../models/ad.php';

$action = get('action') ?? 'index';


// 📄 LISTE JUSTIN
if ($action === 'index') {

    $search = get('search');
    $sort = get('sort');

    $sql = "SELECT * FROM ads WHERE 1";

    // 🔍 Recherche
    if (!empty($search)) {
        $search = "%$search%";
        $sql .= " AND (title LIKE '$search' OR description LIKE '$search')";
    }

    // 📌 Tri JUSTIN
    if ($sort === "price_asc") {
        $sql .= " ORDER BY price ASC";
    } elseif ($sort === "price_desc") {
        $sql .= " ORDER BY price DESC";
    } else {
        $sql .= " ORDER BY created_at DESC";
    }

    $result = $mysqli->query($sql);
    $annonces = $result->fetch_all(MYSQLI_ASSOC);

    require __DIR__ . '/../views/annonces/list.php';
}



// 🔍 AJAX Search FARIDATH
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
    exit;
}


// ➕ CREATE WALAE
elseif ($action === 'create') {

    require_once __DIR__ . '/../middlewares/auth.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $title = post('title');
        $description = post('description');
        $price = post('price');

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
    }

    require __DIR__ . '/../views/annonces/create.php';
}


// ✏️ EDIT WALAE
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

        $stmt->bind_param("ssdsi", $title, $description, $price, $image, $id);
        $stmt->execute();

        header("Location: index.php?page=annonce");
        exit;
    }

    require __DIR__ . '/../views/annonces/edit.php';
}


// 🗑️ DELETE WALAE
elseif ($action === 'delete') {

    require_once __DIR__ . '/../middlewares/auth.php';

    $id = get('id');
    $annonce = getAdById($id);

    if (!$annonce || $annonce['user_id'] != $_SESSION['user']['id']) {
        die("Accès refusé");
    }

    $stmt = $mysqli->prepare("DELETE FROM ads WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: index.php?page=annonce");
    exit;
}


// 📄 SHOW JUSTIN
elseif ($action === 'show') {

    $id = get('id');

    if (!$id) {
        die("ID manquant");
    }

    // 🔥 Incrémenter la vue AVANT de récupérer l’annonce JUSTIN
    incrementView($id);

    $annonce = getAdById($id);

    if (!$annonce) {
        die("Annonce introuvable");
    }

    require __DIR__ . '/../views/annonces/show.php';
}
