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
| 18-12-2026 15:40 | Questions de reflexion | d6a139d | | |
| 18-12-2026 | T6 : route `POST /annuler/@id` et règle R8 | non commité | N2-10 à N2-19 : tous conformes | Vérifiés en PHP CLI sur la route et la base SQLite |
| 18-12-2026 | T7 : essais niveau 2 et questions de réflexion | non commité | N2-01 à N2-19 : tous conformes | Avant chaque cas, base recréée avec `php bin/init-db.php` ; base restaurée depuis `seed.sql` après les essais |
| | | | | |


## Difficultés rencontrées

(Un problème, la cause trouvée, la solution.)

Runner: la commande `composer install`, mon ordinateur n'avait pas `composer` et l'installer necessitait une mise a jour complete du system. Je l'ai installe dans un conteneur `Docker`

## Apprentissages

(Deux ou trois phrases : une notion maintenant comprise, une erreur à ne plus faire.)

On peut runner des commandes a partir des conteneurs docker
