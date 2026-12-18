<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Disponibilite;
use App\Prix;

Flight::set('flight.views.path', __DIR__ . '/../views');

function afficher($message, $type, $saisie, $dateJour)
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

function R1($pdo, $client, $menu, $couverts)
{
    if (mb_strlen($client) < 1 || mb_strlen($client) > 40) {
        return false;
    }

    if (!ctype_digit($couverts) || (int) $couverts < 1 || (int) $couverts > 50) {
        return false;
    }

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
    $stmt->execute([':code' => $menu]);

    return (int) $stmt->fetchColumn() > 0;
}

function lireDate($texte)
{
    $date = DateTime::createFromFormat('!Y-m-d', $texte);

    if ($date === false || $date->format('Y-m-d') !== $texte) {
        return null;
    }

    return $date;
}

function R2($debutTexte, $finTexte)
{
    $debut = lireDate($debutTexte);
    $fin = lireDate($finTexte);

    if ($debut === null || $fin === null) {
        return false;
    }

    $ecart = (int) $debut->diff($fin)->format('%r%a');

    return $ecart >= 0 && $ecart + 1 <= 5;
}

Flight::route('GET /', function () {
    afficher(null, 'succes', [], '2026-03-02');
});

Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();

    $client = trim($donnees['client'] ?? '');
    $menu = $donnees['menu'] ?? '';
    $couverts = trim($donnees['couverts'] ?? '');
    $dateDebut = $donnees['date_debut'] ?? '';
    $dateFin = $donnees['date_fin'] ?? '';
    $dateJour = $donnees['date_jour'] ?? '2026-03-02';

    // R1, R2, R3 puis R4 : le premier refus s'affiche seul, rien n'est enregistré.
    if (!R1($pdo, $client, $menu, $couverts)) {
        afficher('R1 : nom, menu ou nombre de couverts invalide.', 'erreur', $donnees, $dateJour);
        return;
    }

    if (!R2($dateDebut, $dateFin)) {
        afficher('R2 : dates invalides ou durée supérieure à 5 jours.', 'erreur', $donnees, $dateJour);
        return;
    }

    $erreur = Disponibilite::verifierDelai($dateJour, $dateDebut);
    if ($erreur !== '') {
        afficher($erreur, 'erreur', $donnees, $dateJour);
        return;
    }

    $erreur = Disponibilite::verifierDisponibilite($pdo, (int) $couverts, $dateDebut, $dateFin);
    if ($erreur !== '') {
        afficher($erreur, 'erreur', $donnees, $dateJour);
        return;
    }

    $stmtPrix = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
    $stmtPrix->execute([':code' => $menu]);
    $prixCouvert = (int) $stmtPrix->fetchColumn();

    $montant = Prix::calculer($prixCouvert, (int) $couverts, $dateJour, $dateDebut, $dateFin);

    $stmt = $pdo->prepare(
        "INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES (:client, :menu, :couverts, :date_debut, :date_fin, :montant, 'confirmee', :date_reservation)"
    );
    $stmt->execute([
        ':client' => $client,
        ':menu' => $menu,
        ':couverts' => (int) $couverts,
        ':date_debut' => $dateDebut,
        ':date_fin' => $dateFin,
        ':montant' => $montant,
        ':date_reservation' => $dateJour,
    ]);

    $montantAffiche = number_format($montant, 0, '', ' ');

    afficher('Réservation enregistrée. Montant : ' . $montantAffiche . ' Ar.', 'succes', [], $dateJour);
});

Flight::start();
