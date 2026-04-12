<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modex</title>
    <link rel="stylesheet" href="assets/css/style.css">
    
</head>
<body style="margin:0; background-color:#f4f6f7; font-family: sans-serif;">
<header style="background:#1a1a1a; padding:10px 5%; display:flex; justify-content:space-between; align-items:center; color:white; position: sticky; top:0; z-index:1000;">
    <div style="display:flex; align-items:center; gap:10px;">
        <img src="images/logo.png" alt="Logo" style="height:40px; background:white; border-radius:5px; padding:2px;">
        <span style="font-weight:bold; font-size:20px;">Modex</span>
    </div>
    <nav style="display:flex; gap:20px;">
        <a href="index.php?page=annonce" style="color:white; text-decoration:none; font-weight:bold;">Accueil</a>
        <a href="index.php?page=favori" style="color:white; text-decoration:none; font-weight:bold;">Favoris</a>
        <a href="index.php?page=annonce&action=create" style="color:white; text-decoration:none; font-weight:bold;">Vendre</a>
        <a href="index.php?page=message&action=list" style="color:white; text-decoration:none; font-weight:bold;">Messages</a>
        <a href="index.php?page=logout" style="color:#ff6e14; text-decoration:none; font-weight:bold;">Logout</a>
    </nav>
</header>
<div class="container" style="padding:20px; min-height:80vh;">
