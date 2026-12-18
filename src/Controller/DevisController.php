<?php
declare(strict_types=1);
namespace Bungalows\Controller;
use Bungalows\Base;
use Bungalows\Model\Validation;
class DevisController
{
    public static function devis(): void
    {
        $demande = demande();
        $jour = jourDuFormulaire();

        // R1, R3, R4 puis, si la demande est valide, R7 et R2 (procédure 2.4)
        $erreurs = Validation::refus(Base::ouvrir(), $demande, $jour);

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
