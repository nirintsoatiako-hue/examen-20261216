# Journal de travail – TP Préparation Examen (sujet B : coopérative de tracteurs)

> Fichier à remplir **en parallèle** du travail et à rendre avec le projet.
> Renseigner chaque section au fur et à mesure, sans attendre la fin. Les heures sont notées au moment réel de l'action.

---

## 1. Identification du groupe

| Champ | Valeur |
|---|---|
| Promotion | DSP06 |
| Groupe (numéro ou nom) | Tiako ; Mialy |
| Lien du dépôt Git | git@github.com:nirintsoatiako-hue/examen-20261216.git |
| SGBD choisi (MySQL ou PostgreSQL) | MySQL |
| Heure de début du TP | 08:28|
| Heure de fin du TP | |

### Membres du binôme

| Nom et prénom | Numéro d'étudiant | Adresse e-mail | Compte Git |
|---|---|---|---|
| Étudiant 1 | 4736|nirintsoatiako@gmail.com |Tiako Nirintsoa ANDRIAMAHEFARIVO|
| Étudiant 2 | 5084|harivelomialy22@gmail.com |Harivelo Sarobidy Mialy Randriamahazomanana|

---

## 2. Répartition du travail

Indiquer pour chaque étape le responsable principal, l'heure de début et l'heure de fin.

| Étape | Responsable (E1, E2 ou les deux) | Début | Fin | Terminée (oui, non, partielle) |
|---|---|---|---|---|
| 1. Conception et base de données | Mialy | 08:40 | 08:57 | oui |
| 2. Requêtes SQL : activité et bénéfices | Tiako | 08:57 | 09:52 | oui |
| 3. Pannes et disponibilité | Mialy | | | |
| 4. Salaire et pourcentages modifiables | | | | |
| 5. Application web (3 pages) |  | | | |
| Bonus : interventions les plus rentables | | | | |
| Bonus : taux de pannes mensuel | | | | |

### Commits principaux

| Heure | Auteur | Message du commit | Étape concernée |
|---|---|---|---|
| 09:25 |  Tiako | bases et requetes | |
|09:52 | Tiako | insert donne  | |
| 10:23| Mialy| 3.2 Schéma  | |
| 10:23| Mialy |création et données | |

---

## 3. Étape 1 – Conception et base de données

### 3.1 Tables identifiées

| Table | Rôle | Colonnes principales |
|---|---|---|
| tracteur | tracteurs | id, immatriculation, nom, recette_min |
| chauffeur | chauffeurs | id, nom |
| parcelle | parcelles des clients | id, nom, client, surface_ha |
| journee | couple tracteur et chauffeur d'un jour | id, jour, tracteur_id, chauffeur_id, recette_min |
| intervention | travail réalisé | id, journee_id, parcelle_id, debut, fin, recette, gasoil |
| panne | période d'indisponibilité | id, tracteur_id, date_debut, date_fin |
| taux_salaire | pourcentages datés | date_effet, taux_bas, taux_haut |


### 3.2 Schéma (MCD ou MLD)

Coller ici le schéma (image ou texte) :

```
TRACTEUR     (id PK, immatriculation, nom, recette_min)
CHAUFFEUR    (id PK, nom)
PARCELLE     (id PK, nom, client, surface_ha)
JOURNEE      (id PK, jour, #tracteur_id, #chauffeur_id, recette_min)
INTERVENTION (id PK, #journee_id, #parcelle_id, debut, fin, recette, gasoil)
PANNE        (id PK, #tracteur_id, date_debut, date_fin)
TAUX_SALAIRE (date_effet PK, taux_bas, taux_haut)

```

### 3.3 Choix de conception à justifier

- Où est enregistré le couple chauffeur et tracteur pour une journée ?
  Réponse : Dans la table journee, avec UNIQUE(jour, tracteur_id) et UNIQUE(jour, chauffeur_id)
- Comment est modélisée la panne (période avec date de début et date de fin) ?
  Réponse : date_debut et date_fin, bornes incluses ; date_fin NULL = panne en cours
- Où est stocké le montant de recette minimum par tracteur ?
  Réponse : Dans tracteur.recette_min, copié dans journee.recette_min pour protéger l'historique
