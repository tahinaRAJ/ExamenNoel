<?php
declare(strict_types=1);
namespace Bungalows\Controller;
use Bungalows\Base;
use Bungalows\Model\Devis;
use Bungalows\Model\ReservationModel;
use Bungalows\Model\Validation;
class ReservationController
{
    public static function reserver(): void
    {
        $db = Base::ouvrir();
        $demande = demande();
        $jour = jourDuFormulaire();

        $erreurs = Validation::refus($db, $demande, $jour);
        if ($erreurs !== []) {
            page(['saisie' => $demande, 'resultat' => ['erreurs' => $erreurs]]);
            return;
        }

        $devis = Devis::calculer(Validation::bungalow($db, $demande['id_bungalow']), $demande, $jour);
        if (!(new ReservationModel($db))->reserver($demande, $devis, $jour)) {
            page(['saisie' => $demande, 'message' => [
                'type' => 'erreur',
                'texte' => 'Bungalow indisponible : il vient d\'être réservé sur cette période.',
            ]]);
            return;
        }

        page(['message' => [
            'type' => 'ok',
            'texte' => sprintf(
                'Réservation enregistrée du %s au %s. Acompte versé : %s Ar.',
                $demande['arrivee'],
                $demande['depart'],
                number_format($devis['acompte'], 0, ',', ' ')
            ),
        ]]);
    }
}
