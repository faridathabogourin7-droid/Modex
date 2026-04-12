<<<<<<< HEAD
<main style="display:flex; justify-content:center; align-items:center; padding:50px 20px; font-family: sans-serif;">
    <div style="background:white; padding:40px; border-radius:20px; box-shadow:0 10px 25px rgba(0,0,0,0.1); width:100%; max-width:400px; text-align:center;">
        
        <img src="images/logo.png" alt="Logo" style="height:60px; margin-bottom:20px;">
        
        <h2 style="margin-bottom:25px;">Connexion</h2>

        <?php if (!empty($errors)): ?>
            <div style="color:red; margin-bottom:15px; font-size:14px;">
                <?php foreach ($errors as $e): ?>
                    <p><?= htmlspecialchars($e) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=auth&action=login" style="display:flex; flex-direction:column; gap:15px;">
            <input type="email" name="email" placeholder="Email" required 
                   style="padding:12px; border:1px solid #ddd; border-radius:8px; outline:none;">
            
            <div style="position: relative; width: 100%;">
                <input type="password" name="password" id="login_pass" placeholder="Mot de passe" required 
                       style="width: 100%; padding:12px; padding-right: 40px; border:1px solid #ddd; border-radius:8px; outline:none; box-sizing: border-box;">
                
                <span onclick="togglePassword()" id="eye_icon" 
                      style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; font-size: 18px; user-select: none;">
                    👁️
                </span>
            </div>

            <button type="submit" style="padding:15px; background:#ff6e14; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer; font-size:16px;">
                Se connecter
            </button>
        </form>

        <p style="margin-top:20px; font-size:14px;">
            Pas encore de compte ? <a href="index.php?page=auth&action=register" style="color:#ff6e14; text-decoration:none; font-weight:bold;">S'inscrire</a>
        </p>
    </div>
</main>

<script>
function togglePassword() {
    const passwordInput = document.getElementById('login_pass');
    const eyeIcon = document.getElementById('eye_icon');
    
    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        eyeIcon.textContent = "🔒"; // Change l'icône quand le texte est visible
    } else {
        passwordInput.type = "password";
        eyeIcon.textContent = "👁️"; // Remet l'oeil quand c'est masqué
    }
}
</script>
=======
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
>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
