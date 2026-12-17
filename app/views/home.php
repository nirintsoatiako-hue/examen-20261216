<section class="section banniere grille">
  <div>
    <h1>S'habiller, <em>simplement.</em></h1>
    <p class="intro">Des pièces pensées pour durer, pour toute la famille.</p>
    <a href="/produits" class="bouton">Voir les produits</a>
  </div>
  <img class="arche" src="/assets/images/left-banner-image.jpg" alt="Collection">
</section>

<div class="bande">
  <?php foreach ($categories as $c): ?>
    <a href="/categorie/<?= (int) $c['id'] ?>"><?= e($c['nom']) ?></a>
  <?php endforeach; ?>
</div>

<section class="section">
  <h2>Quatre façons de <em>s'habiller</em></h2>
  <div class="grille vignettes">
    <?php foreach ($categories as $i => $c): ?>
      <a class="vignette" href="/categorie/<?= (int) $c['id'] ?>">
        <img class="arche" src="/assets/images/<?= e($c['image']) ?>" alt="<?= e($c['nom']) ?>">
        <span class="numero"><?= sprintf('%02d', $i + 1) ?></span>
        <h3><?= e($c['nom']) ?></h3>
        <p><?= e($c['description']) ?></p>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<section class="section" id="nouveautes">
  <h2>Les <em>nouveautés</em></h2>
  <?php foreach ($categories as $c): ?>
    <?php if (empty($nouveautes[$c['id']])) continue; ?>
    <div class="titre-bloc">
      <h3><?= e($c['nom']) ?></h3>
      <a class="lien" href="/categorie/<?= (int) $c['id'] ?>">Tout voir</a>
    </div>
    <div class="grille cartes cartes-accueil">
      <?php foreach ($nouveautes[$c['id']] as $p) include __DIR__ . '/partials/carte.php'; ?>
    </div>
  <?php endforeach; ?>
</section>

<section class="maroquinerie">
  <div class="section grille">
    <div>
      <h2><em>Maroquinerie</em></h2>
      <p>Des sacs et des petits détails qui complètent une tenue.</p>
      <a href="/produits" class="bouton">Découvrir</a>
    </div>
    <img src="/assets/images/baner-right-image-01.jpg" alt="Maroquinerie">
    <img src="/assets/images/explore-image-01.jpg" alt="Détail">
    <img src="/assets/images/explore-image-02.jpg" alt="Détail">
  </div>
</section>

<section class="section lettre">
  <h2>Lettre <em>d'information</em></h2>
  <form onsubmit="return false">
    <input type="email" placeholder="Votre adresse e-mail">
    <button class="bouton">S'inscrire</button>
  </form>
</section>
