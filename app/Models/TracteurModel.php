<?php
namespace App\Models;

use PDO;

class TracteurModel {

public function __construct(private PDO $db) {}

public function findJournalier(): array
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

}
