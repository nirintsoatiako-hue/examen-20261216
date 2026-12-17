<?php
// Configuration de Flight et connexion à la base SQLite.
require_once dirname(__DIR__) . '/databases/init.php';

Flight::register('db', 'PDO', ['sqlite:' . dirname(__DIR__) . '/data/shop.db'], function (PDO $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');

    $tableExiste = $pdo->query(
        "SELECT 1 FROM sqlite_master WHERE type = 'table' AND name = 'categorie'"
    )->fetchColumn();
    if (!$tableExiste) {
        initialiser_base_boutique($pdo);
    }
});
