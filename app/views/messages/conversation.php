<<<<<<< HEAD
<main style="max-width: 800px; margin: 20px auto; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    
    <div style="background: white; padding: 20px; border-radius: 15px 15px 0 0; border-bottom: 2px solid #f4f6f7; display: flex; align-items: center; justify-content: space-between;">
        <div>
            <a href="index.php?page=message&action=list" style="text-decoration: none; color: #ff6e14; font-weight: bold; margin-right: 15px;">← Retour</a>
            <strong style="font-size: 1.2em;">Discussion sur l'annonce #<?= htmlspecialchars($ad_id) ?></strong>
        </div>
    </div>

    <div style="background: #e5ddd5; height: 500px; overflow-y: auto; padding: 20px; display: flex; flex-direction: column; gap: 10px;">
        
        <?php if (empty($messages)): ?>
            <p style="text-align: center; color: #777; margin-top: 100px;">Aucun message. Envoyez le premier message !</p>
        <?php else: ?>
            <?php foreach ($messages as $msg): ?>
                <?php $isMe = ($msg['sender_id'] == $_SESSION['user']['id']); ?>
                
                <div style="max-width: 70%; padding: 10px 15px; border-radius: 15px; font-size: 14px; line-height: 1.4;
                            <?= $isMe ? 'align-self: flex-end; background: #dcf8c6; border-bottom-right-radius: 2px;' : 'align-self: flex-start; background: white; border-bottom-left-radius: 2px;' ?>">
                    
                    <?= htmlspecialchars($msg['content']) ?>
                    
                    <div style="font-size: 10px; color: #999; text-align: right; margin-top: 5px;">
                        <?= date('H:i', strtotime($msg['created_at'])) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div style="background: #f0f0f0; padding: 20px; border-radius: 0 0 15px 15px;">
        
        <?php if (isset($_GET['error']) && $_GET['error'] === 'self_contact'): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 10px; border: 1px solid #f5c6cb; font-size: 13px;">
                ⚠️ Vous ne pouvez pas vous envoyer de message à vous-même.
            </div>
        <?php endif; ?>

        <form action="index.php?page=message&action=send" method="POST" style="display: flex; gap: 10px;">
            <input type="hidden" name="ad_id" value="<?= $ad_id ?>">
            <input type="hidden" name="receiver_id" value="<?= $receiver_id ?>">
            
            <input type="text" name="content" placeholder="Tapez votre message ici..." required
                   style="flex: 1; padding: 12px 15px; border-radius: 25px; border: 1px solid #ddd; outline: none;">
            
            <button type="submit" 
                    style="background: #ff6e14; color: white; border: none; padding: 10px 25px; border-radius: 25px; font-weight: bold; cursor: pointer;">
                Envoyer
            </button>
        </form>
    </div>
</main>

<script>
    // Petit script pour scroller automatiquement en bas de la discussion
    const chatZone = document.querySelector('div[style*="overflow-y: auto"]');
    chatZone.scrollTop = chatZone.scrollHeight;
</script>
=======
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
>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
