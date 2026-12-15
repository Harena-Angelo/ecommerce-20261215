<?php

/**
 * Rendu commun : header + contenu + footer injectés dans le layout.
 * Usage : page('home', ['titre' => 'Accueil']);
 */
function page(string $vue, array $donnees = []): void
{
    Flight::render('partials/header', [], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', [
        'titre'   => $donnees['titre']   ?? '',
        'scripts' => $donnees['scripts'] ?? [],
    ]);
}
