# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | | ETU | |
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

1. Les contrôles navigateur sont côté client, donc contournables (HTML modifié, JS désactivé, requête POST directe). Le formulaire est volontairement en texte libre (views/accueil.php:79-98) pour accepter des valeurs fausses (abc, 10/04/2026, etc.), et la validation fait foi côté serveur en PHP (public/index.php:56-119 pour R1/R2). Sans contrôle serveur, des données invalides pourraient être enregistrées.
2. Elle est appliquée dans la vérification R4, jour par jour (public/index.php:142-174) : la requête ne somme que les réservations confirmées qui couvrent le jour testé (WHERE statut = 'confirmee' AND date_debut <= :date AND date_fin >= :date, public/index.php:148-160), puis compare couvertsReserves + couvertsDemandes <= 120 (166-170). Si on l’oubliait (en retirant statut = 'confirmee'), une réservation annulée serait comptée comme occupée ; avec les données de démo, la n°4 (Rasoa Hanta, 50 couverts, annulée, 10-11/03) bloquerait à tort des demandes (ex. N1-22 : 80 + 50 + 40 = 170), et Mme Hanta refuserait des clients alors qu’il reste des places.
3. L’ordre fixe est imposé par la chaîne if/elseif/else de POST /reserver (public/index.php:56-205) : R1 → R2 → R3 → R4. Le premier échec arrête la suite, donc un seul refus s’affiche et on évite des tests inutiles sur des données déjà invalides. Exemple : client="", menu="classique", couverts="20", date_debut="2026-04-12", date_fin="2026-04-11" viole R1 (nom vide) et R2 (fin avant début) ; le code s’arrête à R1 (56-64) et affiche uniquement « R1 : le nom du client... ».

### Niveau 2

1. 
2. 
3. 
