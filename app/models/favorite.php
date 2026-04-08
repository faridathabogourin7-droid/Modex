<?php
require_once __DIR__ . '/../../config/database.php';
//JUSTIN
function addFavorite($user_id, $ad_id) {
    global $mysqli;

    $stmt = $mysqli->prepare(
        "INSERT IGNORE INTO favorites (user_id, ad_id)
         VALUES (?, ?)"
    );

    return $stmt->bind_param("ii", $user_id, $ad_id) && $stmt->execute();
}
//JUSTIN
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
//JUSTIN
function isFavorite($user_id, $ad_id) {
    global $mysqli;

    $stmt = $mysqli->prepare(
        "SELECT id FROM favorites WHERE user_id = ? AND ad_id = ?"
    );

    $stmt->bind_param("ii", $user_id, $ad_id);
    $stmt->execute();

    return $stmt->get_result()->num_rows > 0;
}



//JUSTIN
function removeFavorite($user_id, $ad_id) {
    global $mysqli;

    $stmt = $mysqli->prepare(
        "DELETE FROM favorites WHERE user_id=? AND ad_id=?"
    );

    return $stmt->bind_param("ii", $user_id, $ad_id) && $stmt->execute();
}