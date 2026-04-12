<<<<<<< HEAD
<?php
// Sécurité : si l'annonce n'existe pas
if (!$annonce) {
    echo "<div style='text-align:center; padding:50px;'><h2>L'annonce est introuvable.</h2></div>";
    return;
}

// --- LOGIQUE D'IMAGE ---
$imgName = $annonce['image_path'] ?? ''; 
$imageURL = 'https://placehold.co/600x600?text=Image+Introuvable';

if (!empty($imgName)) {
    $relativePath = 'uploads/' . $imgName;
    $physicalPath = __DIR__ . '/../../../public/' . $relativePath;

    if (file_exists($physicalPath)) {
        $imageURL = $relativePath;
    }
}
?>

<main style="max-width: 1000px; margin: 40px auto; padding: 20px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <div style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.1); display: flex; flex-wrap: wrap; min-height: 500px;">
        
        <div style="flex: 1; min-width: 400px; background: #f0f2f5; display: flex; align-items: center; justify-content: center; border-right: 1px solid #eee; overflow: hidden;">
            <img src="<?= $imageURL ?>" 
                 alt="<?= htmlspecialchars($annonce['title']) ?>" 
                 style="width: 100%; height: 100%; object-fit: cover;"
                 onerror="this.src='https://placehold.co/600x600?text=Erreur+Chargement'">
        </div>

        <div style="flex: 1; min-width: 400px; padding: 40px; display: flex; flex-direction: column; justify-content: space-between;">
            
            <div>
                <h1 style="font-size: 32px; color: #1a1a1a; margin-bottom: 10px; font-weight: 800;">
                    <?= htmlspecialchars($annonce['title']) ?>
                </h1>
                
                <div style="font-size: 30px; color: #ff6e14; font-weight: bold; margin-bottom: 30px;">
                    <?= number_format($annonce['price'], 2, ',', ' ') ?> €
                </div>

                <div style="margin-bottom: 30px; border-top: 1px solid #eee; padding-top: 20px;">
                    <h3 style="font-size: 14px; text-transform: uppercase; color: #999; letter-spacing: 1px; margin-bottom: 15px;">Description</h3>
                    <p style="color: #444; line-height: 1.8; font-size: 16px;">
                        <?= nl2br(htmlspecialchars($annonce['description'])) ?>
                    </p>
                </div>

                 <div style="font-size: 30px; color: #ff6e14; font-weight: bold; margin-bottom: 30px;">
                    <?= number_format($annonce['views'] ?? 0, 0, ',', ' ') ?> vues
                </div>

            </div>

            <div style="display: flex; flex-direction: column; gap: 15px;">
                
                <?php if (isset($_SESSION['user'])): ?>
                    <?php if (isFavorite($_SESSION['user']['id'], $annonce['id'])): ?>
                        <a href="index.php?page=favori&action=remove&id=<?= $annonce['id'] ?>" 
                           style="display: block; text-align: center; background: #f8f9fa; color: #dc3545; padding: 12px; border-radius: 12px; text-decoration: none; font-weight: bold; border: 2px solid #dc3545;">
                           ❤️ Retirer des favoris
                        </a>
                    <?php else: ?>
                        <a href="index.php?page=favori&action=add&id=<?= $annonce['id'] ?>" 
                           style="display: block; text-align: center; background: #f8f9fa; color: #333; padding: 12px; border-radius: 12px; text-decoration: none; font-weight: bold; border: 2px solid #333;">
                           🤍 Ajouter aux favoris
                        </a>
                    <?php endif; ?>
                <?php endif; ?>

                <a href="index.php?page=annonce&action=show&id=<?= $annonce['id'] ?>&contact=1" 
                   style="display: block; text-align: center; background: #ff6e14; color: white; padding: 18px; border-radius: 12px; text-decoration: none; font-weight: bold; font-size: 18px; box-shadow: 0 4px 15px rgba(255, 110, 20, 0.3);">
                    💬 Contacter le vendeur
                </a>

                <?php if (isset($_SESSION['user']) && $_SESSION['user']['id'] == $annonce['user_id']): ?>
                    <div style="display: flex; gap: 10px;">
                        <a href="index.php?page=annonce&action=edit&id=<?= $annonce['id'] ?>" 
                           style="flex: 1; text-align: center; background: #1a1a1a; color: white; padding: 12px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: bold;">
                           Modifier
                        </a>
                       
                    </div>
                <?php endif; ?>

                <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee; display: flex; justify-content: space-between; color: #bbb; font-size: 12px;">
                    <span>Annonce #<?= $annonce['id'] ?></span>
                    <span>Publié le <?= date('d/m/Y', strtotime($annonce['created_at'])) ?></span>
                </div>
            </div>
        </div>
    </div>
</main>
=======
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
>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
