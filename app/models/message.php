<?php
require_once __DIR__ . '/../../config/database.php';

function sendMessage($ad_id, $sender_id, $receiver_id, $content) {
    global $mysqli;

    $stmt = $mysqli->prepare(
        "INSERT INTO messages (ad_id, sender_id, receiver_id, content)
         VALUES (?, ?, ?, ?)"
    );

    return $stmt->bind_param("iiis", $ad_id, $sender_id, $receiver_id, $content)
        && $stmt->execute();
}

function getConversation($ad_id, $user1, $user2) {
    global $mysqli;

    $stmt = $mysqli->prepare(
        "SELECT * FROM messages
         WHERE ad_id = ?
         AND (
            (sender_id = ? AND receiver_id = ?)
            OR
            (sender_id = ? AND receiver_id = ?)
         )
         ORDER BY created_at ASC"
    );

    $stmt->bind_param("iiiii", $ad_id, $user1, $user2, $user2, $user1);
    $stmt->execute();

    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}


