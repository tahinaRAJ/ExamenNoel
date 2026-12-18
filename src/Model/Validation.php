<?php
declare(strict_types=1);

namespace Bungalows\Model;

use Bungalows\Dates;
use PDO;
use Bungalows\Model\ReservationModel;

final class Validation {
    public const NUITS_MAX = 30;

    public static function bungalow (PDO $db, int $id) : ?array {
        $requete = $db->prepare('SELECT * FROM bungalow WHERE id = ?');
        $requete->execute([$id]);
        $ligne = $requete->fetch();
        return $ligne === false ? null : $ligne;
    }

    public static function refus (PDO $db, array $demande, string $jour) : array {
        $erreurs = self::verifier($demande, self::bungalow($db, $demande['id_bungalow']), $jour);
        if ($erreurs !== []) {
            return $erreurs;
        }

        $nuits = Dates::nuits($demande['arrivee'], $demande['depart']);

        $minimum = Tarif::sejourMinimal($nuits);
        if (count($nuits) < $minimum) {
            $erreurs[] = sprintf('Séjour trop court : %d nuits minimum pour ces dates.', $minimum);
        }

        if (!(new ReservationModel())->estLibre($demande['id_bungalow'], $demande['arrivee'], $demande['depart'])) {
            $erreurs[] = 'Bungalow indisponible : déjà réservé ou fermé sur cette période.';
        }
        return $erreurs;
    }

    public static function verifierDates (string $arrivee, string $depart, string $jour) : ?string {
        if (Dates::lire($jour) === null) {
            return 'Date du jour invalide.';
        }

        if (Dates::lire($arrivee) === null || Dates::lire($depart) === null) {
            return 'Date invalide : il faut une date réelle au format AAAA-MM-JJ.';
        }

        if ($arrivee < $jour) {
            return 'Date d\'arrivée dans le passé.';
        }

        if ($depart <= $arrivee) {
            return 'Le départ doit être strictement après l\'arrivée.';
        }
        
        return null;
    }

    public static function verifier (array $demande, ?array $bungalow, string $jour) : array {
        if ($bungalow === null) {
            return ['Bungalow inconnu.'];
        }

        $erreurDate = self::verifierDates($demande['arrivee'], $demande['depart'], $jour);

        if ($erreurDate !== null) {
            return [$erreurDate];
        }

        $erreurs = [];

        if (Dates::ecartJours($demande['arrivee'], $demande['depart']) > self::NUITS_MAX) {
            $erreurs [] = 'Séjour trop long : ' . self::NUITS_MAX . ' nuits au plus.';
        }

        if ($demande['adultes'] < 1) {
            $erreurs [] = 'Il faut au moins un adulte.';
        }

        if ($demande['enfants'] < 0) {
            $erreurs [] = 'Le nombre d\'enfants ne peut pas être négatif.';
        }

        $places = self::places($demande['adultes'], $demande['enfants']);

        if ($places > (int) $bungalow['capacite']) {
            $erreurs [] = sprintf('Capacité dépassée : %d places demandées pour %d.', $places, $bungalow['capacite']);
        }

        return $erreurs;
    }

    public static function places (int $adultes, int $enfants) : int {
        return $adultes + intdiv($enfants + 1, 2);
    }
}