<?php
<<<<<<< HEAD

// 1. FONCTION ENVOI MESSAGE + LE BONUS MAIL (Ligne 57 environ)
function sendMessage($sender_id, $receiver_id, $ad_id, $content) {
    global $mysqli;
    
    $stmt = $mysqli->prepare("INSERT INTO messages (sender_id, receiver_id, ad_id, content) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiis", $sender_id, $receiver_id, $ad_id, $content);
    $success = $stmt->execute();

    if ($success) {
        $result = $mysqli->query("SELECT email FROM users WHERE id = $receiver_id");
        $user = $result->fetch_assoc();
        if ($user) {
            // C'est cette ligne qui génère ton log MAMP !
            mail($user['email'], "Nouveau message sur Modex", "Vous avez reçu : " . $content, "From: noreply@modex.com");
        }
    }
    return $success;
}

// 2. LA FONCTION QUI MANQUE (Celle qui causait l'erreur)
function getMessagesBetween($user1, $user2, $ad_id) {
    global $mysqli;
    $stmt = $mysqli->prepare("
        SELECT m.*, u.name as sender_name 
        FROM messages m 
        JOIN users u ON m.sender_id = u.id 
        WHERE m.ad_id = ? 
        AND ((m.sender_id = ? AND m.receiver_id = ?) OR (m.sender_id = ? AND m.receiver_id = ?)) 
        ORDER BY m.created_at ASC
    ");
    $stmt->bind_param("iiiii", $ad_id, $user1, $user2, $user2, $user1);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// 3. LA FONCTION POUR LISTER LES CONVERSATIONS
function getConversations($user_id) {
    global $mysqli;
    $query = "
        SELECT m.*, a.title as ad_title, u.name as interlocutor_name 
        FROM messages m
        JOIN ads a ON m.ad_id = a.id
        JOIN users u ON u.id = IF(m.sender_id = ?, m.receiver_id, m.sender_id)
        WHERE m.id IN (
            SELECT MAX(id) FROM messages 
            WHERE sender_id = ? OR receiver_id = ?
            GROUP BY ad_id, LEAST(sender_id, receiver_id), GREATEST(sender_id, receiver_id)
        )
        ORDER BY m.created_at DESC
    ";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("iii", $user_id, $user_id, $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
=======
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


>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
