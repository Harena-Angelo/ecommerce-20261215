<?php
// Point d'entrée unique (routes)
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/page.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

Flight::route('/', function () {
    page('home', ['titre' => 'Accueil']);
});

// Provisoire (étape 0) : vues vides, à remplir aux étapes 2 et 3
Flight::route('/categorie/@id:[0-9]+', function ($id) {
    page('produits', ['titre' => 'Produits']);
});

Flight::route('/produit/@id:[0-9]+', function ($id) {
    page('fiche', ['titre' => 'Fiche produit']);
});

Flight::start();
