<!-- TOUS POUR NORA-->
<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2>Connexion</h2>

<?php if (!empty($errors)): ?>
    <div style="color:red; margin-bottom:10px;">
        <?php foreach ($errors as $e): ?>
            <p><?= htmlspecialchars($e) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST">
    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Mot de passe">

    <button>Se connecter</button>
</form>

<p>Pas de compte ?
    <a href="index.php?page=auth&action=register">S'inscrire</a>
</p>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
