<?php
declare(strict_types=1);
require __DIR__ . '/vendor/autoload.php';

use Bungalows\Model\ReservationModel;

$fichier = sys_get_temp_dir() . '/concurrence-bungalows.sqlite';

function connexion(string $fichier): PDO
{
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->setAttribute(PDO::ATTR_TIMEOUT, 1);
    return $db;
}

function baseNeuve(string $fichier): void
{
    if (file_exists($fichier)) {
        unlink($fichier);
    }
    $db = connexion($fichier);
    $db->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $db->exec(file_get_contents(__DIR__ . '/seed.sql'));
}

function nombre(PDO $db, array $demande): int
{
    $req = $db->prepare('SELECT COUNT(*) FROM reservation
        WHERE id_bungalow = :b AND arrivee = :a AND depart = :d AND statut = \'CONFIRMEE\'');
    $req->execute(['b' => $demande['id_bungalow'], 'a' => $demande['arrivee'], 'd' => $demande['depart']]);
    return (int) $req->fetchColumn();
}

function insererSansVerrou(PDO $db, array $demande, array $devis): void
{
    $req = $db->prepare('INSERT INTO reservation
        (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
        VALUES (?, ?, ?, ?, ?, ?, ?, \'CONFIRMEE\', ?, ?, ?, ?)');
    $req->execute([
        $demande['id_bungalow'], $demande['nom_client'], $demande['email'], $demande['arrivee'], $demande['depart'],
        $demande['adultes'], $demande['enfants'], $devis['net'], $devis['taxe'], $devis['acompte'], '2026-12-18',
    ]);
}

$client1 = ['id_bungalow' => 1, 'nom_client' => 'Rakoto Andrianina', 'email' => 'rakoto@exemple.mg',
    'arrivee' => '2027-04-10', 'depart' => '2027-04-12', 'adultes' => 2, 'enfants' => 0];
$client2 = ['nom_client' => 'Rasoa Miora', 'email' => 'rasoa@exemple.mg'] + $client1;
$devis = ['net' => 240000, 'taxe' => 8000, 'acompte' => 72000];
$jour = '2026-12-18';

echo "=== (a) Vérification puis insertion SANS verrou ===\n";
baseNeuve($fichier);
$db1 = connexion($fichier);
$db2 = connexion($fichier);

$libre1 = (new ReservationModel($db1))->estLibre(1, $client1['arrivee'], $client1['depart']);
echo "Client 1 vérifie : " . ($libre1 ? 'libre' : 'occupé') . "\n";
$libre2 = (new ReservationModel($db2))->estLibre(1, $client2['arrivee'], $client2['depart']);
echo "Client 2 vérifie : " . ($libre2 ? 'libre' : 'occupé') . "\n";
insererSansVerrou($db1, $client1, $devis);
echo "Client 1 insère.\n";
insererSansVerrou($db2, $client2, $devis);
echo "Client 2 insère.\n";
echo "Réservations Ylang du 10 au 12 avril : " . nombre($db1, $client1) . " => DOUBLE RÉSERVATION\n\n";

echo "=== (b) Méthode protégée reserver() (BEGIN IMMEDIATE) ===\n";
baseNeuve($fichier);
$db1 = connexion($fichier);
$db2 = connexion($fichier);

$db1->exec('BEGIN IMMEDIATE');
echo "Client 1 ouvre sa transaction (BEGIN IMMEDIATE) et vérifie : "
    . ((new ReservationModel($db1))->estLibre(1, $client1['arrivee'], $client1['depart']) ? 'libre' : 'occupé') . "\n";

try {
    (new ReservationModel($db2))->reserver($client2, $devis, $jour);
    echo "Client 2 : réservation acceptée (ne devrait pas arriver)\n";
} catch (PDOException $e) {
    echo "Client 2 appelle reserver() pendant ce temps : refusé (" . $e->getMessage() . ")\n";
}

insererSansVerrou($db1, $client1, $devis);
$db1->exec('COMMIT');
echo "Client 1 insère et valide (COMMIT).\n";

$accepte = (new ReservationModel($db2))->reserver($client2, $devis, $jour);
echo "Client 2 réessaie avec reserver() : " . ($accepte ? 'accepté' : 'refusé, bungalow occupé') . "\n";
echo "Réservations Ylang du 10 au 12 avril : " . nombre($db1, $client1) . " => une seule réservation\n";

unlink($fichier);
