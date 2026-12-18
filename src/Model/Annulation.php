<?php
declare(strict_types=1);

namespace Bungalows\Model;

use Bungalows\Dates;

final class Annulation
{
    public static function pourcentage(int $joursAvant, bool $arriveeHauteSaison): int
    {
        $facteur = $arriveeHauteSaison ? 2 : 1;
        if ($joursAvant >= 14 * $facteur) {
            return 0;
        }
        if ($joursAvant >= 7 * $facteur) {
            return 30;
        }
        if ($joursAvant >= 2 * $facteur) {
            return 70;
        }
        return 100;
    }

    public static function calculer(int $net, int $verse, string $arrivee, string $jour): array
    {
        $jours = Dates::ecartJours($jour, $arrivee);
        $pourcentage = self::pourcentage($jours, Tarif::estHauteSaison($arrivee));
        $penalite = intdiv($net * $pourcentage + 50, 100);
        return [
            'jours' => $jours,
            'pourcentage' => $pourcentage,
            'penalite' => $penalite,
            'remboursement' => max(0, $verse - $penalite),
            'reste_du' => max(0, $penalite - $verse),
        ];
    }
}
