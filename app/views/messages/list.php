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