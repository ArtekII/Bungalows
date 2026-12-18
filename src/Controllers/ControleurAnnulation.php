<?php

namespace Bungalows\Controllers;

use Bungalows\Models\Reservation;
use PDO;

final class ControleurAnnulation
{
    private Reservation $reservation;

    public function __construct(PDO $db)
    {
        $this->reservation = new Reservation($db);
    }

    public function annuler(int $id, string $jour): array
    {
        return $this->reservation->annulation($id, $jour);
    }
}
