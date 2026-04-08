<!-- TOUS POUR JUSTIN-->

<?php require __DIR__ . '/../layouts/header.php'; ?>

<?php if (!$annonce): ?>
    <p>Annonce introuvable</p>
<?php else: ?>

    <h2><?= htmlspecialchars($annonce['title']) ?></h2>

    <p><?= htmlspecialchars($annonce['description']) ?></p>

    <p><?= htmlspecialchars($annonce['price']) ?> €</p>
    <img src="/Modex/public/uploads/<?= htmlspecialchars($annonce['image_path']) ?>" 
         alt="Image de l'annonce" width="400">

     <a href="/Modex/public/index.php?page=message&action=conversation&ad_id=<?= $annonce['id'] ?>&receiver_id=<?= $annonce['user_id'] ?>">
        💬 Contacter le vendeur
     </a>

    <p>Vues : <?= htmlspecialchars($annonce['views']) ?></p>

<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>