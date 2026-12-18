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

        } else {

            $message = 'R1 : les saisies sont correctes.';
            $type = 'succes';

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


Flight::start();
