<?php

declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';
ini_set('display_errors', '1');
error_reporting(E_ALL);
Flight::set('flight.handle_errors', false);


use Bungalows\Base;
use Bungalows\Controllers\ControleurDevis;
use Bungalows\Controllers\Tarif;
use Bungalows\Controllers\ControleurAnnulation;
use Bungalows\Models\Reservation;

date_default_timezone_set('Indian/Antananarivo');

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

function ar(int $n): string
{
    return number_format($n, 0, '', ' ') . ' Ar';
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn() => page());

Flight::route('POST /devis', function () {
    $saisie = demande();
    $jour = jourDuFormulaire();
    $ctrl = new ControleurDevis(Base::ouvrir());

    $refus = $ctrl->verifier($saisie, $jour);
    if ($refus) {
        page([
            'saisie' => $saisie,
            'resultat' => ['erreurs' => $refus],
            'message' => ['type' => 'erreur', 'texte' => 'Demande refusée'],
        ]);
        return;
    }

    $d = $ctrl->devis($saisie, $jour);
    page([
        'saisie' => $saisie,
        'resultat' => [
            'erreurs' => [],
            'lignes' => [
                ['Nombre de nuits', (string) $d['nb']],
                ['Sous-total des nuits', ar($d['sous_total'])],
                $d['pourcentage'] > 0
                    ? ['Remise ' . $d['type_remise'] . ' (' . $d['pourcentage'] . ' %)', '- ' . ar($d['remise'])]
                    : ['Remise', 'aucune'],
                ['Net (nuits après remise)', ar($d['net'])],
                ['Taxe de séjour (payée sur place)', ar($d['taxe'])],
                ['Total', ar($d['total'])],
                ['Acompte à payer en ligne', ar($d['acompte'])],
            ],
            'detail' => array_map(fn($l) => [
                $l[0] . ' · ' . Tarif::nomJour($l[0]) . ' · saison ' . $l[2] . ' %'
                    . ($l[3] ? ' · week-end +20 %' : ''),
                ar($l[1]),
            ], $d['detail']),
            'reservable' => true,
        ],
        'message' => ['type' => 'ok', 'texte' => 'Demande acceptable'],
    ]);
});

Flight::route('POST /annuler/@id', function ($id) {
    $ctrl = new ControleurAnnulation(Base::ouvrir());

    try {
        $resultat = $ctrl->annuler((int) $id, jourDuFormulaire());
    } catch (\Exception $e) {
        page([
            'message' => [
                'type' => 'erreur',
                'texte' => $e->getMessage(),
            ],
        ]);
        return;
    }

    page([
        'message' => [
            'type' => 'ok',
            'texte' => 'Réservation annulée.',
        ],
        'resultat' => [
            'erreurs' => [],
            'lignes' => [
                ['Pénalité', ar($resultat['penalite'])],
                ['Remboursement', ar($resultat['remboursement'])],
                ['Reste dû', ar($resultat['reste_du'])],
            ],
            'detail' => [],
            'reservable' => false,
        ],
    ]);
});

Flight::route('POST /reserver', function () {
    $saisie = demande();
    $reservation = new Reservation(Base::ouvrir());

    $resultat = $reservation->reserver(
        $saisie,
        jourDuFormulaire()
    );

    if ($resultat['erreurs']) {
        page([
            'saisie' => $saisie,
            'resultat' => [
                'erreurs' => $resultat['erreurs'],
                'lignes' => [],
                'detail' => [],
                'reservable' => false,
            ],
            'message' => [
                'type' => 'erreur',
                'texte' => 'Réservation refusée.',
            ],
        ]);
        return;
    }

    page([
        'saisie' => $saisie,
        'message' => [
            'type' => 'ok',
            'texte' => 'Réservation n°'
                . $resultat['id']
                . ' enregistrée.',
        ],
    ]);
});

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /devis          calcule et affiche le devis, ou les refus
//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation

Flight::start();
