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
    
}