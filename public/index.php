<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::route('POST /reserver', function () {

    $donnees = Flight::request()->data->getData();

    $client = trim($donnees['client'] ?? '');
    $menu = $donnees['menu'] ?? '';
    $couverts = $donnees['couverts'] ?? '';

    $date_debut = $donnees['date_debut'] ?? '';
    $date_fin = $donnees['date_fin'] ?? '';
    $dateJour = $donnees['date_jour'] ?? '2026-03-02';

    $saisie = [
        'client' => $client,
        'menu' => $menu,
        'couverts' => $couverts,
        'date_debut' => $date_debut,
        'date_fin' => $date_fin
    ];

    $pdo = Database::connexion();

    $message = null;
    $type = 'succes';

    // R1 : vérifier le nom du client
    $nombreCaracteres = preg_match_all('/./us', $client);

    if ($nombreCaracteres < 1 || $nombreCaracteres > 40) {

        $message = 'R1 : le nom du client doit contenir entre 1 et 40 caractères.';
        $type = 'erreur';

    }

    // R1 : vérifier le nombre de couverts
    elseif (!preg_match('/^[0-9]+$/', (string) $couverts)
        || (int) $couverts < 1
        || (int) $couverts > 50) {

        $message = 'R1 : le nombre de couverts doit être un entier entre 1 et 50.';
        $type = 'erreur';

    }

    // R1 : vérifier si le menu existe
    else {
        
        $stmt = $pdo->prepare(
            'SELECT prix FROM menus WHERE code = :code'
        );

        $stmt->execute([':code' => $menu]);

        $prix = $stmt->fetchColumn();

        if ($prix === false) {

            $message = 'R1 : le menu sélectionné n’existe pas.';
            $type = 'erreur';

        }  else {

            // R2 : vérifier le format et l'existence des dates
            $debut = DateTime::createFromFormat('!Y-m-d', $date_debut);
            $fin = DateTime::createFromFormat('!Y-m-d', $date_fin);

            if (
                $debut === false ||
                $debut->format('Y-m-d') !== $date_debut ||
                $fin === false ||
                $fin->format('Y-m-d') !== $date_fin
            ) {

                $message = 'R2 : les dates doivent être valides au format AAAA-MM-JJ.';
                $type = 'erreur';

            }

            // R2 : vérifier que la date de fin n'est pas avant le début
            elseif ($debut->diff($fin)->format('%r%a') < 0) {

                $message = 'R2 : la date de fin doit être superieure ou égale à la date de début.';
                $type = 'erreur';

            }

            // R2 : vérifier que la durée ne dépasse pas 5 jours
            elseif ((int) $debut->diff($fin)->format('%r%a') + 1 > 5) {

                $message = 'R2 : la réservation ne peut pas depasser 5 jours.';
                $type = 'erreur';

            } else {
    // R3 : vérifier que la réservation commence au moins 2 jours après dateJour

            $jourMinimum = DateTime::createFromFormat('!Y-m-d', $dateJour);

            if ($jourMinimum === false || $jourMinimum->format('Y-m-d') !== $dateJour) {
                $message = "La date du jour est invalide.";
                $type = "erreur";
            } else {
                // Ajouter 2 jours à dateJour
                $jourMinimum->modify('+2 days');

                if ($debut < $jourMinimum) {
                    $message = "R3 : la réservation doit commencer au moins 2 jours après la date du jour.";
                    $type = "erreur";
                } else {
                    // R4 : vérifier les places disponibles

                    // On commence par le premier jour demandé
                    $jour = clone $debut;

                    // On vérifie chaque jour de la réservation
                    while ($jour <= $fin) {

                        // Transformer la date en texte
                        $date = $jour->format('Y-m-d');

                        // Calculer les couverts déjà réservés pour ce jour
                        $requete = $pdo->prepare(
                            "SELECT COALESCE(SUM(couverts), 0)
                            FROM reservations
                            WHERE statut = 'confirmee'
                            AND date_debut <= :date
                            AND date_fin >= :date"
                        );

                        $requete->execute([
                            ':date' => $date
                        ]);

                        $couvertsReserves = (int) $requete->fetchColumn();

                        // Ajouter les couverts de la nouvelle réservation
                        $total = $couvertsReserves + (int) $couverts;

                        // Vérifier si la capacité de 120 est dépassée
                        if ($total > 120) {
                            $message = "R4 : il n'y a pas assez de places pour le jour " . $date;
                            $type = "erreur";
                            break;
                        }

                        // Passer au jour suivant
                        $jour->modify('+1 day');
                    }

                    $montant = calculerMontant( $prix, $couverts, $debut, $fin, $dateJour);
                    // Si aucun jour ne dépasse la capacité, enregistrer la réservation
                    if ($message === null) {

                        $requete = $pdo->prepare(
                            "INSERT INTO reservations
                            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
                            VALUES
                            (:client, :menu, :couverts, :date_debut, :date_fin, :montant, 'confirmee', :date_reservation)"
                        );

                        $requete->execute([':client' => $client,
                            ':menu' => $menu,
                            ':couverts' => $couverts,
                            ':date_debut' => $date_debut,
                            ':date_fin' => $date_fin,
                            ':montant' => $montant,
                            ':date_reservation' => $dateJour
                        ]);

                        $message = "Réservation enregistrée avec succès ! Montant : "
                            . number_format($montant, 0, '', ' ') . ' Ar.';
                        $type = "succes";
                    }
                }
            }
        }
        }

        

    }

    Flight::render('accueil', [
        'reservations' => $pdo->query(
            'SELECT * FROM reservations ORDER BY date_debut, id'
        )->fetchAll(),

        'menus' => $pdo->query(
            'SELECT code, libelle, prix FROM menus ORDER BY prix'
        )->fetchAll(),

        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour
    ]);
});

