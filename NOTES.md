# Notes du binôme

**Binôme :** Vinod FAVRE (ETU004248) et Andrianarijaona i Aina Hendrinosoa (ETU004183)
**Groupe / classe :** Groupe B

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation (R1, R3, R4) | Disponibilite (R2) |
| 2 | | |
| 3 | | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

`Models/Reservation.php` pour communiquer avec la base en utilisant `Base.php` 

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l’arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 ou plus (28 ou plus en haute saison) | 0 % | 0 % |
| 7 à 13 (14 à 27 en haute saison) | 30 % | 30 % |
| 2 à 6 (4 à 13 en haute saison) | 70 % | 70 % |
| 0 ou 1 (0 à 3 en haute saison), ou arrivée dépassée | 100 % | 100 % |

## Réponses aux questions

1. La condition unique qui couvre les 4 cas est `AND (arrivee < :depart AND depart > :arrivee)`
2. La disponibilite doit accepter une arrivee le jour d'un depart car le jour de depart d'un autre reservation ne compte pas comme une nuit, ce qui veut dire que la prochaine reservation peut y rester la nuit. Par exemple, un client quitte son bungalow le 14 janvier matin, un autre client peut alors s'y installer l'apres midi et y passer la nuit du 14 au 16. Les deux sejours ne partagent pas la meme nuit.
3. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
