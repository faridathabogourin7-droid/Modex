<?php
<<<<<<< HEAD
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../models/message.php';

$action = $_GET['action'] ?? 'index';

// 1. Liste des conversations
if ($action === 'index' || $action === 'list') {
    $conversations = [];
    if (isset($_SESSION['user']['id'])) {
        $rawConversations = getConversations($_SESSION['user']['id']);
        
        // --- FILTRE ANTI-DOUBLONS ---
        $filtered = [];
        foreach ($rawConversations as $conv) {
            // On crée une clé unique basée sur l'ID de l'annonce ET l'ID de l'interlocuteur
            // L'interlocuteur est celui qui n'est pas nous
            $interlocutor_id = ($conv['sender_id'] == $_SESSION['user']['id']) ? $conv['receiver_id'] : $conv['sender_id'];
            $key = "ad_" . $conv['ad_id'] . "_user_" . $interlocutor_id;

            // Comme la requête SQL renvoie généralement les plus récents en premier,
            // on ne garde que la première occurrence rencontrée pour chaque clé.
            if (!isset($filtered[$key])) {
                $filtered[$key] = $conv;
            }
        }
        $conversations = array_values($filtered); // On réindexe le tableau
    }
    require __DIR__ . '/../views/messages/list.php';
}

// 2. Affichage d'une conversation (Reste inchangé)
elseif ($action === 'conversation') {
    if (!isset($_SESSION['user'])) {
        header("Location: index.php?page=auth");
        exit;
    }
    $ad_id = $_GET['ad_id'] ?? null;
    $receiver_id = $_GET['receiver_id'] ?? null;
    $messages = getMessagesBetween($_SESSION['user']['id'], $receiver_id, $ad_id);
    require __DIR__ . '/../views/messages/conversation.php';
}

// 3. Envoi d'un message (Reste inchangé)
elseif ($action === 'send') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user'])) {
        $ad_id = $_POST['ad_id'];
        $receiver_id = $_POST['receiver_id'];
        $content = trim($_POST['content']);
        $sender_id = $_SESSION['user']['id'];

        if ($sender_id == $receiver_id) {
            header("Location: index.php?page=message&action=conversation&ad_id=$ad_id&receiver_id=$receiver_id&error=self_contact");
            exit;
        }

        if (!empty($content)) {
            sendMessage($sender_id, $receiver_id, $ad_id, $content);
        }
        
        header("Location: index.php?page=message&action=conversation&ad_id=$ad_id&receiver_id=$receiver_id");
        exit;
    }
}
=======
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

>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
