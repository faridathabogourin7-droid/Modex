<<<<<<< HEAD
<main style="max-width:1200px; margin:0 auto; padding: 20px;">

    <!-- 🔍 BARRE DE RECHERCHE -->
    <section style="background: white; padding: 20px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
        
        <form id="searchForm" style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
            
            <input type="hidden" name="page" value="annonce">

            <input 
                type="text" 
                name="search" 
                placeholder="Rechercher..." 
                value="<?= htmlspecialchars(get('search') ?? '') ?>"
                style="flex:1; padding: 12px; border: 1px solid #ddd; border-radius: 8px;"
            >

            <select name="sort" style="padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                <option value="latest" <?= (get('sort') == 'latest') ? 'selected' : '' ?>>Plus récents</option>
                <option value="price_asc" <?= (get('sort') == 'price_asc') ? 'selected' : '' ?>>Prix croissant</option>
                <option value="price_desc" <?= (get('sort') == 'price_desc') ? 'selected' : '' ?>>Prix décroissant</option>
            </select>

            <button type="submit" style="background: #ff6e14; color: white; border: none; padding: 12px 25px; border-radius: 8px; font-weight: bold; cursor: pointer;">
                Rechercher
            </button>

        </form>

    </section>

    <!-- 🧱 RESULTATS -->
    <h2 style="border-left:5px solid #ff6e14; padding-left:15px; margin-bottom:30px;">
        Toutes les annonces
    </h2>

    <div id="results" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(280px, 1fr)); gap:25px;">
        
        <?php require __DIR__ . '/partials/list_items.php'; ?>

    </div>

</main>

<!-- ⚡ AJAX -->
<script src="/Modex/public/js/search.js"></script>
=======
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
>>>>>>> 67482e84a96a055b6073c78b4237e2450d8c116b
