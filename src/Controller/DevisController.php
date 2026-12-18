<?php
declare(strict_types=1);

namespace Bungalows\Controller;

use Bungalows\Base;
use Bungalows\Model\Devis;
use Bungalows\Model\Validation;

/** Route POST /devis : contrôle la demande, puis affiche les refus ou le devis. */
final class DevisController
{
    public static function devis(): void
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
        $remise = $devis['remise'];
        page(['saisie' => $demande, 'resultat' => [
            'lignes' => [
                ['Nombre de nuits', (string) $devis['nuits']],
                ['Sous-total', $devis['sous_total']],
                $remise['montant'] === 0
                    ? ['Remise', 'aucune']
                    : [sprintf('Remise (%s %d %%)', $remise['type'], $remise['pourcentage']), $remise['montant']],
                ['Net', $devis['net']],
                ['Taxe de séjour (payée sur place)', $devis['taxe']],
                ['Total', $devis['total']],
                ['Acompte à verser', $devis['acompte']],
            ],
            'detail' => $devis['detail'],
            'reservable' => true,
        ]]);
    }
}