- Où sont stockés les pourcentages de salaire (6 % et 20 %) ?
  Réponse : Dans taux_salaire, une ligne par date d'effet

### 3.4 Script de création et données de test

Fichiers du dépôt : `sql/` (indiquer les noms)

```sql
CREATE TABLE tracteur (
  id INT AUTO_INCREMENT PRIMARY KEY,
  immatriculation VARCHAR(20) NOT NULL UNIQUE,
  nom VARCHAR(50) NOT NULL,
  recette_min INT NOT NULL
);

CREATE TABLE chauffeur (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(80) NOT NULL
);

CREATE TABLE parcelle (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(80) NOT NULL,
  client VARCHAR(80) NOT NULL,
  surface_ha DECIMAL(6,2) NOT NULL 
);

CREATE TABLE journee (
  id INT AUTO_INCREMENT PRIMARY KEY,
  jour DATE NOT NULL,
  tracteur_id INT NOT NULL,
  chauffeur_id INT NOT NULL,
  recette_min INT NOT NULL,
  UNIQUE (jour, tracteur_id),
  UNIQUE (jour, chauffeur_id),
  FOREIGN KEY (tracteur_id) REFERENCES tracteur(id),
  FOREIGN KEY (chauffeur_id) REFERENCES chauffeur(id)
);

CREATE TABLE intervention (
  id INT AUTO_INCREMENT PRIMARY KEY,
  journee_id INT NOT NULL,
  parcelle_id INT NOT NULL,
  debut DATETIME NOT NULL,
  fin DATETIME NOT NULL,
  recette INT NOT NULL 
  gasoil INT NOT NULL 

  FOREIGN KEY (journee_id) REFERENCES journee(id),
  FOREIGN KEY (parcelle_id) REFERENCES parcelle(id)
);

CREATE TABLE panne (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tracteur_id INT NOT NULL,
  date_debut DATE NOT NULL,
  date_fin DATE NULL,

  FOREIGN KEY (tracteur_id) REFERENCES tracteur(id)
);

CREATE TABLE taux_salaire (
  date_effet DATE PRIMARY KEY,
  taux_bas DECIMAL(5,2) NOT NULL CHECK (taux_bas BETWEEN 0 AND 100),
  taux_haut DECIMAL(5,2) NOT NULL CHECK (taux_haut BETWEEN 0 AND 100)
);

```

Jeu de données : nombre de tracteurs, de chauffeurs, d'interventions, de jours couverts.

---

## 4. Étape 2 – Requêtes SQL : activité et bénéfices

### Demande 1 – Liste par jour des tracteurs et du chauffeur (hectares, recette, gasoil)

```
SELECT jour, tracteur, chauffeur, hectares, recette, gasoil
FROM v_journee ORDER BY jour, tracteur;

```

Résultat obtenu (copie du tableau ou capture) :

```
jour       | tracteur        | chauffeur | hectares | recette | gasoil
2026-12-10 | John Deere      | Randria   | 4.00     | 450000  | 105000
2026-12-10 | Kubota          | Rabe      | 4.50     | 450000  | 120000
2026-12-10 | Massey Ferguson | Rakoto    | 6.50     | 630000  | 150000
2026-12-11 | Kubota          | Randria   | 6.50     | 660000  | 160000
2026-12-11 | Massey Ferguson | Rabe      | 4.50     | 450000  | 120000
2026-12-14 | John Deere      | Rakoto    | 5.50     | 380000  | 100000
2026-12-14 | Massey Ferguson | Randria   | 5.50     | 530000  | 135000

```

Difficultés rencontrées : Au début, je cherchais les hectares dans la table intervention, mais ils sont
dans la table parcelle. J'ai donc dû relier les tables entre elles, puis
utiliser GROUP BY pour avoir un total par jour et par tracteur.

### Demande 2 – Total du bénéfice par tracteur

```
SELECT t.id, t.nom, COALESCE(SUM(i.recette - i.gasoil), 0) AS benefice
FROM tracteur t
LEFT JOIN journee j ON j.tracteur_id = t.id
LEFT JOIN intervention i ON i.journee_id = j.id
GROUP BY t.id, t.nom ORDER BY t.id;
```

Résultat obtenu : 
<br>
id | nom             | benefice
1  | Massey Ferguson | 1205000
2  | Kubota          |  830000
3  | John Deere      |  625000

