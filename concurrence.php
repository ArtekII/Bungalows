<?php

declare(strict_types=1);

$racine = dirname(__DIR__, 2);
require $racine . '/vendor/autoload.php';

use Bungalows\Models\Reservation;

$fichier = tempnam(sys_get_temp_dir(), 'bungalows-');
$saisie = [
    'id_bungalow' => 1,
    'nom_client' => 'ClientB',
    'email' => 'clientb@exemple.mg',
    'arrivee' => '2027-02-10',
    'depart' => '2027-02-13',
    'adultes' => 2,
    'enfants' => 0,
];

function connexion(string $fichier): PDO
{
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec('PRAGMA foreign_keys = ON');
    $db->exec('PRAGMA busy_timeout = 0');

    return $db;
}

function disponible(PDO $db): bool
{
    $stmt = $db->query(
        "SELECT COUNT(*) FROM reservation
         WHERE id_bungalow = 1
           AND statut = 'CONFIRMEE'
           AND depart > '2027-02-10'
           AND arrivee < '2027-02-13'"
    );

    return (int) $stmt->fetchColumn() === 0;
}

function inserer(PDO $db, string $client): void
{
    $stmt = $db->prepare(
        "INSERT INTO reservation (
            id_bungalow, nom_client, email,
            arrivee, depart, adultes, enfants,
            statut, net, taxe, verse, cree_le
        ) VALUES (
            1, :client, :email,
            '2027-02-10', '2027-02-13', 2, 0,
            'CONFIRMEE', 360000, 12000, 108000, '2026-12-18'
        )"
    );

    $stmt->execute([
        ':client' => $client,
        ':email' => strtolower($client) . '@exemple.mg',
    ]);
}

try {
    $a = connexion($fichier);
    $b = connexion($fichier);

    $a->exec(file_get_contents($racine . '/schema.sql'));

    $a->exec(
        "INSERT INTO bungalow (id, nom, capacite, prix_base)
         VALUES (1, 'Test', 2, 120000)"
    );

    // 1. Sans verrou : les deux clients vérifient avant les insertions.
    echo "SANS VERROU\n";

    $libreA = disponible($a);
    $libreB = disponible($b);

    if ($libreA) {
        inserer($a, 'ClientA');
    }

    if ($libreB) {
        inserer($b, 'ClientB');
    }

    $nombre = (int) $a->query(
        'SELECT COUNT(*) FROM reservation'
    )->fetchColumn();

    if ($nombre !== 2) {
        throw new RuntimeException('Deux réservations étaient attendues.');
    }
    echo "Réservations enregistrées : $nombre (attendu : 2)\n";

    // Nettoyage entre les scénarios.
    $a->exec('DELETE FROM reservation');

    // 2. Avec verrou : A verrouille avant de vérifier.
    echo "\nAVEC BEGIN IMMEDIATE\n";

    $a->exec('BEGIN IMMEDIATE');

    try {
        if (disponible($a)) {
            inserer($a, 'ClientA');
        }

        // A n'a pas encore validé : B doit être bloqué.
        $bBloque = false;

        try {
            (new Reservation($b))->reserver($saisie, '2026-12-18');
        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) !== 5) {
                throw $e;
            }

            $bBloque = true;
            echo "OK : connexion B bloquée pendant la transaction A\n";
        }

        if (!$bBloque) {
            $b->exec('ROLLBACK');
            throw new RuntimeException('B aurait dû être bloquée.');
        }

        $a->exec('COMMIT');
    } catch (Throwable $e) {
        $a->exec('ROLLBACK');
        throw $e;
    }

    // La méthode réelle doit maintenant refuser le conflit.
    $resultat = (new Reservation($b))->reserver($saisie, '2026-12-18');
    if (empty($resultat['erreurs'])) {
        throw new RuntimeException('reserver() aurait dû refuser le conflit.');
    }
    echo "OK : reserver() refuse la seconde réservation après validation de A\n";

    // Sur des dates libres, la même méthode doit réussir après le refus.
    $saisie['arrivee'] = '2027-02-13';
    $saisie['depart'] = '2027-02-16';
    $resultat = (new Reservation($b))->reserver($saisie, '2026-12-18');
    if (!empty($resultat['erreurs'])) {
        throw new RuntimeException('Une réservation sur des dates libres aurait dû réussir.');
    }
    echo "OK : reserver() accepte ensuite un séjour sans conflit\n";

    $nombre = (int) $a->query(
        'SELECT COUNT(*) FROM reservation'
    )->fetchColumn();

    if ($nombre !== 2) {
        throw new RuntimeException('Deux séjours sans chevauchement étaient attendus.');
    }
    echo "Réservations enregistrées : $nombre (deux séjours sans chevauchement)\n";
} finally {
    $a = null;
    $b = null;
    unlink($fichier);
}
