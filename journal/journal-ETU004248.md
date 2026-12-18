# Journal de bord individuel

**Nom et prénom :** FAVRE Vinod
**Numéro étudiant :** ETU004248
**Binôme avec :** Andrianarijaona i Aina Hendrinosoa (ETU004183)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 | 12:50 | 1 | Methode de disponibilite | c7afe54 |  | Oublie de test |
| 2 | 13:02 | 1 | Creation de test de disponibilite | 31dad0a| Ok : bungalow, 2027-01-13 -> 2027-01-15  | |
| 3 | 13:29 | 1 | Integration de disponibilite() | 50287c1 | Test avec devis.sh Ok | Modification necessaire |
| 4 | 14:45 | 3 | Ajout du calcul d'annulation et test | f780b03 | Ok : Hors saison et haute saison | |
| 5 | 15:08 | 3 | Finalisation de l'annulation | d33f539 | Limite | |
| 6 | 15:27 | 3 | Ajout du reservation | 8d76a4d | Enregistrement et refus de reservation | Confusion entre controleur et modele |
| 7 | 15:35 | 3 | Ajout du script d'occurence | 146ef39 | `php concurrence.php` | ecriture du code pas faisable sans IA personellement |


## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | e8eacca | Structure un peu difficile a adapter (requete un sql dans "Controleur") | 50287c1 |
| 2 | 2fde2b0 | Definition des jours static | Aucune modification |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | 50287c1 |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | 8d76a4d | 
