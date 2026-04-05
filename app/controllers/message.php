<?php
require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../models/message.php';
require_once __DIR__ . '/../middlewares/auth.php';

$action = get('action') ?? 'conversation';


// 📄 CONVERSATION
if ($action === 'conversation') {

    $user_id = $_SESSION['user']['id'];

    $ad_id = get('ad_id');
    $receiver_id = get('receiver_id');

    // 🔒 Vérifications
    if (!$ad_id || !$receiver_id) {
        die("Paramètres manquants");
    }

    if (!is_numeric($ad_id) || !is_numeric($receiver_id)) {
        die("Paramètres invalides");
    }

    if ($user_id == $receiver_id) {
        die("Impossible de se contacter soi-même");
    }

    $messages = getConversation($ad_id, $user_id, $receiver_id);

    require __DIR__ . '/../views/messages/conversation.php';
}


// ✉️ SEND MESSAGE
if ($action === 'send') {

    $sender = $_SESSION['user']['id'];
    $receiver = post('receiver_id');
    $ad_id = post('ad_id');
    $content = post('content');

    // 🔒 Vérifications
    if (!$receiver || !$ad_id || !$content) {
        die("Champs manquants");
    }

    if ($sender == $receiver) {
        die("Impossible de se contacter soi-même");
    }

    sendMessage($ad_id, $sender, $receiver, $content);

    header("Location: index.php?page=message&action=conversation&ad_id=$ad_id&receiver_id=$receiver");
    exit;
}

// 📄 LISTE DES CONVERSATIONS
if ($action === 'list') {

    $user_id = $_SESSION['user']['id'];

    $stmt = $mysqli->prepare(
        "SELECT DISTINCT ad_id, sender_id, receiver_id
         FROM messages
         WHERE sender_id = ? OR receiver_id = ?"
    );

    $stmt->bind_param("ii", $user_id, $user_id);
    $stmt->execute();

    $conversations = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    require __DIR__ . '/../views/messages/list.php';
}

