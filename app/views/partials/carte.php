<a class="carte" href="/produit/<?= (int) $p['id'] ?>">
  <img src="/<?= e($p['photo']) ?>" alt="<?= e($p['nom']) ?>">
  <span class="carte-nom"><?= e($p['nom']) ?></span>
  <span class="carte-prix">$<?= number_format((float) $p['prix'], 2, '.', '') ?></span>
</a>
