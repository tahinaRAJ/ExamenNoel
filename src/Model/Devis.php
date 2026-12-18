<?php
declare(strict_types=1);
namespace Bungalows\Model;
use Bungalows\Dates;
class Devis
{
    public static function pourcentageDuree(int $nbNuits): int
    {
        if ($nbNuits >= 14) {
            return 15;
        }
        if ($nbNuits >= 7) {
            return 10;
        }
        return 0;
    }

    public static function pourcentageFidelite(int $sejours, bool $hauteSaison): int
    {
        if ($hauteSaison) {
            return 0;
        }
        if ($sejours >= 5) {
            return 8;
        }
        if ($sejours >= 2) {
            return 5;
        }
        return 0;
    }

    public static function remise(int $sousTotal, int $pctDuree, int $pctFidelite): array
    {
        if ($pctDuree === 0 && $pctFidelite === 0) {
            return ['type' => 'aucune', 'pourcentage' => 0, 'montant' => 0];
        }
        if ($pctDuree >= $pctFidelite) {
            $type = 'longue durée';
            $pct = $pctDuree;
        } else {
            $type = 'fidélité';
            $pct = $pctFidelite;
        }
        return ['type' => $type, 'pourcentage' => $pct, 'montant' => intdiv($sousTotal * $pct + 50, 100)];
    }

    public static function taxe(int $adultes, int $nbNuits): int
    {
        return 2000 * $adultes * min($nbNuits, 7);
    }

    public static function acompte(int $net, string $arrivee, string $jour): int
    {
        if (Dates::ecartJours($jour, $arrivee) < 7) {
            return $net;
        }
        return min($net, intdiv($net * 30 + 99999, 100000) * 1000);
    }

}
