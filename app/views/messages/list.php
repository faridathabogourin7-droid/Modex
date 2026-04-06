<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2 class="messagerie-title">Mes conversations</h2>

<div class="conversations">
<?php foreach ($conversations as $c): ?>

    <?php 
   $other = $c['other_user'];

    ?>

    <a class="conversation-card"
       href="index.php?page=message&action=conversation&ad_id=<?= $c['ad_id'] ?>&receiver_id=<?= $other ?>">
        <div class="conversation-icon">💬</div>

        <div class="conversation-info">
<div class="conversation-title"><?= htmlspecialchars($c['ad_title']) ?></div>
            <div class="conversation-sub">Clique pour ouvrir la discussion</div>
        </div>
    </a>

<?php endforeach; ?>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
