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

    public static function calculer(array $bungalow, array $demande, string $jour): array
    {
        $detail = Tarif::detailNuits((int) $bungalow['prix_base'], $demande['arrivee'], $demande['depart']);
        $nbNuits = count($detail);
        $sousTotal = array_sum(array_column($detail, 1));

        $hauteSaison = Tarif::contientHauteSaison(Dates::nuits($demande['arrivee'], $demande['depart']));
        $sejours = (new ReservationModel())->sejoursTermines($demande['email'], $jour);

        $remise = self::remise(
            $sousTotal,
            self::pourcentageDuree($nbNuits),
            self::pourcentageFidelite($sejours, $hauteSaison)
        );
        $net = $sousTotal - $remise['montant'];
        $taxe = self::taxe($demande['adultes'], $nbNuits);

        return [
            'nuits' => $nbNuits,
            'sous_total' => $sousTotal,
            'remise' => $remise,
            'net' => $net,
            'taxe' => $taxe,
            'total' => $net + $taxe,
            'acompte' => self::acompte($net, $demande['arrivee'], $jour),
            'detail' => $detail,
        ];
    }
}
