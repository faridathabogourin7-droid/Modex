<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2>Conversation</h2>

<div class="messagerie">
    <div class="messagerie__messages">
        <?php foreach ($messages as $m): ?>
            <div class="messagerie__message 
                <?= $m['sender_id'] == $_SESSION['user']['id'] ? 'messagerie__message--me' : 'messagerie__message--other' ?>">
                
                <div class="messagerie__content">
<?= html_entity_decode($m['content']) ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <form class="messagerie__input" method="POST" action="index.php?page=message&action=send">
        <input type="hidden" name="ad_id" value="<?= $_GET['ad_id'] ?>">
        <input type="hidden" name="receiver_id" value="<?= $_GET['receiver_id'] ?>">

        <input type="text" name="content" placeholder="Message">
        <button>Envoyer</button>
    </form>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
