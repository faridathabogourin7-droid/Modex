
<?php
require_once __DIR__ . '/../../config/database.php';
//JUSTIN
function getAllAds() {
    global $mysqli;

    $result = $mysqli->query("SELECT * FROM ads ORDER BY created_at DESC");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// WALAE
function createAd($title, $description, $price, $user_id) {
    global $mysqli;

    $stmt = $mysqli->prepare(
        "INSERT INTO ads (title, description, price, user_id)
         VALUES (?, ?, ?, ?)"
    );

    return $stmt->bind_param("ssdi", $title, $description, $price, $user_id) && $stmt->execute();
}
//JUSTIN
function getAdsByUser($user_id) {
    global $mysqli;

    $stmt = $mysqli->prepare(
        "SELECT * FROM ads WHERE user_id = ? ORDER BY created_at DESC"
    );

    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}



//FARIDATH
function searchAds($search, $sort) {
    global $mysqli;

    $sql = "SELECT * FROM ads WHERE title LIKE ?";

    if ($sort === "price_asc") {
        $sql .= " ORDER BY price ASC";
    } elseif ($sort === "price_desc") {
        $sql .= " ORDER BY price DESC";
    }

    $stmt = $mysqli->prepare($sql);
    $like = "%$search%";
    $stmt->bind_param("s", $like);
    $stmt->execute();

    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

//JUSTIN
function getAdById($id) {
    global $mysqli;

    $stmt = $mysqli->prepare("SELECT * FROM ads WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    return $stmt->get_result()->fetch_assoc();
}
//JUSTIN
function incrementView($id) {
    global $mysqli;
    $stmt = $mysqli->prepare("UPDATE ads SET views = views + 1 WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
