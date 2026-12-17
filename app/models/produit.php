<?php
function tous_les_produits(): array
{
    return Flight::db()->query('SELECT * FROM produit ORDER BY categorie_id, id')->fetchAll();
}

function produits_par_categorie(int $idCategorie): array
{
    $st = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id');
    $st->execute([$idCategorie]);
    return $st->fetchAll();
}

function derniers_produits(int $idCategorie, int $limite): array
{
    $st = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id DESC LIMIT ?');
    $st->bindValue(1, $idCategorie, PDO::PARAM_INT);
    $st->bindValue(2, $limite, PDO::PARAM_INT);
    $st->execute();
    return $st->fetchAll();
}

function fiche_produit(int $id): ?array
{
    $st = Flight::db()->prepare(
        'SELECT produit.*, categorie.nom AS categorie_nom
         FROM produit JOIN categorie ON categorie.id = produit.categorie_id
         WHERE produit.id = ?'
    );
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

/** Autres produits, ceux de la même catégorie en premier. */
function produits_similaires(int $id, int $categorieId, int $limite): array
{
    $st = Flight::db()->prepare(
        'SELECT * FROM produit WHERE id != ?
         ORDER BY (categorie_id = ?) DESC, id DESC LIMIT ?'
    );
    $st->bindValue(1, $id, PDO::PARAM_INT);
    $st->bindValue(2, $categorieId, PDO::PARAM_INT);
    $st->bindValue(3, $limite, PDO::PARAM_INT);
    $st->execute();
    return $st->fetchAll();
}
