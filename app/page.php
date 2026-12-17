<?php

function e($texte): string
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}


function page(string $vue, array $donnees = []): void
{
    $donnees['categories'] = liste_categories();
    $donnees['active'] = $donnees['active'] ?? null;

    Flight::render('partials/header', $donnees, 'header');
    Flight::render('partials/footer', $donnees, 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $donnees['titre'] ?? 'Boutique']);
}



## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe | DSP06|
| Date du TD | 17/12/2026 |
| Dépôt Git (URL) |  |
| Branche rendue | `main` |
| Dernier commit rendu (hash) | |
| Lien vers le dépôt public ou accès donné à l'enseignant | |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 | ANDRIAMAHEFARIVO| Tiako Nirintsoa |4736 |nirintsoatiako@gmail.com  | nirintsoatiako-hue |
| 2 | RANDRIAMAHAZOMANANA| Harivelo Sarobidy Mialy  | 5084 | harivelomialy22@gmail.com| harivelomialy22-beep |
