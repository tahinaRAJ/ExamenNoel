# Journal de bord individuel

**Nom et prénom :** RAJAOBELINA Andriatahinasoa
**Numéro étudiant :** ETU4547
**Binôme avec :** HAMIDULLAH Ayman Zara (ETU4109)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 | 18/12 11h28 | 1 | Nettoyage du framework | `5951ccd` | `GET /` : 200 | |
| 2 | 18/12 11h55 | 1 | Disponibilité (R2) | `6308afb` | Ylang 14→16 : occupé ; 16→18 : accepté | |
| 3 | 18/12 11h57 | 1 | Modèle Bungalow | `1b1d74d` | Relecture | |
| 4 | 18/12 11h58 | 1 | Fonction `trouver()` | `ea86c6d` | Bungalow 99 : refus | |
| 5 | 18/12 12h06 | 1 | Contrôleur des devis | `be6da9c` | Relecture | |
| 6 | 18/12 12h06 | 1 | Route `POST /devis` | `f02b218` | Vanille 2→4 mars : occupé (fermeture) | |
| 7 | 18/12 13h22 | 2 | Séjours terminés (R9) | `12e8001` | Faly : 5 ; Rakoto : 2 ; `"  FALY@exemple.MG "` : 5 | |
| 8 | 18/12 13h26 | 2 | Remises (R8 à R10) | `bf1cc0e` | C : longue durée 10 % ; D : fidélité 8 % | |
| 9 | 18/12 13h28 | 2 | Taxe de séjour (R11) | `9441ad4` | F (14 nuits) : 28 000 | |
| 10 | 18/12 13h30 | 2 | Acompte (R12) | `9b8105e` | A : 184 000 ; G : net entier | |
| 11 | 18/12 13h32 | 2 | Calcul complet du devis | `e130faf` | Cas A à H : conformes | |
| 12 | 18/12 13h36 | 2 | Réponse à la question 3 | `62344b1` | Relecture | |
| 13 | 18/12 14h38 | 3 | Connexion PDO optionnelle dans `ReservationModel` | `a4f9215` | `GET /` et `POST /devis` inchangés | Nécessaire pour les deux connexions de `concurrence.php` |
| 14 | 18/12 14h41 | 3 | Réservation sûre `reserver()` (R15) | `1a0eb2c` | Verrou tenu : 2e connexion refusée ; après `COMMIT` : occupé ; exception : `ROLLBACK` | |
| 15 | 18/12 14h43 | 3 | Contrôleur de réservation | `9630014` | Relecture | |
| 16 | 18/12 14h45 | 3 | Route `POST /reserver` | `f7ef189` | Vanille 10→15 août 2027 : net 1 458 000, taxe 20 000, versé 438 000 ; 2e fois : refus | |
| 17 | 18/12 14h50 | 3 | Script `concurrence.php` | `4d16566` | (a) 2 réservations ; (b) 1 seule | Base temporaire, `data/` non modifié |
| 18 | 18/12 14h52 | 3 | Question 7 et architecture du niveau 3 | `8ba8be6` | Relecture | |
| 19 | 18/12 14h52 | 3 | Vérification de R9 | `1a0eb2c` | Séjour futur : 0 ; annulé : 0 ; départ le jour même : compté | Aucune modification de `sejoursTermines()` |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `3b50fef` | `Validation.php` correct sur les 15 essais du niveau 1 (date invalide seule, refus cumulés) | Aucune : code correct, rien à modifier |
| 2 | `391a08a`, `4ea46aa`, `9652555` | `Tarif` correct : saisons avec bornes incluses (hiver à cheval sur deux années), week-end multiplié avec la saison, arrondi avec `intdiv` ; cas A à H et séjour minimal conformes. Remarque : `Validation::bungalow()` refait la requête de `BungalowModel::trouver()`, qui n'est plus appelée : garder une seule des deux | Aucune : les deux méthodes donnent le même résultat, choix laissé pour après la livraison |
| 3 | `0e2ff9d`, `dc4d177` | `Annulation` correcte sur les 7 essais du sujet et les refus (inconnue, déjà annulée, séjour terminé) ; seuils doublés sur la seule nuit d'arrivée ; `UPDATE ... WHERE statut = 'CONFIRMEE'` + `rowCount()` empêche une double annulation. Remarque : `annuler()` lit la table `reservation` directement au lieu de passer par `ReservationModel` | Aucune : comportement correct, accès direct conservé |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `6212396` |
| 2 | `niveau-2` | `be6708c` |
| 3 | `niveau-3` | |
