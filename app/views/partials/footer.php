<footer id="contact" class="pied">
  <div class="section grille pied-grille">
    <div>
      <p class="logo">Hexa<em>shop</em></p>
      <p>Atelier éditorial : des vêtements choisis avec soin.</p>
    </div>
    <div>
      <h3>Boutique</h3>
      <?php foreach ($categories as $c): ?>
        <a href="/categorie/<?= (int) $c['id'] ?>"><?= e($c['nom']) ?></a>
      <?php endforeach; ?>
    </div>
    <div>
      <h3>Aide</h3>
      <a href="#contact">À propos</a>
      <a href="#contact">Contact</a>
    </div>
  </div>
</footer>
