<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2>Conversation</h2>

<div class="chat">
<?php foreach ($messages as $m): ?>
    <div class="message">
        <strong><?= $m['sender_id'] ?></strong> :
        <?= htmlspecialchars($m['content']) ?>
    </div>
<?php endforeach; ?>
</div>

<form method="POST" action="index.php?page=message&action=send">
    <input type="hidden" name="ad_id" value="<?= $_GET['ad_id'] ?>">
    <input type="hidden" name="receiver_id" value="<?= $_GET['receiver_id'] ?>">

    <input type="text" name="content" placeholder="Message">
    <button>Envoyer</button>
</form>

<?php require __DIR__ . '/../layouts/footer.php'; ?>