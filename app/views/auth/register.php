<!-- TOUS POUR NORA-->


<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2>Inscription</h2>

<?php if (!empty($errors)): ?>
    <div style="color:red; margin-bottom:10px;">
        <?php foreach ($errors as $e): ?>
            <p><?= htmlspecialchars($e) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST">

    <input type="text" name="name" placeholder="Nom" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
    <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
    <input type="password" name="password" placeholder="Mot de passe">

    <button>S'inscrire</button>

</form>

<p>Déjà un compte ? 
    <a href="index.php?page=auth&action=login">Se connecter</a>
</p>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
