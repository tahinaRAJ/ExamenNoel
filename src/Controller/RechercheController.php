<?php
declare(strict_types=1);

namespace Bungalows\Controller;

use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Model\Recherche;
use Bungalows\Model\Validation;
use Flight;

final class RechercheController
{
    public static function prochaineArrivee(): void
    {
        $db = Base::ouvrir();
        $d = Flight::request()->data;
        $jour = jourDuFormulaire();
        $recherche = [
            'id_bungalow' => (int) $d->id_bungalow,
            'nuits' => (int) $d->nuits,
            'debut' => (string) $d->debut,
        ];

        $bungalow = Validation::bungalow($db, $recherche['id_bungalow']);
        $erreur = null;
        if ($bungalow === null) {
            $erreur = 'Bungalow inconnu.';
        } elseif (Dates::lire($recherche['debut']) === null || Dates::lire($jour) === null) {
            $erreur = 'Date de début invalide.';
        } elseif ($recherche['nuits'] < 1 || $recherche['nuits'] > Validation::NUITS_MAX) {
            $erreur = 'Le nombre de nuits doit être compris entre 1 et ' . Validation::NUITS_MAX . '.';
        }
        if ($erreur !== null) {
            page(['recherche' => $recherche, 'message' => ['type' => 'erreur', 'texte' => $erreur]]);
            return;
        }

        $debut = $recherche['debut'] < $jour ? $jour : $recherche['debut'];
        $arrivee = Recherche::prochaineArrivee($db, $recherche['id_bungalow'], $recherche['nuits'], $debut);
        page(['recherche' => $recherche, 'message' => ['type' => 'ok', 'texte' => sprintf(
            'Prochaine arrivée libre pour %s (%d nuits) à partir du %s : %s.',
            $bungalow['nom'],
            $recherche['nuits'],
            $debut,
            $arrivee !== null ? 'le ' . $arrivee . ', départ le ' . Dates::ajouter($arrivee, $recherche['nuits']) : 'aucune dans l\'année'
        )]]);
    }
}
