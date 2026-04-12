<?php
<<<<<<< HEAD

// Ajoute un favori
function addFavorite($user_id, $ad_id) {
    global $mysqli;
    $stmt = $mysqli->prepare("INSERT IGNORE INTO favorites (user_id, ad_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $ad_id);
    return $stmt->execute();
}

// Retire un favori
function removeFavorite($user_id, $ad_id) {
    global $mysqli;
    $stmt = $mysqli->prepare("DELETE FROM favorites WHERE user_id = ? AND ad_id = ?");
    $stmt->bind_param("ii", $user_id, $ad_id);
    return $stmt->execute();
}

// Vérifie si c'est déjà en favori (C'est cette fonction qui fait afficher le bouton !)
function isFavorite($user_id, $ad_id) {
    global $mysqli;
    // Si l'utilisateur n'est pas connecté, on renvoie faux
    if (!$user_id) return false; 
    
    $stmt = $mysqli->prepare("SELECT id FROM favorites WHERE user_id = ? AND ad_id = ?");
    $stmt->bind_param("ii", $user_id, $ad_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->num_rows > 0;
}

// Récupère la liste (pour la page favoris)
function getFavoritesByUser($user_id) {
    global $mysqli;
    $query = "SELECT a.* FROM ads a JOIN favorites f ON a.id = f.ad_id WHERE f.user_id = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
=======
require_once __DIR__ . '/../../config/database.php';

function addFavorite($user_id, $ad_id) {
    global $mysqli;

    $stmt = $mysqli->prepare(
        "INSERT IGNORE INTO favorites (user_id, ad_id)
         VALUES (?, ?)"
    );

    return $stmt->bind_param("ii", $user_id, $ad_id) && $stmt->execute();
}

function getFavoritesByUser($user_id) {
    global $mysqli;

    $stmt = $mysqli->prepare(
        "SELECT ads.* FROM ads
         JOIN favorites ON ads.id = favorites.ad_id
         WHERE favorites.user_id = ?"
    );

    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function isFavorite($user_id, $ad_id) {
    global $mysqli;

    $stmt = $mysqli->prepare(
        "SELECT id FROM favorites WHERE user_id = ? AND ad_id = ?"
    );

    $stmt->bind_param("ii", $user_id, $ad_id);
    $stmt->execute();

    return $stmt->get_result()->num_rows > 0;
}




function removeFavorite($user_id, $ad_id) {
    global $mysqli;

    $stmt = $mysqli->prepare(
        "DELETE FROM favorites WHERE user_id=? AND ad_id=?"
    );

    return $stmt->bind_param("ii", $user_id, $ad_id) && $stmt->execute();
>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
}