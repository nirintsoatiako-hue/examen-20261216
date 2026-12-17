<section class="section">
  <p class="ariane"><a href="/">Accueil</a> / <?= e($titre) ?></p>
  <h1><?= e($titre) ?></h1>
  <nav class="onglets">
    <a href="/produits" class="<?= $active === null ? 'actif' : '' ?>">Tout</a>
    <?php foreach ($categories as $c): ?>
      <a href="/categorie/<?= (int) $c['id'] ?>" class="<?= $active === (int) $c['id'] ? 'actif' : '' ?>"><?= e($c['nom']) ?></a>
    <?php endforeach; ?>
  </nav>

  <?php if (!$produits): ?>
    <p>Aucun produit pour le moment</p>
  <?php else: ?>
    <div class="grille cartes cartes-liste">
      <?php foreach ($produits as $p) include __DIR__ . '/partials/carte.php'; ?>
    </div>
  <?php endif; ?>
</section>
