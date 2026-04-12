<<<<<<< HEAD
<main style="display:flex; justify-content:center; align-items:center; padding:50px 20px;">
    <div style="background:white; padding:40px; border-radius:20px; box-shadow:0 10px 25px rgba(0,0,0,0.1); width:100%; max-width:400px; text-align:center;">
        
        <img src="images/logo.png" alt="Logo" style="height:60px; margin-bottom:20px;">
        
        <h2 style="margin-bottom:25px; font-family: sans-serif;">Inscription</h2>

        <form method="POST" style="display:flex; flex-direction:column; gap:15px;">
            <input type="text" name="name" placeholder="Nom complet" required style="padding:12px; border:1px solid #ddd; border-radius:8px; outline:none;">
            <input type="email" name="email" placeholder="Email" required style="padding:12px; border:1px solid #ddd; border-radius:8px; outline:none;">
            <input type="password" name="password" placeholder="Mot de passe (10 caract. min)" required style="padding:12px; border:1px solid #ddd; border-radius:8px; outline:none;">
            <button type="submit" style="padding:15px; background:#ff6e14; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; font-size:16px;">Créer mon compte</button>
        </form>

        <p style="margin-top:20px; font-size:14px; font-family: sans-serif;">
            Déjà inscrit ? <a href="index.php?page=auth&action=login" style="color:#ff6e14; text-decoration:none; font-weight:bold;">Se connecter</a>
        </p>
    </div>
</main>
=======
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
>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
