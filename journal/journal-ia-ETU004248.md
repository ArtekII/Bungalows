# Journal d'usage de l'IA individuel

**Nom et prénom :** FAVRE Vinod
**Numéro étudiant :** ETU004248
**Binôme avec :** Andrianarijaona i Aina Hendrinosoa (ETU004183)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | 11h30 | ChatGPT | Condition de chevauchement de deux periodes, et requete fermeture | gardee | | Test requete dans la base | c7afe54 |
| 2 | 12:56 | ChatGPT | Code php de test de disponibilite | gardee |  | | |
| 3 | 13:20 | ChatGPT | Ce qu'il faut modifier pour integrer la methode qui verifie la disponibilite | modifiee |Changement de la connexion a la base pour le model et test | | 50287c1 |
| 4 | 14:24 | ChatGPT | Verification d'annulation de reservation et test | modifiee | Calcul de nombre de jour, verification haute saison, verification date | | f780b03 |
| 5 | 15:18 | ChatGPT | Verification de reservation | modifiee | Appel au controleur, ajout de colonne manquant | Test sur navigateur| 8d76a4d |
| 6 | 15:32 | ChatGPT | Code du script d'occurence | modifiee | Ajout du declare(strict_types=`), l'autoload | `php concurrence.php` |



## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré :
L’IA a proposé des noms de colonnes incorrects pour l’annulation. La verification dans schema.sql a permis de les corriger.
2. Une chose comprise grâce à elle : J’ai compris comment détecter un chevauchement et pourquoi une arrivée le jour d’un départ reste possible.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : 3. Je sais expliquer R15 : BEGIN IMMEDIATE protège la vérification de disponibilité et l’insertion dans une même transaction.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
