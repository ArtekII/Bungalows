# Journal de bord individuel

Nom et prénom : Andrianarijaona i Aina Hendrinosoa
Numéro étudiant : ETU004183
Binôme avec : FAVRE Vinod (ETU004248)

## Mode d'emploi

    Copiez ce modèle sous le nom journal-ETU suivi de votre numéro, par exemple journal/journal-ETU1234.md. Chaque personne du binôme tient son propre journal : deux fichiers, aucun conflit à la fusion.
    Remplissez-le au fil du travail, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
    Le hash s'obtient avec git log --oneline : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
    Validez et poussez le fichier avec le reste (git push) : il fait partie du dépôt public.



Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : 
Ajout du contrôle de capacité.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | (exemple) 18/12 10h50 | 1 | Contrôle de capacité (R3) | a1b2c3d | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 | 18/12 11h10 |1 |niveau1-1, verifier()[R1, R3, R4] |535d68f |devis.sh | fini|
| 2 | 18/12 12h24| 2|niveau2-1 ;Création du modele Tarif.php, continuer le route| 4b59212| curl|fini |
| 3 | 18/12 13:37|2 | Résolution de conflits github| | | |
| 4 | 18/12 14:02|2 | niveau2-2 ; Création des fonctions nuits(),saison(),prixNuit(),estWeekend(),sejourMinimal()| 3e60c6a| Test scenario| fini|
| 5| 18/12 14:14|2 | niveau2-3 adaptation de la fonction devis| fff74e8| Test scenario| fini|



## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | c7afe54| Proposition de création de view car on gère deux requêtes dans la fonction | |
| 3 | f780b03| trop de bloc if-else | |
| 3 | 8d76a4d| instantiation d'un controlleur dans le modèle | |
| 4 | 146f39| Aucune | |



## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | niveau-1 | 
| 2 | niveau-2 | fff74e8| |
| 3 | niveau-3 | |