```
Massey Ferguson | 1205000
Kubota          |  830000
John Deere      |  625000

```

Vérification manuelle d'au moins un total (calcul à la main) :
Massey Ferguson : bénéfice = recette - gasoil
<br>
10/12 : (250000 + 380000) - (60000 + 90000)  = 630000 - 150000 = 480000

### Demande 3 – Total du bénéfice par jour

```


```

Résultat obtenu :

```text

```

---

## 5. Étape 3 – Pannes et disponibilité

### Demande 4 – Tracteurs disponibles à une date donnée

Dates testées (au moins une date avec panne, une date sans panne, une date en limite de période) :

| Date testée | Tracteurs attendus | Tracteurs obtenus | Conforme |
|---|---|---|---|
| 2026-12-05 (sans panne) | les 3 | les 3 | oui |
| 2026-12-11 (John Deere en panne) | Massey, Kubota | Massey, Kubota | oui |
| 2026-12-12 (fin de période) | Massey, Kubota | Massey, Kubota | oui |
| 2026-12-13 (lendemain de la fin) | les 3 | les 3 | oui |

```
SELECT t.id, t.nom FROM tracteur t
WHERE NOT EXISTS (
  SELECT 1 FROM panne p
  WHERE p.tracteur_id = t.id
    AND p.date_debut <= '2026-12-11'
    AND (p.date_fin IS NULL OR p.date_fin >= '2026-12-11'))
ORDER BY t.id;

```

---

## 6. Étape 4 – Salaire des chauffeurs

### Demande 5 – Salaire journalier de chaque chauffeur

Règle appliquée : 20 % si recette journalière ≥ recette minimum, 6 % sinon.

```sql

```

Résultat obtenu :

```text

```

### Modification des pourcentages

Méthode choisie pour conserver les anciens salaires corrects (historique, date d'effet, autre) :

Schéma de la table des pourcentages :

```sql

```

Test réalisé (avant et après modification) :

| Chauffeur | Jour | Salaire avant modification | Salaire après modification | Identique pour les anciens jours |
|---|---|---|---|---|
| | | | | |
| | | | | |

---

## 7. Étape 5 – Application web (PHP Flight MVC)

### 7.1 Structure du projet

| Élément | Fichier ou dossier |
|---|---|
| Fichier de routes | |
| Contrôleurs | |
| Modèles ou accès base de données | |
| Vues | |
| Configuration de la base | |

### 7.2 Pages réalisées

| Page | Route | Contrôleur et méthode | Réalisée (oui, non, partielle) | Responsable |
|---|---|---|---|---|
| Saisie d'une intervention | | | | |
| Liste par jour avec filtre sur la date | | | | |
| Salaire journalier et modification des pourcentages | | | | |

### 7.3 Captures d'écran

Ajouter les images dans le dossier `captures/` du dépôt et les référencer :

- Saisie d'une intervention : `![saisie](captures/saisie.png)`
- Liste par jour : `![liste](captures/liste.png)`
- Salaire : `![salaire](captures/salaire.png)`

### 7.4 Fonctionnalités non terminées ou limites connues

-
-

---

## 8. Bonus (si le temps le permet)

### Interventions les plus rentables par jour

```sql

```

### Taux de pannes par mois (en pourcentage, 22 jours de travail par mois)

```sql

```

---

## 9. Usage de l'IA

Lister **chaque** prompt utilisé (assistant IA, moteur de recherche, forum), sans en omettre.

| N° | Heure | Étudiant | Outil | Prompt envoyé (copie intégrale) | Utilisation de la réponse (reprise telle quelle, adaptée, rejetée) |
|---|---|---|---|---|---|
| 1 | | | | | |
| 2 | | | | | |
| 3 | | | | | |

### Exemple de réponse de l'IA corrigée ou rejetée

Décrire un cas où la réponse proposée était fausse ou inadaptée, et la correction apportée :

---

## 10. Bilan

### Fonctionnalités opérationnelles

-

### Points bloquants restants

-

### Apprentissages principaux (3 lignes maximum par étudiant)

- Étudiant 1 :
- Étudiant 2 :

### Déclaration

Nous déclarons que chaque membre du binôme peut expliquer l'ensemble du code et des requêtes rendus.

Signatures (noms) : 
