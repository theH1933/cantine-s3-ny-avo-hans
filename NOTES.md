# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | ANDRIATAHINA Fiderana Ny Avo Josephson Rajaonasivony | ETU5005 | Ny-avo-020407 |
| Étudiant B | RABEARISOA Querido Alejandrino Hans | ETU004995 | theH1933 |

Adresse du dépôt public : https://github.com/theH1933/Exam-20261218.git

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

(Écrivez ici les choix du binôme : où se trouve chaque règle, pourquoi, les difficultés.)

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur peuvent être contournés. Il faut donc vérifier les saisies en PHP, côté serveur.
2. R4 compte uniquement les réservations confirmées. Sinon, les réservations annulées bloqueraient des places à tort.
3. L’ordre R1 → R2 → R3 → R4 garantit qu’un seul message s’affiche : celui de la première règle non respectée. Par exemple, un nom vide et une date de fin avant le début donnent un refus R1.

### Niveau 2

1. On garde l'argent en entiers pour éviter les imprécisions des nombres flottants : en PHP, `0.1 + 0.2 == 0.3` vaut `false`. Les Ariary restent exacts et les pourcentages sont calculés avec `intdiv`.
2. On conserve la ligne en passant son statut à `annulee`. La supprimer ferait perdre l'historique de la réservation et les informations d'annulation, notamment sa date et le remboursement effectué.
3. Passer la date du jour en paramètre rend les essais reproductibles, quelle que soit la date réelle du serveur. Cela permet aussi de tester facilement les limites (par exemple 2, 3 ou 7 jours avant le repas) sans attendre.
