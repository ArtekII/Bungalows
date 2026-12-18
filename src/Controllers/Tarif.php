<?php
declare(strict_types=1);
namespace Bungalows\Controllers;
use DateTimeImmutable;
use DateTimeZone;

final class Tarif
{
    /** Liste des nuits (dates du soir) : départ exclu. */
    public static function nuits(string $arrivee, string $depart): array
    {
        $d = new DateTimeImmutable($arrivee, new DateTimeZone('UTC'));
        $nuits = [];
        while ($d->format('Y-m-d') < $depart) {
            $nuits[] = $d->format('Y-m-d');
            $d = $d->modify('+1 day');
        }
        return $nuits;
    }

    /** R5 : coefficient de saison (100, 120 ou 150) pour une nuit. */
    public static function saison(string $nuit): int
    {
        $md = substr($nuit, 5); // "MM-JJ"
        if (($md >= '07-15' && $md <= '09-15') || $md >= '12-15' || $md <= '01-05') {
            return 150;
        }
        if (($md >= '05-01' && $md <= '07-14') || ($md >= '09-16' && $md <= '11-30')) {
            return 120;
        }
        return 100;
    }

    /** R6 : prix d'une nuit, arrondi à l'ariary le plus proche (0,5 vers le haut). */
    public static function prixNuit(int $base, string $nuit): int
    {
        $weekend = self::estWeekend($nuit) ? 120 : 100;
        return intdiv($base * self::saison($nuit) * $weekend + 5000, 10000);
    }

    public static function estWeekend(string $nuit): bool
    {
        return in_array((new DateTimeImmutable($nuit, new DateTimeZone('UTC')))->format('N'), ['5', '6'], true);
    }

    public static function nomJour(string $nuit): string
    {
        $noms = [
            '1' => 'lundi',
            '2' => 'mardi',
            '3' => 'mercredi',
            '4' => 'jeudi',
            '5' => 'vendredi',
            '6' => 'samedi',
            '7' => 'dimanche'
        ];
        return $noms[(new DateTimeImmutable($nuit, new DateTimeZone('UTC')))->format('N')];
    }

    /** R7 : séjour minimal. */
    public static function sejourMinimal(array $nuits): int
    {
        $haute = false;
        foreach ($nuits as $n) {
            $md = substr($n, 5);
            if ($md >= '12-24' || $md <= '01-01') {
                return 5;
            }
            if (self::saison($n) === 150) {
                $haute = true;
            }
        }
        return $haute ? 3 : 1;
    }

    /** R8 à R12 : le devis complet. Tout est en entiers. */
    public static function devis(int $base, string $arrivee, string $depart, int $adultes, int $termines, string $jour): array
    {
        $nuits = self::nuits($arrivee, $depart);
        $nb = count($nuits);

        $detail = [];
        $sousTotal = 0;
        $haute = false;
        foreach ($nuits as $n) {
            $prix = self::prixNuit($base, $n);
            $detail[] = [$n, $prix, self::saison($n), self::estWeekend($n)];
            $sousTotal += $prix;
            if (self::saison($n) === 150) {
                $haute = true;
            }
        }

        // R8 + R9 + R10 : on retient la plus forte ; à égalité, la longue durée
        $longue = $nb >= 14 ? 15 : ($nb >= 7 ? 10 : 0);
        $fidelite = $haute ? 0 : ($termines >= 5 ? 8 : ($termines >= 2 ? 5 : 0));
        if ($longue >= $fidelite) {
            $pct = $longue;
            $type = $longue > 0 ? 'longue durée' : 'aucune';
        } else {
            $pct = $fidelite;
            $type = 'fidélité';
        }
        $remise = intdiv($sousTotal * $pct + 50, 100);
        $net = $sousTotal - $remise;

        // R11 : taxe de séjour, sur 7 nuits au plus
        $taxe = 2000 * $adultes * min($nb, 7);

        // R12 : acompte
        $utc = new DateTimeZone('UTC');
        $avant = (new DateTimeImmutable($jour, $utc))->diff(new DateTimeImmutable($arrivee, $utc))->days;
        $acompte = $avant < 7
            ? $net
            : min($net, intdiv($net * 30 + 99999, 100000) * 1000);

        return [
            'nb' => $nb,
            'detail' => $detail,
            'sous_total' => $sousTotal,
            'pourcentage' => $pct,
            'type_remise' => $type,
            'remise' => $remise,
            'net' => $net,
            'taxe' => $taxe,
            'total' => $net + $taxe,
            'acompte' => $acompte,
        ];
    }
}
