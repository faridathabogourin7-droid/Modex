<?php require __DIR__ . '/../layouts/header.php'; ?>

<?php if (!isset($annonces) || empty($annonces)): ?>
    <p>Aucune annonce disponible</p>
<?php else: ?>

<h2>Les annonces</h2>


<form id="searchForm">
    <input type="text" name="search" placeholder="Rechercher...">
    <select name="sort">
        <option value="">-- Trier --</option>
        <option value="price_asc">Prix ↑</option>
        <option value="price_desc">Prix ↓</option>
    </select>
</form>

<div id="results">
    <?php require __DIR__ . '/partials/list_items.php'; ?>
</div>




<div class="grid">
<?php foreach ($annonces as $a): ?>
    <div class="card">
        <h3><?= htmlspecialchars($a['title']) ?></h3>
        <p><?= htmlspecialchars($a['price']) ?> €</p>
        <img src="/Modex/public/uploads/<?= htmlspecialchars($a['image_path']) ?>" 
     alt="Image de l'annonce" 
     width="200">


        <a href="/Modex/public/index.php?page=message&action=conversation&ad_id=<?= $a['id'] ?>&receiver_id=<?= $a['user_id'] ?>">
    💬 Contacter
</a>

<a href="/Modex/public/index.php?page=favori&action=add&id=<?= $a['id'] ?>">
    ❤️ Favori
</a>

<a href="/Modex/public/index.php?page=annonce&action=show&id=<?= $a['id'] ?>">
    Voir détails
</a>
<?php if (isset($_SESSION['user']) && $a['user_id'] == $_SESSION['user']['id']): ?>

    <a href="/Modex/public/index.php?page=annonce&action=edit&id=<?= $a['id'] ?>">
        ✏️ Modifier
    </a>

    <a href="/Modex/public/index.php?page=annonce&action=delete&id=<?= $a['id'] ?>" 
       onclick="return confirm('Supprimer cette annonce ?')">
        🗑️ Supprimer
    </a>

<?php endif; ?>

    </div>
<?php endforeach; ?>
</div>

<?php endif; ?>
<?php require __DIR__ . '/../layouts/footer.php'; ?>