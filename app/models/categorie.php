<?php
function liste_categories(): array
{
    return Flight::db()->query('SELECT * FROM categorie ORDER BY id')->fetchAll();
}

function trouver_categorie(int $id): ?array
{
    $st = Flight::db()->prepare('SELECT * FROM categorie WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}
