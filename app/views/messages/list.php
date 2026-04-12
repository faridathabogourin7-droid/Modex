<<<<<<< HEAD
<div style="max-width: 800px; margin: 40px auto; padding: 20px; font-family: sans-serif;">
    <h2 style="border-left: 5px solid #ff6e14; padding-left: 15px; margin-bottom: 30px;">Mes Messages</h2>

    <?php if (!isset($_SESSION['user'])): ?>
        <div style="text-align: center; padding: 40px; background: #fff; border: 1px solid #ddd; border-radius: 10px;">
            <p>Veuillez vous connecter pour voir vos discussions.</p>
            <a href="index.php?page=auth" style="color: #ff6e14; font-weight: bold;">Se connecter →</a>
        </div>

    <?php elseif (empty($conversations)): ?>
        <div style="text-align: center; padding: 60px; background: white; border-radius: 10px; border: 1px solid #eee; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
            <div style="font-size: 50px; margin-bottom: 20px;">💬</div>
            <h3>Aucun message pour le moment</h3>
            <p style="color: #666;">Votre ID utilisateur est le : <?= $_SESSION['user']['id'] ?></p>
            <a href="index.php?page=annonce" style="color: #ff6e14; font-weight: bold; text-decoration: none;">Parcourir les annonces →</a>
        </div>

    <?php else: ?>
        <div style="display: flex; flex-direction: column; gap: 15px;">
            <?php foreach ($conversations as $c): ?>
                <?php 
                $dest_id = ($c['sender_id'] == $_SESSION['user']['id']) ? $c['receiver_id'] : $c['sender_id']; 
                ?>
                <a href="index.php?page=message&action=conversation&ad_id=<?= $c['ad_id'] ?>&receiver_id=<?= $dest_id ?>" 
                   style="display: flex; justify-content: space-between; align-items: center; padding: 20px; background: white; border-radius: 12px; text-decoration: none; color: black; border: 1px solid #eee;">
                    <div>
                        <strong style="display: block;"><?= htmlspecialchars($c['ad_title'] ?? 'Annonce n°' . $c['ad_id']) ?></strong>
                        <span style="color: #666; font-size: 14px;">Discussion avec l'utilisateur #<?= $dest_id ?></span>
                    </div>
                    <span style="color: #ff6e14; font-weight: bold;">➜</span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
=======
<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2>Mes conversations</h2>

<?php foreach ($conversations as $c): ?>

    <?php 
    $other = ($c['sender_id'] == $_SESSION['user']['id']) 
        ? $c['receiver_id'] 
        : $c['sender_id'];
    ?>

    <a href="index.php?page=message&action=conversation&ad_id=<?= $c['ad_id'] ?>&receiver_id=<?= $other ?>">
        Conversation annonce #<?= $c['ad_id'] ?>
    </a><br>

<?php endforeach; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
