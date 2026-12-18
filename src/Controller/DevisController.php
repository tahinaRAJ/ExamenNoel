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
        $devis = Devis::calculer($db, $demande, Validation::bungalow($db, $demande['id_bungalow']), $jour);
        page(['saisie' => $demande, 'resultat' => [
            'lignes' => $devis['lignes'],
            'detail' => $devis['detail'],
            'reservable' => true,
        ]]);
    }
}
