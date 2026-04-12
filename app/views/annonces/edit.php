<<<<<<< HEAD
<div style="display:flex; justify-content:center; padding:40px 20px;">
    <div style="background:white; padding:30px; border-radius:15px;
     box-shadow:0 4px 15px rgba(0,0,0,0.1); width:100%; max-width:500px;">
        <h2 style="text-align:center; margin-bottom:20px;">Modifier l'annonce</h2>
        <form action="index.php?page=annonce&action=edit&id=<?= $annonce['id'] ?>" method="POST" enctype="multipart/form-data" 
        style="display:flex; flex-direction:column; gap:15px;">
            <input type="text" name="title" value="<?= htmlspecialchars($annonce['title']) ?>"
             style="padding:12px; border:1px solid #ddd; border-radius:8px;">
            <textarea name="description" 
            style="padding:12px; border:1px solid #ddd;border-radius:8px; height:100px;"><?= htmlspecialchars($annonce['description']) ?></textarea>
            <input type="number" name="price" value="<?= $annonce['price'] ?>" 
            style="padding:12px; border:1px solid #ddd; border-radius:8px;">
            <p style="font-size:12px; color:gray; margin:0;">Image actuelle :</p>
            <img src="uploads/<?= htmlspecialchars($annonce['image_path']) ?>" width="100" 
            style="border-radius:5px; margin-bottom:10px;">
            <input type="file" name="image">
            <button type="submit" style="padding:15px; background:#ff6e14; color:white; border:none; border-radius:8px; 
            font-weight:bold; cursor:pointer;">Enregistrer les modifications</button>
        </form>

        <form action="/Modex/public/index.php?page=annonce&action=delete&id=<?= $annonce['id'] ?>" 
      method="POST" 
      onsubmit="return confirm('Voulez-vous vraiment supprimer cette annonce ?');">
    
    <button type="submit" class="btn btn-danger w-100 mt-3" 
    style="padding:15px; background:#dc3545; color:white; border:none; border-radius:8px; 
            font-weight:bold; cursor:pointer; margin-top:20px;">
        🗑️ Supprimer l'annonce
    </button>
</form>

    </div>
</div>
=======
<?php require __DIR__ . '/../layouts/header.php'; ?>

<form action="/Modex/public/index.php?page=annonce&action=edit&id=<?= $annonce['id'] ?>" method="POST" enctype="multipart/form-data">
    <input type="text" name="title" value="<?= htmlspecialchars($annonce['title']) ?>">
    <textarea name="description"><?= htmlspecialchars($annonce['description']) ?></textarea>
    <input type="number" name="price" value="<?= $annonce['price'] ?>">
<input type="file" name="image">
     <img src="uploads/<?= htmlspecialchars($annonce['image_path']) ?>" alt="Image actuelle" width="150">
     <p>Laisser vide pour conserver l'image actuelle</p>
   
    <button type="submit">Enregistrer</button>
</form>
>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
