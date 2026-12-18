<?php
declare(strict_types=1);
namespace Bungalows\Model;
use Bungalows\Base;
use PDO;
class BungalowModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Base::ouvrir();
    }

    /** Le bungalow (id, nom, capacite, prix_base), ou null s'il n'existe pas. */
    public function trouver(int $id): ?array
    {
        $req = $this->db->prepare('SELECT * FROM bungalow WHERE id = :id');
        $req->execute(['id' => $id]);
        $bungalow = $req->fetch();
        return $bungalow === false ? null : $bungalow;
    }
}
