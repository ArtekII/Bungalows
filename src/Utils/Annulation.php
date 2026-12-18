<?php

namespace Bungalows\Utils;

use Bungalows\Dates;

final class Annulation
{
    public static function calculAnnulation(string $dateArrivee, string $dateAnnulation, int $montantNet, int $montantVerser): array
    {
        $nbrJour = (int) date_diff(
            date_create($dateAnnulation),
            date_create($dateArrivee)
        )->format('%r%a');

        $moisJour = Dates::moisJour($dateArrivee);

        $enHauteSaison =
            ($moisJour >= '07-15' && $moisJour <= '09-15')
            || $moisJour >= '12-15'
            || $moisJour <= '01-05';

        $facteur = $enHauteSaison ? 2 : 1;

        if ($nbrJour >= 14 * $facteur) {
            $pourcentage = 0;
        } elseif ($nbrJour >= 7 * $facteur) {
            $pourcentage = 30;
        } elseif ($nbrJour >= 2 * $facteur) {
            $pourcentage = 70;
        } else {
            $pourcentage = 100;
        }

        $penalite = (int) round(
            $montantNet * $pourcentage / 100,
            0,
            PHP_ROUND_HALF_UP
        );

        return [
            'pourcentage' => $pourcentage,
            'penalite' => $penalite,
            'remboursement' => max(0, $montantVerser - $penalite),
            'reste_du' => max(0, $penalite - $montantVerser),
        ];
    }
}
