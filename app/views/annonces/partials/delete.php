<?php
require 'config.php'; // connexion PDO

if (!empty($_POST['id'])) {
    $id = intval($_POST['id']);

    // Suppression sécurisée
    $stmt = $pdo->prepare("DELETE FROM annonces WHERE id = ?");
    $stmt->execute([$id]);

    // Redirection après suppression
    header("Location: liste_annonces.php?deleted=1");
    exit;
} else {
    echo "ID manquant.";
}
