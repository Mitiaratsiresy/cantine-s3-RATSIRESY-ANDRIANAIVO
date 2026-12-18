<?php

declare(strict_types=1);

namespace App;

use DateTime;

class Prix
{
    public static function calculer(
        int $prixCouvert,
        int $couverts,
        string $dateJour,
        string $dateDebut,
        string $dateFin
    ): int {
        $jour = new DateTime($dateJour);
        $debut = new DateTime($dateDebut);
        $fin = new DateTime($dateFin);

        $nombreJours = (int) $debut->diff($fin)->format('%a') + 1;
        $ecart = (int) $jour->diff($debut)->format('%r%a');
        $repas = $couverts * $nombreJours;

        $montant = $repas * $prixCouvert;

        if ($ecart >= 2 && $ecart <= 4) {
            $montant = $montant + intdiv($montant * 10, 100);
        }

        if ($repas >= 100) {
            $montant = $montant - intdiv($montant * 10, 100);
        }

        return intdiv($montant + 99, 100) * 100;
    }
}
