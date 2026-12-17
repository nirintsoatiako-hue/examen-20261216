<section class="section">
  <p class="ariane"><a href="/">Accueil</a> / <a href="/produits">Produits</a> / <?= e($produit['nom']) ?></p>
  <div class="grille fiche">
    <img class="fiche-photo" src="/<?= e($produit['photo']) ?>" alt="<?= e($produit['nom']) ?>">
    <div>
      <a class="surtitre" href="/categorie/<?= (int) $produit['categorie_id'] ?>"><?= e($produit['categorie_nom']) ?></a>
      <h1><?= e($produit['nom']) ?></h1>
      <p class="fiche-prix">$<?= number_format((float) $produit['prix'], 2, '.', '') ?></p>
      <p class="intro"><?= e($produit['description']) ?></p>
      <div class="quantite">
        <button type="button" id="moins" aria-label="Diminuer">−</button>
        <span id="qte">1</span>
        <button type="button" id="plus" aria-label="Augmenter">+</button>
      </div>
      <p>Total : <strong id="total">$<?= number_format((float) $produit['prix'], 2, '.', '') ?></strong></p>
    </div>
  </div>
</section>

<section class="section">
  <h2>Vous aimerez <em>aussi</em></h2>
  <div class="grille cartes cartes-liste">
    <?php foreach ($autres as $p) include __DIR__ . '/partials/carte.php'; ?>
  </div>
</section>

<script>
  var q = 1, price = <?= (float) $produit['prix'] ?>;
  function maj() {
    document.getElementById('qte').textContent = q;
    document.getElementById('total').textContent = '$' + (q * price).toFixed(2);
  }
  document.getElementById('moins').onclick = function () { if (q > 1) { q--; maj(); } };
  document.getElementById('plus').onclick = function () { q++; maj(); };
</script>
