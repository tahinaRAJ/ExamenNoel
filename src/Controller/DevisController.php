<?php
declare(strict_types=1);
namespace Bungalows\Controller;
use Bungalows\Model\BungalowModel;
use Bungalows\Model\ReservationModel;
use Bungalows\Model\Validation;
class DevisController
{
    public static function devis(): void
    {
        $demande = demande();
        $jour = jourDuFormulaire();
        $bungalow = (new BungalowModel())->trouver($demande['id_bungalow']);

        $erreurs = Validation::verifier($demande, $bungalow, $jour);
        if ($erreurs === [] && !(new ReservationModel())->estLibre($demande['id_bungalow'], $demande['arrivee'], $demande['depart'])) {
            $erreurs[] = 'Le bungalow ' . $bungalow['nom'] . ' est occupé sur cette période.';
        }

        page([
            'saisie' => $demande,
            'resultat' => [
                'erreurs' => $erreurs,
                'lignes' => $erreurs === [] ? [['Résultat', 'Demande acceptable']] : [],
                'detail' => [],
                'reservable' => false,
            ],
        ]);
    }
}
