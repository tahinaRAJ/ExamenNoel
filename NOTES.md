# Notes du binôme

**Binôme :** HAMIDULLAH Ayman Zara (A) et RAJAOBELINA Andriatahinasoa (B)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) | Disponibilité (R2) |
| 2 | Saisons, week-end, séjour minimal (R5 à R7) | Remises, taxe, acompte (R8 à R12) |
| 3 | Annulation (R13, R14) | Réservation sûre (R9, R15) |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

Les routes sont déclarées dans `public/index.php` et appellent un contrôleur. Les classes sont dans `src/` (espace de noms `Bungalows`).

| Classe | Rôle |
|---|---|
| `Base` (fournie) | Connexion SQLite, création de la base au premier appel |
| `Dates` (fournie) | Outils de dates : lecture, écart en jours, ajout, liste des nuits |
| `Model\BungalowModel` | `trouver($id)` : le bungalow, ou `null` s'il n'existe pas |
| `Model\ReservationModel` | `estLibre(...)` : disponibilité (R2) en une requête SQL, réservations `CONFIRMEE` et fermetures, avec `$ignorerId` |
| `Model\Validation` | `verifier(...)` : refus de la demande (bungalow inconnu, R1, R3, R4) ; `places()` pour la capacité |
| `Controller\DevisController` | Route `POST /devis` : validation, puis disponibilité si la demande est valide, puis affichage |

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. | Période 1 | Période 2 | Chevauchement ? |
   |---|---|---|
   | 10 → 14 janvier | 14 → 16 janvier | Non : le 14 est le départ, pas une nuit |
   | 10 → 14 janvier | 13 → 15 janvier | Oui : nuit du 13 en commun |
   | 10 → 20 janvier | 12 → 13 janvier | Oui : la période 2 est incluse dans la 1 |
   | 10 → 12 janvier | 10 → 12 janvier | Oui : périodes identiques |

   Condition unique : `arrivee1 < depart2 AND depart1 > arrivee2`. Deux périodes se chevauchent si chacune commence avant que l'autre finisse. Les comparaisons sont strictes : un départ et une arrivée le même jour ne se chevauchent pas.
2. Le jour du départ n'est pas une nuit : le client qui part libère le bungalow le matin, il ne l'occupe plus la nuit suivante. Refuser une arrivée ce jour-là bloquerait une nuit libre et ferait perdre une location à la gérante. Exemple : Rakoto quitte Ylang le 14 janvier à 10 h, Rasoa arrive le 14 janvier à 14 h ; le ménage se fait entre les deux. C'est pourquoi la condition utilise des comparaisons strictes (`arrivee < depart_demande AND depart > arrivee_demande`) : avec `<=`, ces deux séjours seraient vus comme en conflit.
3. **Non cumulable (R10, exemple C)** : Faly a droit à la remise de fidélité de 8 %, et le séjour de 7 nuits a droit à la remise de longue durée de 10 %. Les deux remises existent, mais on n'en garde qu'une : la plus forte (10 %). La fidélité est **écartée** parce qu'une autre remise la bat. Avec un séjour de 5 nuits (exemple D), elle serait appliquée.
   **Non applicable (R9, exemple E)** : le séjour contient des nuits de haute saison (à partir du 15 juillet), donc la remise de fidélité **n'existe pas du tout** pour ce séjour, quel que soit le nombre de séjours terminés. Il n'y a rien à comparer : sans remise de longue durée (5 nuits), le client n'a aucune remise.
   Dans le code : la non-applicabilité est traitée avant la comparaison (`pourcentageFidelite()` renvoie 0 en haute saison), la non-cumulabilité au moment du choix (`remise()` garde le plus grand pourcentage).

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
