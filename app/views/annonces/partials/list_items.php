<<<<<<< HEAD
<?php if (empty($annonces)): ?>

    <p style="grid-column: 1 / -1;">Aucune annonce trouvée.</p>

<?php else: ?>

    <?php foreach ($annonces as $a): ?>

        <article style="background: white; border-radius: 10px; border: 1px solid #eee; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">

            <!-- IMAGE -->
            <img 
                src="uploads/<?= htmlspecialchars($a['image_path'] ?? 'default.png') ?>" 
                style="width:100%; height:180px; object-fit:cover;"
            >

            <div style="padding: 15px;">

                <!-- TITRE -->
                <h3 style="margin: 0; font-size: 18px;">
                    <?= htmlspecialchars($a['title']) ?>
                </h3>

                <!-- PRIX -->
                <p style="font-size: 20px; font-weight: bold; color: #1a1a1a;">
                    <?= number_format($a['price'], 2) ?> €
                </p>

                <!-- ACTION -->
                <div style="display: flex; justify-content: space-between; margin-top:10px;">
                    
                    <a href="index.php?page=annonce&action=show&id=<?= $a['id'] ?>"
                       style="color: #ff6e14; text-decoration: none; font-weight: bold; font-size:14px;">
                        Voir détails →
                    </a>

                </div>

            </div>

        </article>

    <?php endforeach; ?>

<?php endif; ?>
=======
<?php foreach ($annonces as $a): ?>
    <div class="card">
        <h3><?= htmlspecialchars($a['title']) ?></h3>
        <p><?= htmlspecialchars($a['price']) ?> €</p>

        <img src="/Boss/public/uploads/<?= htmlspecialchars($a['image_path']) ?>" width="200">

        <a href="index.php?page=annonce&action=show&id=<?= $a['id'] ?>">Voir</a>
    </div>
<?php endforeach; ?>
>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
