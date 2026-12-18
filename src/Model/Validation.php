<?php
declare(strict_types=1);

namespace Bungalows\Model;

use Bungalows\Dates;

final class Validation {
    public const NUITS_MAX = 30;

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