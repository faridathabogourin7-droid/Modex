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
