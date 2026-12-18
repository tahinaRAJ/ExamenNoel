# Notes du binôme

**Binôme :** HAMIDULLAH Ayman Zara (A) et RAJAOBELINA Andriatahinasoa (B)
**Groupe / classe :** P18/A

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) | Disponibilité (R2) |
| 2 | Saisons, week-end, séjour minimal (R5 à R7) | Remises, taxe, acompte (R8 à R12) |
| 3 | Annulation (R13, R14) | Réservation sûre (R9, R15) |

## Architecture choisie

Les routes sont déclarées dans `public/index.php` et appellent un contrôleur. Les classes sont dans `src/` (espace de noms `Bungalows`).

| Classe | Rôle |
|---|---|
| `Base` (fournie) | Connexion SQLite, création de la base au premier appel |
| `Dates` (fournie) | Outils de dates : lecture, écart en jours, ajout, liste des nuits |
| `Model\BungalowModel` | `trouver($id)` : le bungalow, ou `null` s'il n'existe pas |
| `Model\ReservationModel` | `estLibre(...)` : disponibilité (R2) en une requête SQL, réservations `CONFIRMEE` et fermetures, avec `$ignorerId` ; `sejoursTermines($email, $jour)` : séjours terminés du client (R9) ; `reserver(...)` : vérification et insertion dans une transaction `BEGIN IMMEDIATE` (R15) ; connexion PDO optionnelle dans le constructeur |
| `Model\Validation` | `refus(...)` : tous les refus dans l'ordre de la procédure 2.4 ; `verifier(...)` : bungalow inconnu, R1, R3, R4 ; `verifierDates()` pour R1 ; `places()` pour la capacité ; `bungalow($db, $id)` : le bungalow, ou `null` s'il n'existe pas |
| `Model\Tarif` | `coefficientSaison()` (R5), `estWeekend()` et `prixNuit()` (R6), `detailNuits()` : prix de chaque nuit, `contientHauteSaison()`, `sejourMinimal()` (R7) |
| `Model\Devis` | `pourcentageDuree()` (R8), `pourcentageFidelite()` (R9), `remise()` (R10), `taxe()` (R11), `acompte()` (R12) ; `calculer()` assemble le devis |
| `Model\Annulation` | `pourcentage()` : palier de pénalité, seuils doublés si l'arrivée est en haute saison (R13, R14) ; `calculer()` : jours avant l'arrivée, pénalité, remboursement et reste dû ; `annuler()` : refus éventuels puis suppression logique (`UPDATE`, statut `ANNULEE`) |
| `Controller\DevisController` | Route `POST /devis` : refus, ou devis complet avec le détail nuit par nuit |
| `Controller\ReservationController` | Route `POST /reserver` : refait tous les contrôles et le devis, puis enregistre la réservation avec l'acompte versé |
| `Controller\AnnulationController` | Route `POST /annuler/@id` : annulation à la date du jour du formulaire, puis message avec la pénalité, le remboursement et le reste dû |
| `Model\Recherche` (bonus A) | `prochaineArrivee($db, $idBungalow, $nuits, $debut)` : première arrivée libre pour ces nuits consécutives, ou `null` dans un horizon d'un an |
| `Controller\RechercheController` (bonus A) | Route `POST /prochaine-arrivee` : contrôle du bungalow, du nombre de nuits et de la date, puis message avec la date trouvée ou « aucune » |

**Traitement de `POST /devis`**

1. `Validation::refus()` : bungalow inconnu, puis dates (R1, refus affiché seul), puis durée, adulte et capacité (R4, R3, refus cumulés).
2. Si la demande est valide : séjour minimal (R7) et disponibilité (R2), les deux refus peuvent s'afficher ensemble.
3. Sans refus : `Devis::calculer()` : nuits → prix de chaque nuit → sous-total → remise la plus forte → net → taxe → total → acompte.

**Choix communs**

