<?php
declare(strict_types=1);
namespace Bungalows\Model;
use Bungalows\Base;
use PDO;
class ReservationModel
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Base::ouvrir();
    }

    public function estLibre(int $idBungalow, string $arrivee, string $depart, ?int $ignorerId = null): bool
    {
        $sql = 'SELECT
                  (SELECT COUNT(*) FROM reservation
                    WHERE id_bungalow = :bungalow
                      AND statut = \'CONFIRMEE\'
                      AND arrivee < :depart AND depart > :arrivee
                      AND (:ignorer IS NULL OR id <> :ignorer))
                + (SELECT COUNT(*) FROM fermeture
                    WHERE id_bungalow = :bungalow
                      AND debut < :depart AND fin > :arrivee)';

        $req = $this->db->prepare($sql);
        $req->execute([
            'bungalow' => $idBungalow,
            'arrivee' => $arrivee,
            'depart' => $depart,
            'ignorer' => $ignorerId,
        ]);
        return (int) $req->fetchColumn() === 0;
    }

    public function sejoursTermines(string $email, string $jour): int
    {
        $sql = 'SELECT COUNT(*) FROM reservation
                 WHERE LOWER(TRIM(email)) = LOWER(TRIM(:email))
                   AND statut = \'CONFIRMEE\'
                   AND depart <= :jour';

        $req = $this->db->prepare($sql);
        $req->execute([
            'email' => $email,
            'jour' => $jour,
        ]);
        return (int) $req->fetchColumn();
    }
}
