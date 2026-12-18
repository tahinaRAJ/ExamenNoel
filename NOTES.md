# Notes du binôme

**Binôme :** Prénom NOM (A) et Prénom NOM (B)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) | Disponibilité (R2) |
| 2 | Saisons, week-end, séjour minimal (R5 à R7) | Remises, taxe, acompte (R8 à R12) |
| 3 | Annulation (R13, R14) | Réservation sûre (R9, R15) |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. 
2. Le jour du départ n'est pas une nuit : le client qui part libère le bungalow le matin, il ne l'occupe plus la nuit suivante. Refuser une arrivée ce jour-là bloquerait une nuit libre et ferait perdre une location à la gérante. Exemple : Rakoto quitte Ylang le 14 janvier à 10 h, Rasoa arrive le 14 janvier à 14 h ; le ménage se fait entre les deux. C'est pourquoi la condition utilise des comparaisons strictes (`arrivee < depart_demande AND depart > arrivee_demande`) : avec `<=`, ces deux séjours seraient vus comme en conflit.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
