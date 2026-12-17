<?php
/** Échappe un texte avant de l'afficher dans du HTML. */
function e($texte): string
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

/** Rendu commun : header + contenu + footer injectés dans le layout. */
function page(string $vue, array $donnees = []): void
{
    $donnees['categories'] = liste_categories();
    $donnees['active'] = $donnees['active'] ?? null;

    Flight::render('partials/header', $donnees, 'header');
    Flight::render('partials/footer', $donnees, 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $donnees['titre'] ?? 'Boutique']);
}
