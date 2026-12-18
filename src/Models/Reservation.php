<?php

namespace Bungalows\Models;

use Bungalows\Base;

final class Reservation
{
    public int $idBungalow;
    public string $nomClient;
    public string $email;
    public string $arrivee;
    public string $depart;
    public int $adultes;
    public int $enfants;

    public function __construct(
        int $idBungalow,
        string $nomClient,
        string $email,
        string $arrivee,
        string $depart,
        int $adultes,
        int $enfants
    ) {
        $this->idBungalow = $idBungalow;
        $this->nomClient = $nomClient;
        $this->email = $email;
        $this->arrivee = $arrivee;
        $this->depart = $depart;
        $this->adultes = $adultes;
        $this->enfants = $enfants;
    }

    public function disponibilite(int $idBungalow, string $arrivee, string $depart, ?int $idIgnorer = null): bool
    {
        $db = Base::ouvrir();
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
