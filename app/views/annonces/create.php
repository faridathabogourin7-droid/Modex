<<<<<<< HEAD
<div style="display:flex; justify-content:center; padding:40px 20px;">
    <div style="background:white; padding:30px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.1); width:100%; max-width:500px;">
        <h2 style="text-align:center; color:#1a1a1a; margin-bottom:20px;">Publier une annonce</h2>
        
        <form method="POST" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:15px;">
            <input type="text" name="title" placeholder="Titre de l'objet" required style="padding:12px; border:1px solid #ddd; border-radius:8px;">
            
            <textarea name="description" placeholder="Description détaillée..." required style="padding:12px; border:1px solid #ddd; border-radius:8px; height:100px;"></textarea>
            
            <input type="number" name="price" placeholder="Prix (€)" required style="padding:12px; border:1px solid #ddd; border-radius:8px;">
            
            <input type="file" name="image" required style="padding:10px; border:1px dashed #ccc; border-radius:8px;">
            
            <button type="submit" style="padding:15px; background:#ff6e14; color:white; border:none; border-radius:8px; font-weight:bold; cursor:pointer;">
                Mettre en ligne
            </button>
        </form>
    </div>
</div>
=======
<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2>Publier une annonce</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Titre" required>
    <textarea name="description" placeholder="Description"></textarea>
    <input type="number" name="price" placeholder="Prix" required>
   <input type="file" name="image" accept="image/*"  >
    <button type="submit">Publier</button>
</form>



<?php require __DIR__ . '/../layouts/footer.php'; ?>
>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
