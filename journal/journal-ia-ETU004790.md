# Journal IA : ETU004790

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : RATSIRESY Aromitia Fandresena
- **Numéro d'étudiant** : ETU004790

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | GitHub Copilot | Diagnostic de l'erreur HTTP 500 | Conseil d'initialiser la base SQLite, appliqué | `php bin/init-db.php` a créé la base; `GET /` a répondu HTTP 200 | Sans commit pour l'instant |
| 2 | 2026-12-18 | Claude | Lister les tâches T1 à T8 avec responsable et relecteur | Gardée : le tableau reprend la répartition de l'énoncé | À compléter : comparée aux tableaux de répartition de `ENONCE.md` | Sans commit |
| 3 | 2026-12-18 | Claude | Ordre entre `composer install` et `git init` pour le premier commit « Projet de départ » | Gardée : faire `git init` et le premier commit avant `composer install`, puis `git status` avant `git add .` | À compléter : comparée à l'étape 2 de `AIDE-GIT.md` | Sans commit |
| 4 | 2026-12-18 | Claude | Commandes pour séparer les niveaux, et correction d'une étiquette posée sur le mauvais commit | Gardée : `git tag niveau-1` puis `git push origin niveau-1` | À compléter : comparée à l'étape 6 de `AIDE-GIT.md` | Sans commit |
| 5 | 2026-12-18 | Claude | Comment se partager le travail à deux avec Git (pull, push, un fichier par tâche) | Gardée : la variante avec une branche par personne n'est pas utilisée (non demandée par l'énoncé) | À compléter : comparée à `AIDE-GIT.md` | Sans commit |
| 6 | 2026-12-18 | Claude | Dépendances entre les tâches et découpage en phases | Gardée : T1 doit être poussée avant que R1 à R4 soient branchées dans la route | À compléter : comparée aux conseils de l'énoncé | Sans commit |
| 7 | 2026-12-18 | Claude | Que faire du fichier `NOTES.md` | Gardée : remplir le binôme, l'adresse du dépôt, les décisions et les réponses | À compléter : comparée à `ENONCE.md` section 7 | Sans commit |
| 8 | 2026-12-18 | Claude | Comment tester T1 et quelle donnée de test utiliser | Gardée : la donnée est le cas N1-17 de l'énoncé | À compléter : cas rejoué dans le navigateur | Sans commit |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : à compléter après relecture et tests personnels.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : à compléter avec une explication personnelle après avoir relu les routes et les requêtes SQL.
