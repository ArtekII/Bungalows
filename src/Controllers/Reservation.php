<?php

namespace Bungalows\Models;

use PDO;

final class Reservation
{
    public function __construct(private PDO $db) {}


    public function disponibilite(int $idBungalow, string $arrivee, string $depart, ?int $idIgnorer = null): bool
    {
        $db = $this->db;
        $sql_reservation = 'SELECT COUNT(*) FROM reservation WHERE id_bungalow = :idBungalow AND (:idIgnorer IS NULL OR id != :idIgnorer) AND statut = "CONFIRMEE" AND depart > :arrivee AND arrivee < :depart';
        $sql_fermeture = 'SELECT COUNT(*) FROM fermeture WHERE id_bungalow = :idBungalow AND fin > :arrivee AND debut < :depart';
        $stmt = $db->prepare('SELECT (' . $sql_reservation . ') + (' . $sql_fermeture . ')');
        $stmt->execute([
            ':idBungalow' => $idBungalow,
            ':idIgnorer' => $idIgnorer,
            ':arrivee' => $arrivee,
            ':depart' => $depart,
        ]);

        return $stmt->fetchColumn() == 0;
    }
}
