# Journal d'usage de l'IA individuel

**Nom et prénom :** RAJAOBELINA Andriatahinasoa
**Numéro étudiant :** ETU4547
**Binôme avec :** HAMIDULLAH Ayman Zara (ETU4109)


## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | 11h05 | Claude Code, Opus 5.5 | Explication : résumé des exigences de la gérante | Gardée | Aucune | Relecture avec l'énoncé | — |
| 2 | 11h15 | Claude Code, Opus 5.5 | Explication : organisation de `src/` (sous-dossiers, Model/Controller, impact sur Flight) | Gardée | Choix de Model et Controller seulement | Relecture | — |
| 3 | 11h25 | Claude Code, Opus 5.5 | Nettoyage du squelette Flight inutilisé | Modifiée | Gardé seulement `Model/` et `Controller/` vides | `GET /` : 200 | `5951ccd` |
| 4 | 11h35 | Claude Code, Opus 5.5 | Explication : étapes du niveau 1 pour la personne B | Gardée | Aucune | Relecture avec l'énoncé | — |
| 5 | 11h50 | Claude Code, Opus 5.5 | Correction du constructeur de `ReservationModel` | Modifiée | Connexion avec `Base::ouvrir()` dans le constructeur | `php -l`, relecture | `6308afb` |
| 6 | 11h52 | Claude Code, Opus 5.5 | Explication : rôle de `__construct` et où il est appelé | Gardée | Aucune | Relecture | — |
| 7 | 11h55 | Claude Code, Opus 5.5 | Fonctions requises au niveau 1 (noms à convenir avec A) | Modifiée | Adapté à `Validation::verifier()` de A | Relecture avec A | — |
| 8 | 13h00 | Claude Code, Opus 5.5 | Explication : étapes du niveau 2 pour la personne B | Gardée | Aucune | Relecture avec l'énoncé | — |
| 9 | 13h20 | Claude Code, Opus 5.5 | Fonctions requises au niveau 2 (`Devis`, `sejoursTermines`) | Modifiée | Adapté à `Tarif::detailNuits()` et `contientHauteSaison()` de A | Relecture avec A | — |
| 10 | 13h33 | Claude Code, Opus 5.5 | Explication : différence entre « non cumulable » (R10) et « non applicable » (R9) | Gardée | Aucune | Relecture des exemples C et E | `62344b1` |
| 11 | 13h45 | Claude Code, Opus 5.5 | Correction : annulation d'une fusion de `personne-B` dans `dev` | Gardée | Aucune | `dev` revenu sur `origin/dev` | — |
| 12 | 13h52 | Claude Code, Opus 5.5 | Correction : séjour minimal du 20 au 23 décembre attendu à 1 nuit par l'IA | Rejetée | Attendu corrigé à 3 nuits (haute saison dès le 15 décembre) | Relecture de R5 et R7, `Tarif::sejourMinimal()` : 3 | — |
| 13 | 13h53 | Claude Code, Opus 5.5 | Explication : R7 et la haute saison de décembre | Gardée | Aucune | Relecture de R5 et R7 | — |
| 14 | 14h30 | Claude Code, Opus 5.5 | Démarche : étapes du niveau 3 pour la personne B (réservation sûre, route, concurrence) | Gardée | Aucune | Relecture avec l'énoncé (section 5) | — |
| 15 | 14h33 | Claude Code, Opus 5.5 | Explication : règles du niveau 3 à ma charge (R15, R9) et rôle de `BEGIN IMMEDIATE` | Gardée | Aucune | Relecture de R9, R15 et de la procédure 2.4 | — |
| 16 | 15h00 | Claude Code, Opus 5.5 | Démarche : étapes restantes pour terminer le projet (relecture, journaux, étiquette `niveau-3`) | Gardée | Aucune | Relecture avec la liste de livraison (section 7) | — |
| 17 | 15h40 | Claude Code, Opus 5.5 | Vérification de tout le projet, bonus compris | Gardée | Aucune | 45 essais conformes ; bonus A : Ylang 3 nuits dès le 8 janvier, arrivée le 18 ; bonus B : second `INSERT` refusé avec `CHEVAUCHEMENT` (copie de la base) | — |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : Claude Code annonçait un séjour minimal égal à une nuit pour le séjour du vingt au vingt trois décembre. En relisant les règles de saison et de séjour minimal, nous avons vu que ces nuits sont en haute saison dès le quinze décembre, donc le minimum est de trois nuits.
2. Une chose comprise grâce à elle : BEGIN IMMEDIATE prend le verrou avant la vérification de disponibilité, donc un second client attend la fin de la transaction et voit ensuite le bungalow occupé. Un BEGIN simple ne prend le verrou que pendant la première insertion, donc trop tard.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : la disponibilité. Deux séjours se chevauchent si chacun commence avant la fin du second, avec des comparaisons strictes pour accepter une arrivée le jour du départ précédent.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
