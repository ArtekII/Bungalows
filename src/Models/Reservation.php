<?php

namespace Bungalows\Models;

use PDO;

use Bungalows\Utils\Annulation;
use Bungalows\Controllers\ControleurDevis;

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

    public function annulation(int $idReservation, string $dateAnnulation): array
    {
        $stmt = $this->db->prepare('SELECT arrivee, depart,  statut, net, verse FROM reservation WHERE id = :id');
        $stmt->execute([':id' => $idReservation]);
        $reservation = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$reservation) {
            throw new \Exception('Réservation introuvable');
        }
        if ($reservation['statut'] === 'ANNULEE') {
            throw new \Exception('Réservation déjà annulée');
        }

        if ($dateAnnulation >= $reservation['depart']) {
            throw new \Exception('Impossible d’annuler un séjour terminé');
        }

        $resultat = Annulation::calculAnnulation(
            $reservation['arrivee'],
            $dateAnnulation,
            (int) $reservation['net'],
            (int) $reservation['verse']
        );

        $stmt = $this->db->prepare(
            "UPDATE reservation SET statut = 'ANNULEE',
         annulee_le = :dateAnnulation,
         penalite = :penalite,
         remboursement = :remboursement
        WHERE id = :id"
        );

        $stmt->execute([
            ':dateAnnulation' => $dateAnnulation,
            ':penalite' => $resultat['penalite'],
            ':remboursement' => $resultat['remboursement'],
            ':id' => $idReservation,
        ]);

        return $resultat;
    }

    public function reserver(array $saisie, string $jour): array
    {
        $this->db->exec('BEGIN IMMEDIATE');

        try {
            $controleur = new ControleurDevis($this->db);
            $refus = $controleur->verifier($saisie, $jour);

            if ($refus) {
                $this->db->exec('ROLLBACK');

                return ['erreurs' => $refus];
            }

            $devis = $controleur->devis($saisie, $jour);

            $stmt = $this->db->prepare(
                "INSERT INTO reservation (
                id_bungalow,
                nom_client,
                email,
                arrivee,
                depart,
                adultes,
                enfants,
                statut,
                net,
                taxe,
                verse,
                cree_le
            ) VALUES (
                :idBungalow,
                :nomClient,
                :email,
                :arrivee,
                :depart,
                :adultes,
                :enfants,
                'CONFIRMEE',
                :net,
                :taxe,
                :verse,
                :creeLe
            )"
            );

            $stmt->execute([
                ':idBungalow' => $saisie['id_bungalow'],
                ':nomClient' => trim($saisie['nom_client']),
                ':email' => strtolower(trim($saisie['email'])),
                ':arrivee' => trim($saisie['arrivee']),
                ':depart' => trim($saisie['depart']),
                ':adultes' => $saisie['adultes'],
                ':enfants' => $saisie['enfants'],
                ':net' => $devis['net'],
                ':taxe' => $devis['taxe'],
                ':verse' => $devis['acompte'],
                ':creeLe' => $jour,
            ]);

            $id = (int) $this->db->lastInsertId();

            $this->db->exec('COMMIT');

            return [
                'erreurs' => [],
                'id' => $id,
                'devis' => $devis,
            ];
        } catch (\Throwable $e) {
            $this->db->exec('ROLLBACK');
            throw $e;
        }
    }
}
