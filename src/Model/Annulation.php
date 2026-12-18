<?php
declare(strict_types=1);

namespace Bungalows\Model;

use Bungalows\Dates;
use PDO;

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

    public static function annuler(PDO $db, int $id, string $jour): array
    {
        if (Dates::lire($jour) === null) {
            return ['erreur' => 'Date d\'annulation invalide.'];
        }
        $requete = $db->prepare('SELECT * FROM reservation WHERE id = ?');
        $requete->execute([$id]);
        $reservation = $requete->fetch();
        if ($reservation === false) {
            return ['erreur' => "Réservation n° $id inconnue."];
        }
        if ($reservation['statut'] === 'ANNULEE') {
            return ['erreur' => "Réservation n° $id déjà annulée."];
        }
        if ($jour >= $reservation['depart']) {
            return ['erreur' => "Réservation n° $id : séjour terminé, annulation impossible."];
        }

        $calcul = self::calculer((int) $reservation['net'], (int) $reservation['verse'], $reservation['arrivee'], $jour);
        $maj = $db->prepare(
            "UPDATE reservation SET statut = 'ANNULEE', penalite = ?, remboursement = ?, annulee_le = ?
             WHERE id = ? AND statut = 'CONFIRMEE'"
        );
        $maj->execute([$calcul['penalite'], $calcul['remboursement'], $jour, $id]);
        if ($maj->rowCount() === 0) {
            return ['erreur' => "Réservation n° $id déjà annulée."];
        }
        return $calcul;
    }

}
