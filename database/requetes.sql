-- 1. Liste par jour : tracteur, chauffeur, hectare, recette, carburant
SELECT i.date_jour,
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
ORDER BY i.date_jour, t.immatriculation;