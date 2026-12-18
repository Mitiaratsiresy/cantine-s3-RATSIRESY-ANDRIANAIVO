<?php

declare(strict_types=1);

// FICHIER DE TEST POUR T3 (R3 et R4) : à ne pas envoyer sur Git.
// Il remplace temporairement la route POST /reserver de ta binôme (T1).
// Il ne vérifie que R3 puis R4, et il N'ENREGISTRE RIEN : tu peux rejouer les cas sans refaire init-db.
//
// Lancer avec :  php -S localhost:8001 -t public public/index2.php
// Puis ouvrir :  http://localhost:8001

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Disponibilite;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Fonction qui affiche la page (pour ne pas recopier deux fois les mêmes lignes).
function afficherPage($message, $type, $saisie, $dateJour)
{
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
}

Flight::route('GET /', function () {
    afficherPage(null, 'succes', [], '2026-03-02');
});

Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();

    $couverts = (int) ($donnees['couverts'] ?? 0);
    $dateDebut = $donnees['date_debut'] ?? '';
    $dateFin = $donnees['date_fin'] ?? '';
    $dateJour = $donnees['date_jour'] ?? '2026-03-02';

    // Ici R1 et R2 ne sont pas vérifiées (c'est le travail de ta binôme).
    // On suppose donc que tu écris des dates correctes et un nombre de couverts correct.

    // R3 d'abord, puis R4 (même ordre que l'énoncé).
    $erreur = Disponibilite::verifierDelai($dateJour, $dateDebut);

    if ($erreur === '') {
        $erreur = Disponibilite::verifierDisponibilite($pdo, $couverts, $dateDebut, $dateFin);
    }

    if ($erreur !== '') {
        afficherPage($erreur, 'erreur', $donnees, $dateJour);
    } else {
        afficherPage('Accepté (test : rien n\'est enregistré).', 'succes', $donnees, $dateJour);
    }
});

Flight::start();
