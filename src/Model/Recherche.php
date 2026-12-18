<?php
declare(strict_types=1);

namespace Bungalows\Model;

use Bungalows\Dates;
use PDO;

final class Recherche
{
    public const HORIZON = 365;

    public static function prochaineArrivee(PDO $db, int $idBungalow, int $nuits, string $debut): ?string
    {
        $reservations = new ReservationModel($db);
        $limite = Dates::ajouter($debut, self::HORIZON);
        for ($arrivee = $debut; $arrivee < $limite; $arrivee = Dates::ajouter($arrivee, 1)) {
            if ($reservations->estLibre($idBungalow, $arrivee, Dates::ajouter($arrivee, $nuits))) {
                return $arrivee;
            }
        }
        return null;
    }
}
