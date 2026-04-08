<!-- TOUS POUR JUSTIN-->

<?php require __DIR__ . '/../layouts/header.php'; ?><!-- TOUS POUR JUSTIN-->
<h2>Mes favoris</h2>

<?php if (isset($_GET['removed']) && $_GET['removed'] == 1): ?>
    <p style="color: green;">✔️ Retiré des favoris</p>
<?php endif; ?>

<?php if (empty($favoris)): ?>
    <p>Aucun favori</p>
<?php else: ?>

    <div class="grid">
    <?php foreach ($favoris as $a): ?>
        <div class="card">

            <h3><?= htmlspecialchars($a['title']) ?></h3>
            <p><?= htmlspecialchars($a['price']) ?> €</p>

            <img src="/Modex/public/uploads/<?= htmlspecialchars($a['image_path']) ?>" 
                 alt="Image de l'annonce" width="200">

            <a href="index.php?page=message&action=conversation&ad_id=<?= $a['id'] ?>&receiver_id=<?= $a['user_id'] ?>">
                💬 Contacter
            </a>

            <a href="index.php?page=favori&action=remove&id=<?= $a['id'] ?>" 
               onclick="return confirm('Retirer des favoris ?')">
                ❌ Retirer
            </a>

        </div>
    <?php endforeach; ?>
    </div>

<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
