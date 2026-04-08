<!-- TOUS POUR WALAE-->
<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2>Publier une annonce</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Titre" required>
    <textarea name="description" placeholder="Description"></textarea>
    <input type="number" name="price" placeholder="Prix" required>
   <input type="file" name="image" accept="image/*"   required>
    <button type="submit">Publier</button>
</form>



<?php require __DIR__ . '/../layouts/footer.php'; ?>