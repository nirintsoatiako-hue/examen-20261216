# Journal de travail : TD E-commerce FlightPHP, partie 1 (site public)

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL-partie1.md`. La partie 2 aura son propre journal.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.
> Supprimer les lignes d'exemple (marquées *Exemple*) avant le rendu.

## Compréhension du sujet : sections 1 et 1.1

### 1. Objectif

La partie 1 consiste à transformer le template statique Hexashop en boutique dynamique avec FlightPHP. Les catégories, les produits et leurs photos devront être lus depuis une base SQLite. Les livrables prévus sont les pages d'accueil, de liste et de fiche produit, la base de données et son script SQL, ainsi que le dépôt Git accompagné de ce journal. Le backoffice est réservé à la partie 2.

### 1.1 Le template fourni

Le dossier `template/version-A/` contient trois pages HTML statiques : `index.html` (accueil), `products.html` (catalogue) et `single-product.html` (fiche Air Force 1 X), avec 19 images dans `assets/images/`. Les pages partagent le bandeau, l'en-tête et le pied de page. Les styles sont principalement écrits directement dans les attributs `style` plutôt que dans une feuille CSS ; les polices Fraunces et DM Sans proviennent de Google Fonts. Les couleurs de référence sont notamment le fond `#F5EFE6`, le texte `#1F1B16`, le terracotta `#B4472B` et l'olive `#4F5B3A`. Les chemins d'images du template sont relatifs et devront devenir des chemins absolus commençant par `/` dans le site.

