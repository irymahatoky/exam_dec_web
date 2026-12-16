<?php
use App\Controllers\TracteurController;

Flight::route('GET /', [TracteurController::class, 'journalier']);

Flight::route('GET /benefice', [TracteurController::class, 'getBeneficeParTracteur']);

Flight::route('GET /benefice-jour', [TracteurController::class, 'beneficeJour']);

Flight::route('GET /disponibles',   [TracteurController::class, 'disponibles']);