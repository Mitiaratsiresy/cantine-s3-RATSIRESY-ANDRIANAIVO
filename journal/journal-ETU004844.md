# Journal de travail : ETU004844

- **Nom et prénom** : ANDRIANAIVO Sambatriniaina Shania
- **Numéro d'étudiant** : ETU004844
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/Mitiaratsiresy/cantine-s3-RATSIRESY-ANDRIANAIVO.git
- **Binôme** : RATSIRESY Aromitia Fandresena (ETU004790)

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 15:15 | T3 : fichier `src/Disponibilite.php` (R3 délai de 2 jours, R4 disponibilité jour par jour) | 132e138 | N1-15, N1-16, N1-17, N1-18, N1-19, N1-20, N1-21, N1-22, N1-23, N1-24 | constantes CAPACITE_MAX et DELAI_MINIMUM, et la requête ne compte que les réservations confirmées. Remarque : chaque jour fait une requête SQL, ce qui est acceptable avec 5 jours au plus (R2). |
| 2026-12-18 15:50 | T3 : branchement de R3 puis R4 dans la route `POST /reserver` de `public/index.php` | 5d169ad | N1-15 à N1-24 |Ordre R1, R2, R3, R4 respecté, avec return après chaque refus : rien n'est enregistré. Remarque : si la date du jour est invalide (« abc »), verifierDelai plante ; ce cas n'est pas demandé par l'énoncé. |
| 2026-12-18 16:05 | Relecture de T1 d'Aromitia (route `POST /reserver`, enregistrement avec montant 0) | 2854daf (commit relu) | N1-09, N1-14 (réservation enregistrée) | Route correcte : lecture du formulaire, requête préparée, date du jour prise dans le formulaire. Remarque : si la date du jour est fausse (« abc »), la page plante (erreur 500) au lieu d'afficher un message. Pas demandé par l'énoncé. |
| 2026-12-18 16:10 | Relecture de T2 d'Aromitia (R1 et R2) | a226db7 (commit relu) | N1-01 à N1-14 | R1 et R2 corrects sur les 14 cas. Remarque : `ctype_digit` accepte « 007 » (compté comme 7), sans gravité. |
| 2026-12-18 16:20 | Combinaison de T1, T2 et T3 dans `public/index.php` (R1, R2, R3, R4 dans cet ordre) | 1d00b69 | N1-01 à N1-24 | Le code de T1 et T2 est conservé, avec seulement l'ajout de R3 et R4 avant l'enregistrement. Cas N1-15 à N1-24 rejoués par Aromitia sur le site. |

## Difficultés rencontrées

- **Port 8000 déjà utilisé.** Un ancien serveur PHP tournait encore en arrière-plan : `Address already in use`. Solution : `fuser -k 8000/tcp`, puis `composer start`.
- **`could not find driver`.** Le PHP du système n'avait pas le driver SQLite alors que le PHP de XAMPP l'avait. Solution : utiliser le PHP qui a `pdo_sqlite` pour `init-db.php` et pour le serveur.
- **Message de commit.** Mon premier commit s'appelait « commit interne : fausse T3 » alors que l'énoncé demande un message qui commence par `T3 :`. Comme il était déjà poussé, je ne l'ai pas réécrit. Les commits suivants ont un message plus clair.

## Apprentissages

J'ai compris qu'on compte les couverts jour par jour avec une boucle, et qu'il faut ignorer les réservations annulées avec `statut = 'confirmee'`. J'ai aussi compris que l'ordre R1, R2, R3, R4 compte : le premier refus s'affiche seul. À ne plus faire : mettre un message de commit qui ne commence pas par le numéro de la tâche.
