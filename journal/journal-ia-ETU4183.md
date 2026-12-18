# Journal d'usage de l'IA individuel

**Nom et prénom :** Andrianarijaona i Aina Hendrinosoa
**Numéro étudiant :** ETU4183
**Binôme avec :** Favre Vinod (ETU4248)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 |  11h10 | Claude et Codex | Donne moi la fonction vérifier pour vérifier ces points | Modifiée( db obtenu à partir du construct passé) | Ajout du construct , suppression de l'affectation du db dans le controller et passage du db de l'index vers le controller | Données curl | `a1b2c3d` |
| 1 |11h54 |Claude |Fichier devis.sh pour simuler un utilisataeur et tester  | gardée tel quel | Aucune | Execution du script et vérification des réponses|  535d68f|
| 2 | 12h24|Claude | Création de tarif.php qui vérifie Cela[contexte déja instauré]| Modifié| ajout de saisons et nuit(), et saison() | scripts/Taris.php| e8eacca|
| 3 | 12h55|Claude |Création de scripts/test/Tarif.php |Gardé |Aucunes |Execution du script et vérification du résultat | 4b59212|
| 4 |  13h50 | Claude  | Adapte moi la fonction devis pour suivre ces nouvelles règles[contexte déja instauré] | Modifiée | Ajout des fonctions nuits() et saisons dans Controllers/Tarif| Données curl | 3e60c6a |
| 5 |  14h14 | Claude  | Adapte moi la fonction devis pour suivre ces nouvelles règles[R9] et donne moi des nouvelles données pour devis.sh| Modifiée | Implémentation du bout de code donné dans devis()| Test scenarion | fff74e8 |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré :
2. Une chose comprise grâce à elle :
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle :

L'IA s'est trompée sur le traitement de dates, il n'a pas respecté les normes déja instaurées dans le projet . Grâce à elle j'ai un peu plus compris le principe de curl. Une règle que je sais expliquer sans elle c'est R1

## Déclaration

- [ X ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ X ] Je peux expliquer l'ensemble du code livré.
