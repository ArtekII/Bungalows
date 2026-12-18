<?php
declare(strict_types=1);
namespace Bungalows\Controllers;

use DateTimeImmutable;
use DateTimeZone;
use PDO;
use Bungalows\Models\Tarif;

final class ControleurDevis
{
    public function __construct(private PDO $db)
    {
    }

    /** @return string[] liste des refus ; vide = demande acceptable */
    public function verifier(array $saisie, string $jour): array
    {
        $arrivee = trim($saisie['arrivee']);
        $depart = trim($saisie['depart']);

        // Date du jour de simulation invalide
        if (!$this->dateValide($jour)) {
            return ['La date du jour (simulation) n\'est pas une date valide (AAAA-MM-JJ).'];
        }

        // R1 : date invalide -> ce refus seul
        if (!$this->dateValide($arrivee) || !$this->dateValide($depart)) {
            return ['Date invalide : les deux dates doivent être de vraies dates au format AAAA-MM-JJ.'];
        }

        // R1 : arrivée pas dans le passé, départ strictement après l'arrivée
        $refus = [];
        if ($arrivee < $jour) {
            $refus[] = 'L\'arrivée ne peut pas être dans le passé.';
        }
        if ($depart <= $arrivee) {
            $refus[] = 'Le départ doit être strictement après l\'arrivée.';
        }
        if ($refus) {
            return $refus;
        }

        // Bungalow inexistant
        $st = $this->db->prepare('SELECT capacite FROM bungalow WHERE id = ?');
        $st->execute([$saisie['id_bungalow']]);
        $capacite = $st->fetchColumn();
        if ($capacite === false) {
            return ['Ce bungalow n\'existe pas.'];
        }

        // R4 (durée, adulte) et R3 (capacité) : cumulés
        $utc = new DateTimeZone('UTC');
        $nuits = (new DateTimeImmutable($arrivee, $utc))->diff(new DateTimeImmutable($depart, $utc))->days;
        if ($nuits > 30) {
            $refus[] = "Un séjour dure 30 nuits au plus ($nuits demandées).";
        }
        if ($saisie['adultes'] < 1) {
            $refus[] = 'Il faut au moins un adulte.';
        }
        if ($saisie['enfants'] < 0) {
            $refus[] = 'Le nombre d\'enfants est invalide.';
        }
        $places = $saisie['adultes'] + intdiv(max(0, $saisie['enfants']) + 1, 2);
        if ($places > (int) $capacite) {
            $refus[] = "Capacité dépassée : $places place(s) nécessaires pour {$capacite} disponibles (deux enfants = une place).";
        }
        if ($refus) {
            return $refus;
        }


        // R7 : séjour minimal
        $min = Tarif::sejourMinimal(Tarif::nuits($arrivee, $depart));
        if ($nuits < $min) {
            $refus[] = "Séjour minimal de $min nuits pour ces dates ($nuits demandées).";
        }

        // R2 : réservations CONFIRMEE + fermetures, une seule requête
        $st = $this->db->prepare(
            "SELECT
               (SELECT COUNT(*) FROM reservation
                 WHERE id_bungalow = :b AND statut = 'CONFIRMEE'
                   AND arrivee < :d AND depart > :a)
             + (SELECT COUNT(*) FROM fermeture
                 WHERE id_bungalow = :b AND debut < :d AND fin > :a)"
        );
        $st->execute([':b' => $saisie['id_bungalow'], ':a' => $arrivee, ':d' => $depart]);
        if ((int) $st->fetchColumn() > 0) {
            $refus[] = 'Le bungalow n\'est pas disponible sur ces nuits (réservation existante ou fermeture).';
        }

        return $refus;
    }

    private function dateValide(string $s): bool
    {
        return preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $s, $m) === 1
            && checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
    }


    public function devis(array $saisie, string $jour): array
    {
        $st = $this->db->prepare('SELECT prix_base FROM bungalow WHERE id = ?');
        $st->execute([$saisie['id_bungalow']]);
        $base = (int) $st->fetchColumn();

        // R9 : séjours terminés = CONFIRMEE avec départ <= date du jour
        $st = $this->db->prepare(
            "SELECT COUNT(*) FROM reservation
              WHERE LOWER(TRIM(email)) = ? AND statut = 'CONFIRMEE' AND depart <= ?"
        );
        $st->execute([strtolower(trim($saisie['email'])), $jour]);
        $termines = (int) $st->fetchColumn();

        return Tarif::devis(
            $base,
            trim($saisie['arrivee']),
            trim($saisie['depart']),
            $saisie['adultes'],
            $termines,
            $jour
        );
    }
}
