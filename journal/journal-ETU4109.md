# Journal de bord individuel

**Nom et prénom :** HAMIDULLAH Ayman Zara
**Numéro étudiant :** ETU4109
**Binôme avec :** RAJAOBELINA Andriatahinasoa (ETU4547)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 | 18/12 11h57 | 1 | Contrôle des dates (R1) | `0519089` | 2027-02-30 : refus date invalide ; 2027-2-10 : refus ; 10→10 : refus départ ; arrivée 2026-12-10 : refus passé ; arrivée le jour même : acceptée | Bogue trouvé avant le commit : l'arrivée était testée deux fois et le départ jamais, corrigé |
| 2 | 18/12 12h05 | 1 | Durée et adulte (R4) | `29b1698` | 10/02→13/03 (31 nuits) : refus ; 10/02→12/03 (30 nuits) : accepté ; Vanille 0/1 : refus adulte | Ajout du refus des enfants négatifs (cas limite, envoi par curl) |
| 3 | 18/12 12h15 | 1 | Capacité (R3) | `3b50fef` | Ylang 2/1 : refus (3 pour 2) ; Vanille 2/4 : accepté ; Vanille 2/5 : refus (5 pour 4) | Arrondi supérieur avec intdiv(enfants + 1, 2) ; fautes des messages corrigées |
| 4 | 18/12 13h14 | 2 | Coefficient de saison (R5) | `391a08a` | 14/07 : 120 ; 15/07 : 150 ; 15/09 : 150 ; 16/09 : 120 ; 15/12 : 150 ; 05/01 : 150 ; 06/01 : 100 | Haute saison d'hiver à cheval sur deux années : condition avec OU |
| 5 | 18/12 13h22 | 2 | Week-end et prix d'une nuit (R6) | `4ea46aa` | Vanille : jeudi 04/02/2027 180 000 ; vendredi 05/02/2027 216 000 ; vendredi 16/07/2027 324 000 | Arrondi avec intdiv(… + 5000, 10000), sans float |
| 6 | 18/12 13h31 | 2 | Correction du type de retour de `coefficientSaison` | `d6336e4` | Toutes les saisons et tous les prix de nuit : corrects | Bogue : type `nuit` au lieu de `int`, tout le niveau 2 plantait ; repéré par le script de vérification |
| 7 | 18/12 13h31 | 2 | Calcul du séjour minimal (R7) | `9652555` | 24→27/12/2027 : 5 ; 14→16/07/2027 : 3 ; 20→23/12/2027 : 3 | Bogue corrigé : borne de Noël écrite `12-14` au lieu de `12-24` |
| 8 | 18/12 13h36 | 2 | Contrôle du séjour minimal dans `refus()` | `31003b9` | — | R7 et R2 contrôlés seulement si la demande est valide, refus cumulables |
| 9 | 18/12 13h39 | 2 | Correction de l'appel de disponibilité dans `refus()` | `7e9f403` | `refus()` ne plante plus | `estLibre` appelé en statique et sans la date de départ ; message « nuits minimum » complété |
| 10 | 18/12 13h40 | 2 | Branchement de `refus()` dans `POST /devis` | `f136604` | 15 essais du niveau 1 toujours conformes ; Vanille 24→27/12/2027 : refus 5 nuits ; 14→16/07/2027 : refus 3 nuits ; 20→23/12/2027 : accepté | Le contrôleur appelait `verifier()` seul, R7 ne s'affichait jamais |
| 11 | 18/12 14h04 | 2 | Affichage du devis complet dans `POST /devis` | `9c71b77` | — | L'appel à `Devis::calculer()` ne suivait pas la signature de B : erreur 500 sur toute demande valide |
| 12 | 18/12 14h06 | 2 | Correction de l'appel au calcul du devis | `e0acb1d` | Exemples A, B, C, D, D2, E, F, G, H du sujet : nuits, sous-total, remise, net, taxe, acompte conformes ; prix des nuits 180 000 / 216 000 / 324 000 ; séjour minimal 24→27/12 refus, 14→16/07 refus, 20→23/12 accepté ; refus du niveau 1 toujours affichés | Lignes du devis construites à partir du résultat de `Devis::calculer()` ; capture `niveau2-devis-fidelite.png` (exemple D) |
| 13 | 18/12 14h33 | 3 | Table de décision de l'annulation dans `NOTES.md` | `52de68f` | — | Faite avant le code : une ligne par palier, pour les deux saisons |
| 14 | 18/12 14h38 | 3 | Calcul de la pénalité (R13, R14) | `0e2ff9d` | Rakoto : 0 / 136 800 / 319 200 ; août : 0 / 1 020 600 / 1 020 600 / 1 458 000 | Seuils doublés si la nuit d'arrivée est en haute saison |
| 15 | 18/12 14h51 | 3 | Annulation logique et route `POST /annuler/@id` | `dc4d177` | Annulation de la n° 3 le 03/01/2027 : pénalité 136 800, remboursement 200 | Oubli de `use PDO;` dans `Annulation.php` : erreur de type au premier appel, corrigé avant le commit |
| 16 | 18/12 14h51 | 3 | Réponses aux questions 5 et 6 dans `NOTES.md` | `081a16e` | — | Question 5 : seule la nuit d'arrivée compte ; question 6 : informations perdues avec un `DELETE` |
| 17 | 18/12 15h00 | 3 | Jeux d'essai du niveau 3 et capture d'une annulation | (ce commit) | Rakoto 27/12, 03/01, 05/01 conformes ; août 13/07, 28/07, 06/08, 07/08 conformes (réservation insérée directement, `/reserver` pas encore fait) ; refus : inconnue, déjà annulée, séjour terminé, date invalide ; après annulation, Ylang 10→14/01 de nouveau disponible ; séjour annulé non compté pour la fidélité | Capture `niveau3-annulation.png` |
| 18 | 18/12 15h03 | 3 | Fusion de `personne-A` dans `dev` avec `/reserver` de B | `fbdddeb` | Réservation Vanille 10→15/08/2027 : net 1 458 000, taxe 20 000, versé 438 000 ; même séjour une 2e fois : refus ; annulations 13/07, 28/07, 06/08, 07/08 conformes ; réservation recréée après annulation : acceptée | Conflits sur `index.php` et `NOTES.md` : les deux routes et les deux lignes d'architecture gardées |
| 19 | 18/12 15h05 | 3 | Capture d'une réservation | (ce commit) | Message de confirmation et réservation n° 11 dans le tableau | Capture `niveau3-reservation.png` |
| 20 | 18/12 15h10 | Bonus | Bonus A : prochaine arrivée libre | `6b8fd95` | Ylang 4 nuits dès le 08/01/2027 : 16/01 ; Ylang 2 nuits : 08/01 ; Vanille 5 nuits dès le 27/02 : 08/03 ; Baobab 7 nuits dès le 01/02 : 09/02 ; Ylang fermé toute l'année : aucune ; bungalow 99, 0 nuit et date invalide : refus | Formulaire ajouté à la page ; recherche jamais avant la date du jour |
| 21 | 18/12 15h10 | Bonus | Bonus B : déclencheur contre les chevauchements | `24776bc` | Deux `INSERT` directs : Ylang 16→18/01 accepté, Ylang 13→15/01 refusé avec `CHEVAUCHEMENT` | Même condition stricte que `estLibre()` |
| 22 | 18/12 15h10 | Bonus | Bonus dans `NOTES.md` et réponse à la question bonus | `70fe61b` | — | Le déclencheur complète `BEGIN IMMEDIATE`, il ne le remplace pas |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `6308afb`, `f02b218` | Disponibilité correcte : comparaisons strictes, seulement `CONFIRMEE`, fermetures prises en compte, paramètres liés ; `ignorerId` vérifié (Ylang 10→14 libre en ignorant la n° 3, occupé sinon). Remarque : `ReservationModel` et `BungalowModel` ouvrent chacun leur propre connexion dans le constructeur ; pour R15, la vérification et l'insertion devront utiliser la même connexion dans la même transaction `BEGIN IMMEDIATE`, donc il faudra pouvoir passer le `PDO` au constructeur. Détail : le refus affiche « occupé » aussi pour une fermeture (Vanille 2→4 mars), « occupé ou fermé » serait plus clair | `a4f9215` : `ReservationModel` accepte maintenant le `PDO` dans son constructeur |
| 2 | `bf1cc0e`, `9441ad4`, `9b8105e`, `e130faf` | Calcul du devis correct : aucun `float`, arrondis avec `intdiv`, égalité des remises gagnée par la longue durée, fidélité à 0 en haute saison, taxe sur 7 nuits au plus, acompte arrondi au millier supérieur et limité au net ; exemples A à H conformes. Remarque : `calculer()` crée un `ReservationModel` sans lui passer le `PDO`, donc une seconde connexion pour compter les séjours terminés ; dans `/reserver`, ce comptage se fait hors de la transaction | |
| 3 | `1a0eb2c`, `f7ef189`, `4d16566` | `reserver()` correct : `BEGIN IMMEDIATE` avant la vérification, `ROLLBACK` en cas de refus et dans le `catch`, même connexion pour la vérification et l'insertion ; double réservation refusée sur la page ; `concurrence.php` : 2 réservations sans verrou, 1 seule avec `reserver()`. Remarque : si la base reste verrouillée au-delà du délai d'attente, l'exception remonte jusqu'à une erreur 500 ; un message « réessayez » serait plus clair pour le client | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | — (posée par B) |
| 2 | `niveau-2` | — (posée par B) |
| 3 | `niveau-3` | |
