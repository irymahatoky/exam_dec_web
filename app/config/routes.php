<?php
use App\Controllers\TracteurController;

Flight::route('GET /', [TracteurController::class, 'journalier']);

Flight::route('GET /benefice', [TracteurController::class, 'getBeneficeParTracteur']);