- Montants en entiers, arrondis avec `intdiv` : aucun `float`.
- La date du jour est toujours un paramètre (champ « Date du jour » du formulaire), jamais `date()` dans une règle.
- Requêtes SQL avec paramètres liés ; la disponibilité est une seule requête qui compte les conflits.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Date qui n'existe pas (`2027-02-30`) ou mal écrite (`2027-2-10`), impossible à saisir dans le champ date | Refusée comme date invalide, et ce refus est le seul affiché | Requête `curl` sur `POST /devis` : un seul message « Date invalide » |
| 2 | R1 | Arrivée le jour même (arrivée = date du jour) | Acceptée : seule une arrivée strictement avant la date du jour est refusée (`$arrivee < $jour`) | Baobab du 18 au 20 décembre 2026, date du jour 2026-12-18 : demande acceptable |
| 3 | R3 | Nombre d'enfants impair | Arrondi à la place supérieure sans `float` : `intdiv(enfants + 1, 2)`, un enfant seul occupe une place | Ylang 2 adultes / 1 enfant : refus (3 places pour 2) ; Vanille 2 / 5 : refus (5 places pour 4) |
| 4 | R3 | Nombre d'enfants négatif : le champ a `min="0"`, mais une requête `curl` peut envoyer `-2` | Refus explicite : sinon `-2` enfants diminueraient le nombre de places | `curl` Ylang 3 adultes / -2 enfants : refus des enfants et de la capacité |
| 5 | R4 | Séjour d'exactement 30 nuits | Accepté : le refus ne commence qu'au-delà de 30 nuits | Vanille du 10 février au 12 mars 2027 : accepté ; jusqu'au 13 mars (31 nuits) : refus |
| 6 | R2 | Arrivée le jour du départ d'un autre client | Acceptée grâce aux comparaisons strictes de la requête | Ylang du 16 au 18 janvier 2027 (départ de Rasoa Miora le 16) : accepté ; du 13 au 15 : refus |
| 7 | R2 | Bornes de la fermeture de Vanille (1er mars inclus, 8 mars exclu) | Même règle que pour une réservation : départ le 1er mars et arrivée le 8 mars permis | Vanille 27 février → 1er mars et 8 → 10 mars : acceptés ; 2 → 4 mars : refus |
| 8 | R5 | Haute saison d'hiver à cheval sur deux années (15 décembre → 5 janvier) | Comparaison sur « MM-JJ » avec un OU : `>= '12-15'` ou `<= '01-05'` | 15/12 et 05/01 : coefficient 150 ; 14/12 et 06/01 : 100 ; exemple H du sujet conforme |
| 9 | R7 | Séjour du 20 au 23 décembre : haute saison, mais aucune nuit entre le 24 décembre et le 1er janvier | Minimum de 3 nuits et non de 5 : accepté | Jeu d'essai du sujet : accepté ; 24 → 27 décembre : refus (5 nuits) |
| 10 | R9 | Courriel saisi en majuscules ou avec des espaces (`  FALY@Exemple.MG `) | Même client : comparaison sur `LOWER(TRIM(email))` | `sejoursTermines()` : 5 séjours terminés dans les deux cas |

## Table de décision de l'annulation

| Jours avant l'arrivée (J) | Arrivée hors haute saison | Arrivée en haute saison |
|---|---|---|
| J ≥ 28 | 0 % | 0 % |
| 14 ≤ J ≤ 27 | 0 % | 30 % |
| 7 ≤ J ≤ 13 | 30 % | 70 % |
| 4 ≤ J ≤ 6 | 70 % | 70 % |
| 2 ≤ J ≤ 3 | 70 % | 100 % |
| J = 0 ou 1 | 100 % | 100 % |
| J < 0 (arrivée dépassée, séjour en cours) | 100 % | 100 % |
| Date d'annulation ≥ départ | Refus (séjour terminé) | Refus (séjour terminé) |

Haute saison = la nuit d'arrivée a le coefficient 150 (R14). Seule la nuit d'arrivée compte.

