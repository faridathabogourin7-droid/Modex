<?php foreach ($annonces as $a): ?>
    <div class="card">
        <h3><?= htmlspecialchars($a['title']) ?></h3>
        <p><?= htmlspecialchars($a['price']) ?> €</p>

        <img src="/Boss/public/uploads/<?= htmlspecialchars($a['image_path']) ?>" width="200">

        <a href="index.php?page=annonce&action=show&id=<?= $a['id'] ?>">Voir</a>
    </div>
<?php endforeach; ?>
