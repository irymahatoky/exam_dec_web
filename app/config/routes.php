<?php
use App\Controllers\TracteurController;

Flight::route('GET /', [TracteurController::class, 'journalier']);

Flight::route('GET /benefice', [TracteurController::class, 'getBeneficeParTracteur']);

Flight::route('GET /benefice-jour', [TracteurController::class, 'beneficeJour']);

Flight::route('GET /disponibles',   [TracteurController::class, 'disponibles']);


Flight::route('GET /intervention/nouveau', [TracteurController::class, 'interventionForm']);
Flight::route('POST /intervention',        [TracteurController::class, 'interventionSave']);
Flight::route('GET /salaires',             [TracteurController::class, 'salaires']);
Flight::route('POST /salaires/taux',       [TracteurController::class, 'salairesTaux']);
