<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

use Bungalows\Utils\Annulation;

// Libellé, arrivée, annulation, net, versé,
// pourcentage attendu, pénalité, remboursement, reste dû.
$cas = [
    [
        'Hors saison : 14 jours',
        '2027-01-10',
        '2026-12-27',
        456000,
        137000,
        0,
        0,
        137000,
        0
    ],

    [
        'Hors saison : 7 jours',
        '2027-01-10',
        '2027-01-03',
        456000,
        137000,
        30,
        136800,
        200,
        0
    ],

    [
        'Hors saison : 5 jours',
        '2027-01-10',
        '2027-01-05',
        456000,
        137000,
        70,
        319200,
        0,
        182200
    ],

    [
        'Haute saison : 28 jours',
        '2027-08-10',
        '2027-07-13',
        1458000,
        438000,
        0,
        0,
        438000,
        0
    ],

    [
        'Haute saison : 14 jours',
        '2027-08-10',
        '2027-07-27',
        1458000,
        438000,
        30,
        437400,
        600,
        0
    ],

    [
        'Haute saison : 4 jours',
        '2027-08-10',
        '2027-08-06',
        1458000,
        438000,
        70,
        1020600,
        0,
        582600
    ],

    [
        'Haute saison : 3 jours',
        '2027-08-10',
        '2027-08-07',
        1458000,
        438000,
        100,
        1458000,
        0,
        1020000
    ],

    [
        'Arrivée dépassée',
        '2027-01-10',
        '2027-01-11',
        456000,
        137000,
        100,
        456000,
        0,
        319000
    ],

    [
        'Haute saison en janvier : 14 jours',
        '2027-01-05',
        '2026-12-22',
        100000,
        30000,
        30,
        30000,
        0,
        0
    ],

    [
        'Hors saison dès le 6 janvier : 14 jours',
        '2027-01-06',
        '2026-12-23',
        100000,
        30000,
        0,
        0,
        30000,
        0
    ],
];

$echecs = 0;

foreach (
    $cas as [
        $libelle,
        $arrivee,
        $annulation,
        $net,
        $verse,
        $pourcentage,
        $penalite,
        $remboursement,
        $reste
    ]
) {
    $attendu = [
        'pourcentage' => $pourcentage,
        'penalite' => $penalite,
        'remboursement' => $remboursement,
        'reste_du' => $reste,
    ];

    $obtenu = Annulation::calculAnnulation(
        $arrivee,
        $annulation,
        $net,
        $verse
    );

    $ok = true;

    foreach ($attendu as $cle => $valeur) {
        if (($obtenu[$cle] ?? null) !== $valeur) {
            $ok = false;
        }
    }

    echo ($ok ? 'OK' : 'ECHEC') . " : $libelle\n";

    if (!$ok) {
        $echecs++;
        echo 'Attendu : ' . json_encode($attendu) . "\n";
        echo 'Obtenu  : ' . json_encode($obtenu) . "\n";
    }
}

exit($echecs === 0 ? 0 : 1);
