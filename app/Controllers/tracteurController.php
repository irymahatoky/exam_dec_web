<?php

namespace App\Controllers;

use App\Models\TracteurModel;
use Flight;

class TracteurController
{
    public function journalier(): void
    {
        $model = new TracteurModel(Flight::db());

        Flight::render('journalier', ['lignes' => $model->findJournalier()], 'body');
        Flight::render('layout', ['title' => 'Journalier']);
    }

    public function getBeneficeParTracteur () {

    $model = new TracteurModel(Flight::db());

    $resultats = $model->getBeneficeParTracteur();

    Flight::render('benefice', [ 'resultats' => $resultats ], 'body');
    Flight::render('layout', ['title' => 'benefice']);

}

public function beneficeJour(): void
{
    $model = new TracteurModel(Flight::db());
    Flight::render('benefice_jour', ['lignes' => $model->findBeneficeParJour()], 'body');
    Flight::render('layout', ['title' => 'Bénéfice par jour']);
}

public function disponibles(): void
{
    $date   = Flight::request()->query->date ?: date('Y-m-d');
    $erreur = null;
    $liste  = [];

    $d = \DateTime::createFromFormat('Y-m-d', $date);
    if (!$d || $d->format('Y-m-d') !== $date) {
        $erreur = 'Date invalide.';
        $date   = date('Y-m-d');
    } else {
        $liste = (new TracteurModel(Flight::db()))->findDisponibles($date);
    }

    Flight::render('disponibles', [
        'tracteurs' => $liste,
        'date'      => $date,
        'erreur'    => $erreur,
    ], 'body');
    Flight::render('layout', ['title' => 'Disponibilité']);
}
    
}