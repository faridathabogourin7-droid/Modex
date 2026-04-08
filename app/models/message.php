<?php
require_once __DIR__ . '/../../config/database.php';
// TOUS POUR FARIDATH
function sendMessage($ad_id, $sender_id, $receiver_id, $content) {
    global $mysqli;

    // 🔒 Sécurisation du contenu AVANT insertion
    $content = htmlspecialchars($content, ENT_QUOTES);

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


function getConversations($userId) {
    global $mysqli;

    $stmt = $mysqli->prepare(
        "SELECT 
            m.ad_id,
            a.title AS ad_title,
            CASE 
                WHEN m.sender_id = ? THEN m.receiver_id
                ELSE m.sender_id
            END AS other_user,
            MAX(m.created_at) AS last_message
         FROM messages m
         JOIN ads a ON a.id = m.ad_id
         WHERE m.sender_id = ? OR m.receiver_id = ?
         GROUP BY m.ad_id, other_user
         ORDER BY last_message DESC"
    );

    $stmt->bind_param("iii", $userId, $userId, $userId);
    $stmt->execute();

    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