Cas de test choisis à partir de la table (une ligne = au moins un test, en testant les bornes) :
- hors haute : J = 14 → 0 % ; J = 7 → 30 % ; J = 5 → 70 % (Rakoto, jeux d'essai du sujet) ;
- haute : J = 28 → 0 % ; J = 13 → 70 % ; J = 4 → 70 % ; J = 3 → 100 % (Vanille 10 → 15 août 2027).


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
4. La taxe de séjour (R11) n'est comptée que sur les **7 premières nuits**. Dans l'exemple F, le séjour dure 14 nuits pour 2 adultes : 2 adultes × 7 nuits × 2 000 Ar = 28 000 Ar, et non 2 × 14 × 2 000 = 56 000 Ar. Les nuits 8 à 14 ne sont pas taxées, et les enfants sont exonérés.
   Dans le code : `taxe()` multiplie par `min($nbNuits, 7)`, et la taxe est ajoutée après la remise : elle n'est jamais remisée.
5. Le 14 juillet est en saison moyenne (coefficient 120), le 15 juillet en haute saison (coefficient 150). R14 ne regarde que la **nuit d'arrivée** : pour une arrivée le 15 juillet, les seuils sont doublés. Annulé 13 jours avant, le séjour qui arrive le 14 juillet tombe dans la tranche « 7 à 13 jours » : 30 %. Celui qui arrive le 15 juillet tombe dans la tranche « 4 à 13 jours » des seuils doublés : 70 %. Un seul jour d'écart sur la date d'arrivée change la saison prise en compte, donc le palier.
   Dans le code : `calculer()` appelle `Tarif::estHauteSaison($arrivee)` sur la seule date d'arrivée, et `pourcentage()` multiplie les seuils par 2 dans ce cas. À l'inverse, R7 et R9 regardent toutes les nuits (`contientHauteSaison()`).
6. Avec un `DELETE`, la gérante perdrait :
   - la **pénalité, le remboursement et le reste dû** : elle ne saurait plus ce qu'elle a rendu au client, ni ce qu'il lui doit encore (par exemple 182 200 Ar pour Rakoto s'il annule 5 jours avant) ;
   - l'**historique du client** : nom, dates, montants versés et date d'annulation. Elle ne pourrait plus suivre ses annulations, ni justifier ce qu'elle a facturé en cas de litige.

   C'est pourquoi l'annulation est une suppression logique : la ligne reste avec le statut `ANNULEE`. Elle ne bloque plus le bungalow, car `estLibre()` ne compte que les réservations `CONFIRMEE`, et elle ne compte pas comme séjour terminé pour la fidélité (R9).

7. **Séquence qui produit une double réservation** (deux clients, même bungalow, mêmes dates) :

   ```
   Client 1                          Client 2
   SELECT conflits → 0 (libre)
                                     SELECT conflits → 0 (libre)
   INSERT réservation
                                     INSERT réservation   ← personne ne revérifie
   => deux réservations CONFIRMEE qui se chevauchent
   ```

   Chaque vérification est juste au moment où elle est faite, mais rien n'empêche l'autre client d'insérer entre la vérification et l'insertion.
   **Avec `BEGIN IMMEDIATE`** : le client 1 prend le verrou d'écriture de la base **avant** de vérifier. Le client 2 ne peut pas commencer sa propre transaction tant que le client 1 n'a pas fait `COMMIT` ou `ROLLBACK` : il attend (ou reçoit « database is locked »). Quand il passe enfin, sa vérification voit la réservation du client 1 et répond « occupé ». Vérification et insertion forment un bloc que personne ne peut couper. Un `BEGIN` simple ne suffit pas : il ne prend le verrou qu'au premier `INSERT`, donc après la vérification.
   Démonstration : `php concurrence.php` (cas (a) sans verrou : 2 réservations ; cas (b) avec `reserver()` : le client 2 est refusé, 1 seule réservation).

## Bonus

**Bonus A : prochaine arrivée libre.** Un formulaire « Prochaine arrivée libre » sur la page : bungalow, nombre de nuits, date de début. `Recherche::prochaineArrivee()` essaie chaque date d'arrivée à partir du début (jamais avant la date du jour) et s'arrête à la première où `estLibre()` ne trouve aucun conflit sur toutes les nuits du séjour. Au-delà d'un an, la réponse est « aucune dans l'année ».
Vérifié : Ylang 4 nuits à partir du 8 janvier 2027 → 16 janvier (après Rakoto puis Rasoa) ; Ylang 2 nuits → 8 janvier ; Vanille 5 nuits à partir du 27 février → 8 mars (fermeture) ; Baobab 7 nuits à partir du 1er février → 9 février (après Faly) ; Ylang fermé sur toute l'année → aucune.

**Bonus B : la base se défend elle-même.** `bonus-declencheur.sql` crée un déclencheur `refus_chevauchement` (`BEFORE INSERT`) : si la nouvelle réservation est `CONFIRMEE` et qu'une autre réservation `CONFIRMEE` du même bungalow a au moins une nuit en commun (même condition stricte que `estLibre()`), l'insertion est annulée avec le message `CHEVAUCHEMENT`.
Démonstration : `sqlite3 :memory: ".read schema.sql" ".read seed.sql" ".read bonus-declencheur.sql"`. Le premier `INSERT` direct (Ylang du 16 au 18 janvier 2027, arrivée le jour du départ de Rasoa Miora) passe ; le second (Ylang du 13 au 15 janvier, nuits de Rakoto) est refusé : `Runtime error: CHEVAUCHEMENT`. Il ne reste qu'une réservation de plus en base.

**Question bonus : le déclencheur rend-il `BEGIN IMMEDIATE` inutile ?** Non, les deux se complètent.
- **Ce que le déclencheur apporte** : le contrôle est fait par la base, dans la même instruction que l'insertion. Même un `INSERT` écrit à la main ou par un autre programme est refusé, et deux insertions simultanées ne peuvent pas passer toutes les deux, car SQLite n'écrit qu'une instruction à la fois.
- **Pourquoi `BEGIN IMMEDIATE` reste utile** :
  - avec la transaction, le second client reçoit un refus propre (« Bungalow indisponible »). Sans elle, il ne serait arrêté qu'au moment de l'`INSERT`, par une exception SQL qu'il faudrait intercepter et traduire ;
  - le déclencheur ne contrôle que les réservations. Les fermetures, la validité des dates, la capacité ou le séjour minimal restent vérifiés par l'application ;
  - le déclencheur ne porte que sur `INSERT`. Une réservation annulée qu'on repasserait en `CONFIRMEE` par un `UPDATE` ne serait pas contrôlée ;
  - la transaction garde ensemble la vérification, le calcul et l'insertion : l'acompte enregistré correspond bien à l'état de la base au moment de la réservation.

  Le déclencheur est donc une **défense en profondeur** : une dernière barrière si l'application se trompe ou si quelqu'un écrit directement dans la base, mais il ne remplace pas la transaction de `reserver()`.

## Bogue le plus instructif

**Symptôme :** après l'ajout du devis complet, toute demande valide sur `POST /devis` renvoyait une erreur 500, alors que les refus s'affichaient normalement.
**Cause :** le contrôleur appelait `Devis::calculer($db, $demande, $bungalow, $jour)` et lisait `$devis['lignes']`, alors que la méthode attend `($bungalow, $demande, $jour)` et renvoie `nuits`, `sous_total`, `remise`, etc. Avec `strict_types`, PHP refuse un `PDO` à la place du tableau du bungalow (`TypeError`).
**Correction :** appel dans le bon ordre, et lignes du devis construites à partir du résultat de `calculer()` (commit `e0acb1d`) ; les exemples A à H du sujet sont ensuite tous conformes.
**Ce qu'on en retient :** le sujet demande de convenir des noms des méthodes avant le niveau 2. On l'avait fait pour `detailNuits()`, mais pas pour la signature de `calculer()`.
**Autre bogue du même genre :** le type de retour `nuit` au lieu de `int` dans `coefficientSaison()` faisait planter tout le calcul des prix ; repéré par notre script de vérification (commit `d6336e4`).
