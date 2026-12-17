<?php
// Point d'entrée unique : configuration et routes
if (PHP_SAPI === 'cli-server') {
    // Le serveur intégré de PHP sert directement les fichiers existants (CSS, images)
    $fichier = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($fichier)) {
        return false;
    }
}

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/init.php';
require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';
require __DIR__ . '/../app/page.php';
require __DIR__ . '/../app/controllers/BoutiqueController.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

BoutiqueController::enregistrerRoutes();

Flight::start();
