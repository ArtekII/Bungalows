<?php

require __DIR__ . '/../../vendor/autoload.php';

use Bungalows\Models\Reservation;

$reservation = new Reservation(0, '', '', '', '', 0, 0);

$cas = [
    // Bungalow, arrivée, départ, disponibilité attendue
    [1, '2027-01-13', '2027-01-15', false],
    [1, '2027-01-16', '2027-01-18', true],
    [2, '2027-03-02', '2027-03-04', false],
    [2, '2027-02-27', '2027-03-01', true],
];

foreach ($cas as [$id, $arrivee, $depart, $attendu]) {
    $obtenu = $reservation->disponibilite($id, $arrivee, $depart);

    echo ($obtenu === $attendu ? 'OK' : 'ECHEC')
        . " : bungalow $id, $arrivee -> $depart\n";
}
