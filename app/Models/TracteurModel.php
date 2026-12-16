<?php
namespace App\Models;

use PDO;

class TracteurModel {

public function __construct(private PDO $db) {}

public function findAllJournalier(): array
    {
        return $this->db->query('SELECT i.date_jour,
       t.immatriculation,
       c.nom                AS chauffeur,
       SUM(p.surface_ha)    AS hectares,
       SUM(tr.recette)      AS recette,
       SUM(tr.carburant)    AS gasoil
FROM intervention i
JOIN tracteur  t  ON t.id = i.id_tracteur
JOIN chauffeur c  ON c.id = i.id_chauffeur
JOIN tournee   tr ON tr.id_intervention = i.id
JOIN parcelle  p  ON p.id = tr.id_parcelle
GROUP BY i.id
ORDER BY i.date_jour, t.immatriculation;')->fetchAll();
    }

public function getBeneficeParTracteur()
{
        $sql = "SELECT
                    t.id,
                    t.immatriculation,
                    SUM(tour.recette - tour.carburant) AS benefice_total
                FROM tracteur t
                JOIN intervention i ON i.id_tracteur = t.id
                JOIN tournee tour ON tour.id_intervention = i.id
                GROUP BY t.id, t.immatriculation";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

public function findBeneficeParJour(): array
{
    return $this->db->query("
        SELECT i.date_jour,
               SUM(tr.recette)                 AS recette,
               SUM(tr.carburant)               AS gasoil,
               SUM(tr.recette - tr.carburant)  AS benefice
        FROM intervention i
        JOIN tournee tr ON tr.id_intervention = i.id
        GROUP BY i.date_jour
        ORDER BY i.date_jour
    ")->fetchAll();
}

public function findDisponibles(string $date): array
{
    $st = $this->db->prepare("
        SELECT t.id, t.immatriculation, t.versement_minimum
        FROM tracteur t
        WHERE NOT EXISTS (
            SELECT 1 FROM panne pa
            WHERE pa.id_tracteur = t.id
              AND :d BETWEEN pa.date_debut AND pa.date_fin
        )
        ORDER BY t.immatriculation
    ");
    $st->execute([':d' => $date]);
    return $st->fetchAll();
}


public function findJournalier(?string $date = null): array
{
    $sql = 'SELECT i.date_jour, t.immatriculation, c.nom AS chauffeur,
                   SUM(p.surface_ha) AS hectares,
                   SUM(tr.recette)   AS recette,
                   SUM(tr.carburant) AS gasoil
            FROM intervention i
            JOIN tracteur  t  ON t.id = i.id_tracteur
            JOIN chauffeur c  ON c.id = i.id_chauffeur
            JOIN tournee   tr ON tr.id_intervention = i.id
            JOIN parcelle  p  ON p.id = tr.id_parcelle'
         . ($date ? ' WHERE i.date_jour = :d' : '')
         . ' GROUP BY i.id ORDER BY i.date_jour, t.immatriculation';

    $st = $this->db->prepare($sql);
    $st->execute($date ? [':d' => $date] : []);
    return $st->fetchAll();
}

public function findTracteurs(): array
{
    return $this->db->query('SELECT id, immatriculation FROM tracteur ORDER BY immatriculation')->fetchAll();
}

public function findChauffeurs(): array
{
    return $this->db->query('SELECT id, nom FROM chauffeur ORDER BY nom')->fetchAll();
}

public function findParcelles(): array
{
    return $this->db->query('SELECT p.id, p.nom, p.surface_ha, c.nom AS client
                             FROM parcelle p JOIN client c ON c.id = p.client_id
                             ORDER BY c.nom, p.nom')->fetchAll();
}


public function saveTournee(array $d): void
{
    $jour = substr($d['debut'], 0, 10);

    $this->db->beginTransaction();
    try {
        // tracteur en panne ?
        $st = $this->db->prepare('SELECT 1 FROM panne WHERE id_tracteur = :t AND :j BETWEEN date_debut AND date_fin');
        $st->execute([':t' => $d['id_tracteur'], ':j' => $jour]);
        if ($st->fetchColumn()) {
            throw new \DomainException('Ce tracteur est en panne à cette date.');
        }

        // intervention existante pour ce tracteur ce jour-là ?
        $st = $this->db->prepare('SELECT id, id_chauffeur FROM intervention WHERE date_jour = :j AND id_tracteur = :t');
        $st->execute([':j' => $jour, ':t' => $d['id_tracteur']]);
        $inter = $st->fetch();

        if ($inter) {
            if ((int) $inter['id_chauffeur'] !== $d['id_chauffeur']) {
                throw new \DomainException('Ce tracteur a déjà un autre chauffeur ce jour-là.');
            }
            $idInter = (int) $inter['id'];
        } else {
            $st = $this->db->prepare('SELECT 1 FROM intervention WHERE date_jour = :j AND id_chauffeur = :c');
            $st->execute([':j' => $jour, ':c' => $d['id_chauffeur']]);
            if ($st->fetchColumn()) {
                throw new \DomainException('Ce chauffeur conduit déjà un autre tracteur ce jour-là.');
            }
            $st = $this->db->prepare('INSERT INTO intervention (date_jour, id_tracteur, id_chauffeur) VALUES (:j, :t, :c)');
            $st->execute([':j' => $jour, ':t' => $d['id_tracteur'], ':c' => $d['id_chauffeur']]);
            $idInter = (int) $this->db->lastInsertId();
        }

        // chevauchement avec une autre tournée de la même intervention ?
        $st = $this->db->prepare('SELECT 1 FROM tournee WHERE id_intervention = :i AND debut < :fin AND fin > :debut');
        $st->execute([':i' => $idInter, ':fin' => $d['fin'], ':debut' => $d['debut']]);
        if ($st->fetchColumn()) {
            throw new \DomainException('Cette plage horaire chevauche une autre tournée du même jour.');
        }

        // la tournée
        $st = $this->db->prepare('INSERT INTO tournee (id_intervention, id_parcelle, debut, fin, recette, carburant)
                                  VALUES (:i, :p, :debut, :fin, :r, :c)');
        $st->execute([':i' => $idInter, ':p' => $d['id_parcelle'], ':debut' => $d['debut'],
                      ':fin' => $d['fin'], ':r' => $d['recette'], ':c' => $d['carburant']]);

        $this->db->commit();
    } catch (\Throwable $e) {
        $this->db->rollBack();
        throw $e;
    }
}

public function findSalaires(?string $date = null): array
{
    $sql = 'SELECT i.date_jour, c.nom AS chauffeur, t.immatriculation,
                   SUM(tr.recette) AS recette_jour,
                   t.versement_minimum,
                   CASE WHEN SUM(tr.recette) >= t.versement_minimum
                        THEN ts.taux_haut ELSE ts.taux_bas END AS taux_applique,
                   ROUND(SUM(tr.recette) *
                         CASE WHEN SUM(tr.recette) >= t.versement_minimum
                              THEN ts.taux_haut ELSE ts.taux_bas END / 100.0, 2) AS salaire
            FROM intervention i
            JOIN chauffeur c ON c.id = i.id_chauffeur
            JOIN tracteur  t ON t.id = i.id_tracteur
            JOIN tournee  tr ON tr.id_intervention = i.id
            JOIN taux_salaire ts
              ON ts.date_effet = (SELECT MAX(date_effet) FROM taux_salaire WHERE date_effet <= i.date_jour)'
         . ($date ? ' WHERE i.date_jour = :d' : '')
         . ' GROUP BY i.id ORDER BY i.date_jour, c.nom';

    $st = $this->db->prepare($sql);
    $st->execute($date ? [':d' => $date] : []);
    return $st->fetchAll();
}

public function findTaux(): array
{
    return $this->db->query('SELECT date_effet, taux_haut, taux_bas FROM taux_salaire ORDER BY date_effet DESC')->fetchAll();
}


public function addTaux(string $date, float $haut, float $bas): void
{
    $dernier = $this->db->query('SELECT MAX(date_effet) FROM taux_salaire')->fetchColumn();
    if ($dernier && $date <= $dernier) {
        throw new \DomainException("La date d'effet doit être postérieure au dernier barème ($dernier).");
    }
    $st = $this->db->prepare('INSERT INTO taux_salaire (date_effet, taux_haut, taux_bas) VALUES (:d, :h, :b)');
    $st->execute([':d' => $date, ':h' => $haut, ':b' => $bas]);
}
}
