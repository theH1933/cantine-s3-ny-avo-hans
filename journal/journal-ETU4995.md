# Journal de travail : ETU<numéro>

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU<numéro>.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** : RABEARISOA Querido Alejandrino Hans
- **Numéro d'étudiant** : ETU004995
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/theH1933/Exam-20261218.git
- **Binôme** : ANDRIATAHINA Fiderana Ny Avo JOsephson Rajaonasivony(ETU5005)

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 18-12-2026 | Creation du depo git | base project |  | |
| 18-12-2026 14:50 | Installation des dependences | | Teste dans le navigateur | |
| 18-12-2026 15:35 | T4 : jeux d'essai du niveau 1 sur le code de A (route `POST /reserver`, R1 à R4) | edf0962 (code testé) | N1-01 à N1-24 : les 24 cas conformes (détail ci-dessous) | Relu par moi (B) : ordre R1 → R2 → R3 → R4 respecté, requêtes préparées, réservations annulées exclues de R4 (`statut = 'confirmee'`) |
| | | | | |
| | | | | |

## Jeux d'essai du niveau 1 (vérifiés le 18-12-2026)

Date du jour : `2026-03-02`. Base remise à zéro (`php bin/init-db.php`) avant chaque cas. Pour chaque refus, j'ai vérifié que la table garde ses 10 lignes (un refus n'enregistre rien) ; pour chaque acceptation, elle passe à 11 lignes.

| N° | Cas | Entrée | Résultat attendu | Résultat obtenu | OK |
|---|---|---|---|---|---|
| N1-01 | R1 · Nom absent | client « » ; classique ; 20 ; 2026-04-10 → 2026-04-10 | Refusé — R1 | « R1 : le nom du client doit contenir entre 1 et 40 caractères. » | ✅ |
| N1-02 | R1 · Nom fait seulement d'espaces | client « 3 espaces » ; classique ; 20 ; 2026-04-10 → 2026-04-10 | Refusé — R1 | « R1 : le nom du client doit contenir entre 1 et 40 caractères. » | ✅ |
| N1-03 | R1 · Nom de 41 lettres | client « a × 41 » ; classique ; 20 ; 2026-04-10 → 2026-04-10 | Refusé — R1 | « R1 : le nom du client doit contenir entre 1 et 40 caractères. » | ✅ |
| N1-04 | R1 · Couverts à zéro | Rakoto ; classique ; 0 ; 2026-04-10 → 2026-04-10 | Refusé — R1 | « R1 : le nombre de couverts doit être un entier entre 1 et 50. » | ✅ |
| N1-05 | R1 · Trop de couverts | Rakoto ; classique ; 51 ; 2026-04-10 → 2026-04-10 | Refusé — R1 | « R1 : le nombre de couverts doit être un entier entre 1 et 50. » | ✅ |
| N1-06 | R1 · Couverts non numérique | Rakoto ; classique ; abc ; 2026-04-10 → 2026-04-10 | Refusé — R1 | « R1 : le nombre de couverts doit être un entier entre 1 et 50. » | ✅ |
| N1-07 | R1 · Couverts avec virgule | Rakoto ; classique ; 12,5 ; 2026-04-10 → 2026-04-10 | Refusé — R1 | « R1 : le nombre de couverts doit être un entier entre 1 et 50. » | ✅ |
| N1-08 | R1 · Menu inconnu | Rakoto ; poulet ; 20 ; 2026-04-10 → 2026-04-10 | Refusé — R1 | « R1 : le menu sélectionné n'existe pas. » | ✅ |
| N1-09 | R1 · Limite haute : 50 couverts | Rakoto ; classique ; 50 ; 2026-04-20 → 2026-04-20 | Accepté | « Réservation enregistrée avec succès ! » | ✅ |
| N1-10 | R2 · Fin avant le début | Rakoto ; classique ; 20 ; 2026-04-12 → 2026-04-11 | Refusé — R2 | « R2 : la date de fin doit être supérieure ou égale à la date de début. » | ✅ |
| N1-11 | R2 · Date qui n'existe pas | Rakoto ; classique ; 20 ; 2026-02-30 → 2026-02-30 | Refusé — R2 | « R2 : les dates doivent être valides au format AAAA-MM-JJ. » | ✅ |
| N1-12 | R2 · Mauvais format de date | Rakoto ; classique ; 20 ; 10/04/2026 → 10/04/2026 | Refusé — R2 | « R2 : les dates doivent être valides au format AAAA-MM-JJ. » | ✅ |
| N1-13 | R2 · Six jours de suite | Rakoto ; classique ; 20 ; 2026-04-10 → 2026-04-15 | Refusé — R2 | « R2 : la réservation ne peut pas dépasser 5 jours. » | ✅ |
| N1-14 | R2 · Limite : cinq jours de suite | Rakoto ; classique ; 20 ; 2026-04-27 → 2026-05-01 | Accepté | « Réservation enregistrée avec succès ! » | ✅ |
| N1-15 | R3 · Début le jour même | Rakoto ; classique ; 20 ; 2026-03-02 → 2026-03-02 | Refusé — R3 | « R3 : la réservation doit commencer au moins 2 jours après la date du jour. » | ✅ |
| N1-16 | R3 · Début demain | Rakoto ; classique ; 20 ; 2026-03-03 → 2026-03-03 | Refusé — R3 | « R3 : la réservation doit commencer au moins 2 jours après la date du jour. » | ✅ |
| N1-17 | R3 · Limite : début dans 2 jours | Rakoto ; classique ; 20 ; 2026-03-04 → 2026-03-04 | Accepté | « Réservation enregistrée avec succès ! » | ✅ |
| N1-18 | R4 · Dernier couvert disponible (110 + 10 = 120) | Rakoto ; classique ; 10 ; 2026-03-11 → 2026-03-11 | Accepté | « Réservation enregistrée avec succès ! » | ✅ |
| N1-19 | R4 · Un couvert de trop (110 + 11 = 121) | Rakoto ; classique ; 11 ; 2026-03-11 → 2026-03-11 | Refusé — R4 | « R4 : il n'y a pas assez de places pour le jour 2026-03-11 » | ✅ |
| N1-20 | R4 · 3 jours, un jour juste complet | Rakoto ; classique ; 10 ; 2026-03-12 → 2026-03-14 | Accepté | « Réservation enregistrée avec succès ! » | ✅ |
| N1-21 | R4 · 3 jours, un jour dépassé | Rakoto ; classique ; 11 ; 2026-03-12 → 2026-03-14 | Refusé — R4 | « R4 : il n'y a pas assez de places pour le jour 2026-03-12 » | ✅ |
| N1-22 | R4 · Annulée non comptée (80 + 40 = 120) | Rakoto ; classique ; 40 ; 2026-03-10 → 2026-03-10 | Accepté | « Réservation enregistrée avec succès ! » | ✅ |
| N1-23 | R4 · Période qui recouvre plusieurs réservations | Rakoto ; classique ; 11 ; 2026-03-08 → 2026-03-12 | Refusé — R4 | « R4 : il n'y a pas assez de places pour le jour 2026-03-11 » | ✅ |
| N1-24 | R4 · Période sans autre réservation | Rakoto ; classique ; 50 ; 2026-03-20 → 2026-03-22 | Accepté | « Réservation enregistrée avec succès ! » | ✅ |

Bilan : **24 / 24 conformes**.

## Difficultés rencontrées

(Un problème, la cause trouvée, la solution.)

## Apprentissages

(Deux ou trois phrases : une notion maintenant comprise, une erreur à ne plus faire.)
