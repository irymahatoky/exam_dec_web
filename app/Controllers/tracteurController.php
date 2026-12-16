<?php

namespace App\Controllers;

use App\Models\TracteurModel;
use Flight;

class TracteurController
{
    public function journalier(): void
{
    $model = new TracteurModel(Flight::db());
    $date  = $this->dateFiltre();

    Flight::render('journalier', [
        'lignes' => $model->findJournalier($date),
        'date'   => $date,
    ], 'body');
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
    

/** Date du filtre ?date=... si elle est valide, sinon null. */
private function dateFiltre(): ?string
{
    $date = (string) (Flight::request()->query->date ?? '');
    $d = \DateTime::createFromFormat('Y-m-d', $date);
    return ($d && $d->format('Y-m-d') === $date) ? $date : null;
}

private function dateTimeValide(string $v): bool
{
    $d = \DateTime::createFromFormat('Y-m-d H:i', $v);
    return $d && $d->format('Y-m-d H:i') === $v;
}

/* ---------- Saisie d'une intervention ---------- */

private function renderForm(array $old, ?string $erreur): void
{
    $m = new TracteurModel(Flight::db());

    Flight::render('intervention_form', [
        'tracteurs'  => $m->findTracteurs(),
        'chauffeurs' => $m->findChauffeurs(),
        'parcelles'  => $m->findParcelles(),
        'old'        => $old,
        'erreur'     => $erreur,
        'ok'         => !empty(Flight::request()->query->ok),
    ], 'body');
    Flight::render('layout', ['title' => 'Nouvelle intervention']);
}

public function interventionForm(): void
{
    $this->renderForm([], null);
}

public function interventionSave(): void
{
    $r = Flight::request()->data;
    $old = [
        'id_tracteur'  => (int) $r->id_tracteur,
        'id_chauffeur' => (int) $r->id_chauffeur,
        'id_parcelle'  => (int) $r->id_parcelle,
        'debut'        => (string) $r->debut,
        'fin'          => (string) $r->fin,
        'recette'      => (string) $r->recette,
        'carburant'    => (string) $r->carburant,
    ];

    $debut = str_replace('T', ' ', $old['debut']);
    $fin   = str_replace('T', ' ', $old['fin']);

    $erreur = null;
    if (!$old['id_tracteur'] || !$old['id_chauffeur'] || !$old['id_parcelle']) {
        $erreur = 'Tracteur, chauffeur et parcelle sont obligatoires.';
    } elseif (!$this->dateTimeValide($debut) || !$this->dateTimeValide($fin)) {
        $erreur = 'Dates de début et de fin invalides.';
    } elseif ($fin <= $debut) {
        $erreur = 'La fin doit être postérieure au début.';
    } elseif (substr($debut, 0, 10) !== substr($fin, 0, 10)) {
        $erreur = 'Une tournée doit commencer et finir le même jour.';
    } elseif (!is_numeric($old['recette']) || $old['recette'] < 0
           || !is_numeric($old['carburant']) || $old['carburant'] < 0) {
        $erreur = 'Recette et gasoil doivent être des nombres positifs.';
    }

    if (!$erreur) {
        try {
            (new TracteurModel(Flight::db()))->saveTournee([
                'id_tracteur'  => $old['id_tracteur'],
                'id_chauffeur' => $old['id_chauffeur'],
                'id_parcelle'  => $old['id_parcelle'],
                'debut'        => $debut,
                'fin'          => $fin,
                'recette'      => (float) $old['recette'],
                'carburant'    => (float) $old['carburant'],
            ]);
            Flight::redirect('/intervention/nouveau?ok=1');
            return;
        } catch (\DomainException $e) {
            $erreur = $e->getMessage();
        }
    }

    $this->renderForm($old, $erreur);
}

/* ---------- Salaires ---------- */

private function renderSalaires(array $old, ?string $erreur): void
{
    $m    = new TracteurModel(Flight::db());
    $date = $this->dateFiltre();
    $taux = $m->findTaux();
    $dateMin = $taux
        ? date('Y-m-d', strtotime($taux[0]['date_effet'] . ' +1 day'))
        : date('Y-m-d');

    Flight::render('salaires', [
        'lignes'  => $m->findSalaires($date),
        'taux'    => $taux,
        'date'    => $date,
        'dateMin' => $dateMin,
        'old'     => $old,
        'erreur'  => $erreur,
        'ok'      => !empty(Flight::request()->query->ok),
    ], 'body');
    Flight::render('layout', ['title' => 'Salaires']);
}

public function salaires(): void
{
    $this->renderSalaires([], null);
}

public function salairesTaux(): void
{
    $r = Flight::request()->data;
    $old = [
        'date_effet' => (string) $r->date_effet,
        'taux_haut'  => (string) $r->taux_haut,
        'taux_bas'   => (string) $r->taux_bas,
    ];

    $d = \DateTime::createFromFormat('Y-m-d', $old['date_effet']);
    $erreur = null;
    if (!$d || $d->format('Y-m-d') !== $old['date_effet']) {
        $erreur = "Date d'effet invalide.";
    } elseif (!is_numeric($old['taux_haut']) || !is_numeric($old['taux_bas'])
           || $old['taux_haut'] < 0 || $old['taux_haut'] > 100
           || $old['taux_bas']  < 0 || $old['taux_bas']  > 100) {
        $erreur = 'Les pourcentages doivent être compris entre 0 et 100.';
    } else {
        try {
            (new TracteurModel(Flight::db()))->addTaux(
                $old['date_effet'], (float) $old['taux_haut'], (float) $old['taux_bas']
            );
            Flight::redirect('/salaires?ok=1');
            return;
        } catch (\DomainException $e) {
            $erreur = $e->getMessage();
        } catch (\PDOException $e) {
            $erreur = 'Un barème existe déjà à cette date.';
        }
    }

    $this->renderSalaires($old, $erreur);
}
}