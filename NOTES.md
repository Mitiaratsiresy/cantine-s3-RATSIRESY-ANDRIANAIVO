# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | RATSIRESY Aromitia Fandresena | ETU004790 | Mitiaratsiresy |
| Étudiant B | ANDRIANAIVO Sambatriniaina Shania| ETU004844 | Shania-ctr |

Adresse du dépôt public : `https://github.com/Mitiaratsiresy/cantine-s3-RATSIRESY-ANDRIANAIVO.git`

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

La route `POST /reserver` et les contrôles R1 et R2 sont dans `public/index.php`. R1 vérifie le nom, les couverts et l'existence du menu. R2 vérifie les dates et la durée de la période. R3 et R4 sont gérées par `App\Disponibilite`. Si tous les contrôles passent, une requête préparée enregistre une réservation confirmée avec un montant de 0. La route `POST /annuler/@id` applique R8 et conserve la ligne en changeant son statut. Le calcul de prix R5-R7 reste à réaliser par l'étudiant B.

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les champs du navigateur ne suffisent pas, car les contrôles côté client peuvent être contournés en envoyant directement une requête HTTP ou en modifiant le formulaire. Le serveur doit donc vérifier lui-même chaque valeur avant l'enregistrement.
2. Dans la requête de disponibilité R4, la somme porte uniquement sur les lignes dont `statut = 'confirmee'`. Si ce filtre est oublié, une réservation annulée occupe encore des places dans le calcul et la cantine peut refuser à tort de nouvelles demandes.
3. Un ordre fixe garantit que le premier message affiché est prévisible et correspond à la priorité du sujet. Par exemple, un client vide avec une date au mauvais format viole R1 et R2; R1 est contrôlée en premier, donc c'est le message R1 qui s'affiche.