Cette partie est une synthèse de lecture du sujet et des fichiers fournis ; elle a été rédigée avant le développement (voir le journal chronologique pour la suite).

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe | À compléter |
| Date du TD | 17/12/2026 (à confirmer) |
| Dépôt Git (URL) | À compléter — aucun dépôt Git n'est initialisé dans le dossier fourni |
| Branche rendue | `main` |
| Dernier commit rendu (hash) | Aucun — dépôt Git non initialisé |
| Lien vers le dépôt public ou accès donné à l'enseignant | À compléter après création du dépôt |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 | À compléter | À compléter | À compléter | À compléter | À compléter après configuration Git |
| 2 | À compléter ou supprimer si travail individuel | À compléter | À compléter | À compléter | À compléter après configuration Git |

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape de la partie 1 (étapes 0 à 3). Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, extraction du CSS (`style.css`), chemins `/assets/images` | À attribuer | IA (Claude) | en cours | Aucun |
| 1 | Table `categorie`, menu, bande, vignettes et footer issus de la base | À attribuer | IA (Claude) | en cours | Aucun |
| 2 | Table `produit`, page `/produits` et filtre par catégorie, nouveautés de l'accueil | À attribuer | IA (Claude) | en cours | Aucun |
| 3 | Fiche produit dynamique (prix, quantité et total), produits similaires | À attribuer | IA (Claude) | en cours | Aucun |

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail.

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
| 17/12/2026 | À compléter | À compléter | À compléter | Préparation (sections 1 et 1.1) | Lecture de l'objectif et analyse des trois pages statiques et des images du template ; aucune application FlightPHP n'a encore été créée. | `JOURNAL-DE-TRAVAIL-partie1.md` | Aucun — dépôt Git non initialisé | Partiel |
| 17/12/2026 | 09:30 | À compléter | À compléter (code généré par Claude) | 0 à 3 | Projet FlightPHP généré par l'IA : routes, modèles, vues, CSS, `schema.sql`, base SQLite. Routes et total testés par l'IA ; fidélité au template non vérifiée (dossier non fourni à l'IA). | `public/`, `app/`, `sql/`, `data/`, `composer.json` | Aucun | Partiel |

---

## 4. Journal des prompts (usage d'une IA)

Tout prompt envoyé à une IA (ChatGPT, Claude, Copilot, Gemini, etc.) est consigné ici, y compris les questions courtes. Le prompt est copié **tel quel**. Si aucune IA n'a été utilisée, l'écrire clairement : « Aucune IA utilisée ».

Un bloc par prompt. Copier le modèle.

### Prompt n° 1

- **Date et heure :** 17/12/2026, heure à compléter
- **Auteur :** À compléter
- **Outil et modèle :** GitHub Copilot — GPT-6 Luna
- **Étape concernée :** Lecture du sujet, sections 1 et 1.1, et journal de travail
- **Objectif visé :** Résumer l'objectif et le template fourni, puis consigner la séance dans le journal sans inventer les informations manquantes.

**Prompt envoyé :**

```text
TD-ecommerce-FlightPHP-partie1.pdf fait moi 1. Objectif et 1.1 Le template fourni juste et replire apres journal de travail aussi
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> Le sujet demande de convertir le template Hexashop en boutique dynamique FlightPHP/SQLite. Le template contient trois pages statiques, des styles en ligne, des polices Google Fonts et 19 images. Le journal a été prérempli avec les informations vérifiables ; les données personnelles, Git et les vérifications non effectuées restent à compléter.

**Utilisation de la réponse :** `utilisée après modification`

- **Modifications faites par l'étudiant et raison :** À compléter par l'étudiant. Pour l'instant, l'assistant a résumé les consignes et laissé les informations inconnues à compléter afin de ne rien inventer.
- **Vérification :** Lecture du PDF et du code HTML des trois pages. Aucune exécution du site ni comparaison dans le navigateur n'a été effectuée.
- **Fichier(s) et commit concernés :** `JOURNAL-DE-TRAVAIL-partie1.md` ; aucun commit (dépôt Git non initialisé).
- **Explication personnelle :** À rédiger par chaque étudiant avec ses propres mots ; aucun code applicatif n'a été produit dans cette séance.

### Prompt n° 2

- **Date et heure :** 17/12/2026, 09:30
- **Auteur :** À compléter
- **Outil et modèle :** Claude — Claude Sonnet 5.5
- **Étape concernée :** 0 à 3
- **Objectif visé :** Réaliser le TD à partir du sujet (PDF) et du journal joints.

**Prompt envoyé** (avec les deux fichiers joints : ce journal et `TD-ecommerce-FlightPHP-partie1.pdf`) :

```text
fait le devoir?
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> Projet FlightPHP complet pour les étapes 0 à 3 (routes, requêtes préparées, vues, CSS, schéma et base SQLite). Images et pages du template non fournies : mise en page reconstituée d'après le sujet. Journal mis à jour.

**Utilisation de la réponse :** À compléter (telle quelle, modifiée ou rejetée)

- **Modifications faites par l'étudiant et raison :** À compléter.
- **Vérification :** Par l'IA : codes HTTP 200/404 des routes, nombre de cartes, catégorie vide, total de la fiche. Test avec FlightPHP cloné depuis GitHub, sans `composer install`. À refaire par l'étudiant.
- **Fichier(s) et commit concernés :** `public/`, `app/`, `sql/`, `data/`, `composer.json` ; aucun commit.
- **Explication personnelle :** À rédiger par chaque étudiant.

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit |
|---|---|---|---|---|
| 1 | À compléter | Préparation, sections 1 et 1.1 | Modifiée | Aucun |
| 2 | À compléter | 0 à 3 | À compléter | Aucun |

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
| 17/12/2026 | À compléter | Préparation | Impossible de renseigner un commit ou une URL Git. | Aucun dossier `.git` présent à la racine du dossier fourni. | Initialiser le dépôt puis ajouter l'URL et les vrais hashes de commits. | Vérification locale de l'état Git |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

À faire à la fin du TD, après les commits de tous les membres. Aucun résultat n'est disponible car le dépôt Git n'est pas encore initialisé. Résultat attendu à coller ici :

```text
git shortlog -sne --all
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|
| À compléter | À compléter après `git shortlog` | À estimer honnêtement | À compléter |
| À compléter ou supprimer si travail individuel | À compléter après `git shortlog` | À estimer honnêtement | À compléter |

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/images/...` du template ont-ils été remplacés par `/assets/images/...` ? | Proposition à reformuler : un chemin relatif est résolu depuis l'URL courante et peut casser sur une route imbriquée. Le `/` initial indique que l'image se trouve depuis la racine du site. | À rédiger par le membre 2 avec ses propres mots. |
| Pourquoi les styles écrits en ligne dans les pages du template ont-ils été regroupés dans `style.css` avec des variables CSS ? | Proposition à reformuler : une feuille commune évite de répéter les mêmes styles et facilite les changements cohérents. Les variables permettent de réutiliser et modifier facilement la palette. | À rédiger par le membre 2 avec ses propres mots. |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | Proposition à reformuler après l'étape 1 : le paramètre est séparé du texte SQL, ce qui aide à protéger la requête contre l'injection SQL et à traiter correctement la valeur. | À rédiger par le membre 2 avec ses propres mots. |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | À compléter après le développement ; aucune partie applicative n'a encore été écrite. | À compléter par le membre 2 après le développement. |

---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | partiel | Code en place ; copier les images, tester `composer install`, comparer avec `index.html`. |
| 1 | partiel | Fonctionne en test ; à vérifier et comprendre par l'étudiant. |
| 2 | partiel | Fonctionne en test ; comparer avec `products.html`. Pagination facultative non faite. |
| 3 | partiel | Fonctionne en test ; comparer avec `single-product.html`. |

---

## 8. Liste de contrôle avant rendu

- [ ] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [ ] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [ ] Tous les membres ont des commits à leur nom
- [ ] Les messages de commit suivent le format `[etape-N] description courte`
- [ ] Le fichier `sql/schema.sql` crée la base et insère des données de test (catégories et produits)
- [ ] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [ ] Les pages d'accueil, de liste et de fiche sont fidèles à `index.html`, `products.html` et `single-product.html` (couleurs, polices, images)
- [ ] Les chemins des images et des feuilles CSS commencent par `/` et les styles sont dans `public/assets/css/`
- [ ] Les sections 2, 3, 4 et 6 sont remplies
- [ ] Chaque prompt IA figure dans la section 4, avec son auteur
- [ ] Les lignes d'exemple ont été supprimées
