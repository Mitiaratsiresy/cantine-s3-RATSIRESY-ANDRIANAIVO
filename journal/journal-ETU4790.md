# Journal de travail : ETU004790

- **Nom et prénom** : RATSIRESY Aromitia Fandresena
- **Numéro d'étudiant** : ETU004790
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/Mitiaratsiresy/cantine-s3-RATSIRESY-ANDRIANAIVO.git
- **Binôme** : ANDRIANAIVO Sambatriniaina Shania (ETU004844)

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | T1 : route POST de réservation, enregistrement montant 0 | `2854daf` | Soumission HTTP valide : réponse 200, message de succès, montant 0 et statut confirmé | À faire avec l'étudiant B |
| 2026-12-18 | T2 : validations R1 et R2 | `a226db7`| N1-01, N1-02 et N1-04 à N1-14 vérifiés. N1-03 et N1-15 à N1-24 restent à tester. | Relecture de l'étudiant B à faire |
| 2026-12-18 | T6 : route d'annulation R8 | À compléter après commit | Tests HTTP équivalents : remboursements 100 %, 50 % et 0 % vérifiés; réservation commencée, déjà annulée et numéro inconnu refusés. | Relecture de l'étudiant B à faire |

## Difficultés rencontrées

La page répondait en erreur lorsque la base SQLite n'existait pas. J'ai exécuté `php bin/init-db.php`, puis vérifié que la page d'accueil répondait en HTTP 200.

## Apprentissages

Les données d'un formulaire doivent être validées côté serveur, même si les champs sont affichés comme texte ou nombres dans le navigateur. Les requêtes préparées séparent les valeurs utilisateur du SQL. Pour tester une logique de dates, je passe une date de référence en paramètre au lieu de dépendre de l'horloge de l'ordinateur.
