<main style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <h2 style="border-left: 5px solid #ff6e14; padding-left: 15px; margin-bottom: 30px;">Mes Favoris ❤️</h2>
    
    <?php if (empty($favoris)): ?>
        <p style="text-align: center; padding: 50px; background: white; border-radius: 10px;">Vous n'avez pas encore d'annonces en favori.</p>
    <?php else: ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 25px;">
            <?php foreach ($favoris as $f): ?>
                <article style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); border: 1px solid #eee;">
                    <div style="padding: 15px;">
                        <h3 style="margin: 0 0 10px 0;"><?= htmlspecialchars($f['title']) ?></h3>
                        <p style="font-size: 18px; font-weight: bold; color: #1a1a1a;"><?= number_format($f['price'], 2) ?> €</p>
                        <a href="index.php?page=annonce&action=show&id=<?= $f['id'] ?>" style="color: #ff6e14; text-decoration: none; font-weight: bold; font-size: 14px;">Voir détails</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
