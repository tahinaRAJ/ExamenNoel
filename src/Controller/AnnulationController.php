<?php
declare(strict_types=1);

namespace Bungalows\Controller;

use Bungalows\Base;
use Bungalows\Model\Annulation;

/** Route POST /annuler/@id : annule une réservation à la date du jour du formulaire. */
final class AnnulationController
{
    public static function annuler(string $id): void
    {
        $resultat = Annulation::annuler(Base::ouvrir(), (int) $id, jourDuFormulaire());
        if (isset($resultat['erreur'])) {
            page(['message' => ['type' => 'erreur', 'texte' => $resultat['erreur']]]);
            return;
        }
        page(['message' => ['type' => 'ok', 'texte' => sprintf(
            'Réservation n° %d annulée, %d jours avant l\'arrivée : pénalité %d %% = %s Ar, remboursement %s Ar, reste dû %s Ar.',
            $id,
            $resultat['jours'],
            $resultat['pourcentage'],
            number_format($resultat['penalite'], 0, ',', ' '),
            number_format($resultat['remboursement'], 0, ',', ' '),
            number_format($resultat['reste_du'], 0, ',', ' ')
        )]]);
    }
}