// Annuler une réservation et calculer le remboursement selon R8.
Flight::route('POST /annuler/@id', function (string $id) {
    $donnees = Flight::request()->data->getData();
    $dateJour = $donnees['date_jour'] ?? '2026-03-02';
    $pdo = Database::connexion();

    $message = null;
    $type = 'succes';

    $jour = DateTime::createFromFormat('!Y-m-d', $dateJour);
    if (!ctype_digit($id)
        || $jour === false
        || $jour->format('Y-m-d') !== $dateJour) {
        $message = 'R8 : le numéro ou la date du jour est invalide.';
        $type = 'erreur';
    } else {
        $requete = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
        $requete->execute([':id' => $id]);
        $reservation = $requete->fetch();

        if ($reservation === false || $reservation['statut'] !== 'confirmee') {
            $message = 'R8 : réservation inconnue ou déjà annulée.';
            $type = 'erreur';
        } else {
            $debut = DateTime::createFromFormat('!Y-m-d', $reservation['date_debut']);
            $ecart = (int) $jour->diff($debut)->format('%r%a');

            if ($ecart < 0) {
                $message = 'R8 : la réservation a déjà commencé et ne peut plus être annulée.';
                $type = 'erreur';
            } else {
                if ($ecart >= 7) {
                    $pourcentage = 100;
                } elseif ($ecart >= 3) {
                    $pourcentage = 50;
                } else {
                    $pourcentage = 0;
                }

                $remboursement = intdiv((int) $reservation['montant'] * $pourcentage, 100);
                $miseAJour = $pdo->prepare(
                    "UPDATE reservations
                    SET statut = 'annulee', date_annulation = :date_annulation,
                        remboursement = :remboursement
                    WHERE id = :id AND statut = 'confirmee'"
                );
                $miseAJour->execute([
                    ':date_annulation' => $dateJour,
                    ':remboursement' => $remboursement,
                    ':id' => $id
                ]);

                $message = 'Annulation effectuée. Remboursement : '
                    . number_format($remboursement, 0, '', ' ') . ' Ar ('
                    . $pourcentage . ' %).';
            }
        }
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query(
            'SELECT * FROM reservations ORDER BY date_debut, id'
        )->fetchAll(),
        'menus' => $pdo->query(
            'SELECT code, libelle, prix FROM menus ORDER BY prix'
        )->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => [],
        'dateJour' => $dateJour
    ]);
});

// Fonction pour calculer le montant d'une réservation
function calculerMontant($prix, $couverts, $debut, $fin, $dateJour)
{
    // Calculer le nombre de jours de réservation
    $nombreJours = (int) $debut->diff($fin)->format('%a') + 1;

    // Calculer le nombre total de repas
    $repas = (int) $couverts * $nombreJours;

    // R5 : calculer le prix de base
    $montant = $repas * (int) $prix;

    // Calculer l'écart entre la date du jour et le début
    $jourActuel = DateTime::createFromFormat('!Y-m-d', $dateJour);

    $ecart = (int) $jourActuel->diff($debut)->format('%r%a');

    // R5 : ajouter 10 % si la réservation est express
    if ($ecart >= 2 && $ecart <= 4) {
        $majoration = intdiv($montant * 10, 100);
        $montant = $montant + $majoration;
    }

    // R6 : retirer 10 % si le nombre de repas est au moins 100
    if ($repas >= 100) {
        $remise = intdiv($montant * 10, 100);
        $montant = $montant - $remise;
    }

    // R7 : arrondir à la centaine supérieure
    $montant = intdiv($montant + 99, 100) * 100;

    return $montant;
}

Flight::start();
