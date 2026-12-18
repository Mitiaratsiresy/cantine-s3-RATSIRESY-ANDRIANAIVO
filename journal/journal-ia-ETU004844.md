# Journal IA : ETU004844

- **Nom et prénom** : ANDRIANAIVO Sambatriniaina Shania
- **Numéro d'étudiant** : ETU004844

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Claude | Comprendre les erreurs du terminal (port 8000 déjà utilisé, `could not find driver`, erreur 500) | Gardée : arrêter l'ancien serveur avec `fuser -k 8000/tcp` et utiliser le PHP qui a SQLite | `composer start` redémarre, `php bin/init-db.php` fonctionne | Aucun commit |
| 2 | 2026-12-18 | Claude | Comment brancher R3 et R4 dans la route de `public/index.php` | Gardée, mais corrigée : l'IA avait d'abord dit que ma binôme brancherait R3 et R4, alors que l'énoncé (phase 2) dit que c'est moi, étudiante B | Cas N1-15 à N1-24 sur le vrai site (`composer start`) | 5d169ad, 1d00b69 |
| 3 | 2026-12-18 | Claude | Aide pour remplir mon journal de travail| Gardée, puis complétée par moi | Relecture des hash avec `git log --oneline` | Journal T3 |

## Bilan personnel

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : à compléter après relecture et tests personnels.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : à compléter avec une explication personnelle après avoir relu les routes et les requêtes SQL.