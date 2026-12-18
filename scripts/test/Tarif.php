<?php
declare(strict_types=1);
require __DIR__ . '/../../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Controllers\ControleurDevis;   // adapte au namespace réel de ta classe

$db   = Base::ouvrir();
$ctrl = new ControleurDevis($db);
$ok = $ko = 0;

foreach ($db->query('SELECT * FROM reservation ORDER BY id') as $r) {
    // On rejoue chaque réservation du seed avec SA date de création comme « date du jour »
    $d = $ctrl->devis([
        'id_bungalow' => (int) $r['id_bungalow'],
        'email'       => $r['email'],
        'arrivee'     => $r['arrivee'],
        'depart'      => $r['depart'],
        'adultes'     => (int) $r['adultes'],
        'enfants'     => (int) $r['enfants'],
    ], $r['cree_le']);

    $attendu = [(int) $r['net'], (int) $r['taxe'], (int) $r['verse']];
    $obtenu  = [$d['net'], $d['taxe'], $d['acompte']];

    if ($attendu === $obtenu) {
        $ok++;
        echo "OK    #{$r['id']} {$r['nom_client']} {$r['arrivee']}\n";
    } else {
        $ko++;
        echo "ECHEC #{$r['id']} {$r['nom_client']} {$r['arrivee']}"
           . "  net/taxe/acompte attendus " . implode('/', $attendu)
           . "  obtenus " . implode('/', $obtenu) . "\n";
    }
}
echo "\n$ok OK, $ko ECHEC\n";