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

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `6308afb`, `f02b218` | Disponibilité correcte : comparaisons strictes, seulement `CONFIRMEE`, fermetures prises en compte, paramètres liés ; `ignorerId` vérifié (Ylang 10→14 libre en ignorant la n° 3, occupé sinon). Remarque : `ReservationModel` et `BungalowModel` ouvrent chacun leur propre connexion dans le constructeur ; pour R15, la vérification et l'insertion devront utiliser la même connexion dans la même transaction `BEGIN IMMEDIATE`, donc il faudra pouvoir passer le `PDO` au constructeur. Détail : le refus affiche « occupé » aussi pour une fermeture (Vanille 2→4 mars), « occupé ou fermé » serait plus clair | |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |
