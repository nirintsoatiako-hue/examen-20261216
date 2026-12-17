<div class="annonce">Nouvelle collection disponible en boutique</div>
<header class="section entete">
  <a href="/" class="logo">Hexa<em>shop</em></a>
  <nav class="menu">
    <a href="/">Accueil</a>
    <?php foreach ($categories as $c): ?>
      <a href="/categorie/<?= (int) $c['id'] ?>" class="<?= $active === (int) $c['id'] ? 'actif' : '' ?>"><?= e($c['nom']) ?></a>
    <?php endforeach; ?>
    <a href="/produits">Produits</a>
    <a href="#contact">À propos</a>
    <a href="#contact">Contact</a>
  </nav>
  <button type="button" class="bouton bouton-contour">Panier</button>
</header>
