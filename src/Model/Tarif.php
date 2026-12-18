<?php
declare(strict_types=1);

namespace Bungalows\Model;

use Bungalows\Dates;

final class Tarif {
    public const HAUTE = 150;
    public const MOYENNE = 120;
    public const BASSE = 100;
    public const WEEKEND = 120;

    public static function coefficientSaison (string $nuit) : int {
        $md = substr($nuit, 5);

        if (($md >= '07-15' && $md <= '09-15') || $md >= '12-15' || $md <= '01-05') {
            return self::HAUTE;
        }

        if (($md >= '05-01' && $md <= '07-14') || ($md >= '09-16' && $md <= '11-30')) {
            return self::MOYENNE;
        }

        return self::BASSE;
    }

    public static function estHauteSaison (string $nuit) : bool {
        return self::coefficientSaison($nuit) === self::HAUTE;
    }

    public static function contientHauteSaison (array $nuits) : bool {
        foreach ($nuits as $nuit) {
            if (self::estHauteSaison($nuit)) {
                return true;
            }
        }
        return false;
    }

    public static function estWeekend (string $nuit) : bool {
        $jourSemaine = (int) Dates::lire($nuit)->format('N');
        return $jourSemaine === 5 || $jourSemaine === 6;
    }

    public static function prixNuit (int $base, string $nuit) : int {
        $weekend = self::estWeekend($nuit) ? self::WEEKEND : 100;
        return intdiv($base * self::coefficientSaison($nuit) * $weekend + 5000, 10000);
    }

    public static function detailNuits(int $base, string $arrivee, string $depart) : array {
        $detail = [];
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $detail [] = [$nuit, self::prixNuit($base, $nuit)];
        }
        return $detail;
    }

    public static function sejourMinimal (array $nuits) : int {
        foreach ($nuits as $nuit) {
            $md = substr($nuit, 5);
            if ($md >= '12-24' || $md <= '01-01') {
                return 5;
            }
        }
        return self::contientHauteSaison($nuits) ? 3 : 1;
    }
}