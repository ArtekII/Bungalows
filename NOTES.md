# Notes du binôme

**Binôme :** Vinod FAVRE (ETU004248) et Andrianarijaona i Aina Hendrinosoa (ETU004183)
**Groupe / classe :** Groupe B

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation (R1, R3, R4) | Disponibilite (R2) |
| 2 | Etape 1 - 3 | |
| 3 | | Etape 1 - 3 |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

`Models/Reservation.php` pour communiquer avec la base en utilisant `Base.php` 
`Utils/Annulation.php` pour le calcul de l'annulation (penalite, reste du...)
`Controllers/ControleurAnnulation.php` pour que la route appelle la methode d'annulation
`test-annulation.php` pour tester la methode de calcul d'annulation
`test-disponibilite` pour tester la methode qui verifie la disponibilite

## Cas limites repérés (au moins 5)

| Exigence | Cas limite | Décision attendue | Comment vérifier |
|---|---|---|---|
| R13 | Annulation exactement 14 jours avant une arrivée hors haute saison | Aucune pénalité | Réservation de Rakoto du 10 janvier 2027, annulée le 27 décembre 2026 : pénalité 0 Ar, remboursement 137 000 Ar, reste dû 0 Ar. |
| R13 | Annulation exactement 7 jours avant une arrivée hors haute saison | Pénalité de 30 % du net | Même réservation, annulée le 3 janvier 2027 : pénalité 136 800 Ar, remboursement 200 Ar, reste dû 0 Ar. |
| R14 | Annulation exactement 28 jours avant une arrivée en haute saison | Aucune pénalité : seuil doublé | Arrivée le 10 août 2027, annulation le 13 juillet 2027 : pénalité 0 Ar. |
| Refus d’annulation | Nouvelle tentative sur une réservation déjà annulée | Refus sans modifier les montants enregistrés | Annuler une réservation, puis tenter de l’annuler à nouveau : message « Réservation déjà annulée ». |
| Refus d’annulation | Date d’annulation égale au départ | Refus : séjour terminé | Pour un départ le 14 janvier 2027, simuler cette même date et tenter l’annulation : message de refus et réservation inchangée. |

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
5. Le 15 Juillet 2027 s'agit du debut d'une haute saison. Madame Voahangy a mentioner etre plus severe en haute saison, surement a cause du hausse de demandes.
6. Supprimer la ligne (`DELETE`) serait une erreur car la penalite appliquee et le remboursement effectuer seront perdu.
7. Client A verifie "libre" -> Client B verifie "libre" -> Client A insere -> Client B insere.
`BEGIN IMMEDIATE` bloque la seconde ecriture avant sa verification puis celui ci detecte la reservation du premier.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
