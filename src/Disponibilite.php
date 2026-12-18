<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

class Disponibilite
{
    const CAPACITE_MAX = 120;
    const DELAI_MINIMUM = 2;

    public static function couvertsReserves(PDO $pdo, string $jour): int
    {
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <= :jour
               AND date_fin >= :jour"
        );
        $stmt->execute([':jour' => $jour]);

        return (int) $stmt->fetchColumn();
    }

    public static function verifierDelai(string $dateJour, string $dateDebut): string
    {
        $jour = new DateTime($dateJour);
        $debut = new DateTime($dateDebut);

        $ecart = (int) $jour->diff($debut)->format('%r%a');

        if ($ecart < self::DELAI_MINIMUM) {
            return "R3 : le premier jour doit être au moins " . self::DELAI_MINIMUM
                . " jours après la date du jour.";
        }

        return '';
    }

    public static function verifierDisponibilite(
        PDO $pdo,
        int $couverts,
        string $dateDebut,
        string $dateFin
    ): string {
        $jour = new DateTime($dateDebut);
        $dernier = new DateTime($dateFin);

        while ($jour <= $dernier) {
            $texteJour = $jour->format('Y-m-d');
            $dejaReserves = self::couvertsReserves($pdo, $texteJour);

            if ($dejaReserves + $couverts > self::CAPACITE_MAX) {
                return "R4 : pas assez de places le " . $texteJour . " ("
                    . $dejaReserves . " couverts déjà réservés + "
                    . $couverts . " demandés, maximum "
                    . self::CAPACITE_MAX . ").";
            }

            $jour->modify('+1 day');
        }

        return '';
    }
}
