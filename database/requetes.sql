-- Liste par jour : tracteur, chauffeur, hectares, recette, gasoil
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

-- Bénéfice total par tracteur
SELECT t.immatriculation,
       SUM(tr.recette - tr.carburant) AS benefice
FROM tracteur t
LEFT JOIN intervention i ON i.id_tracteur = t.id
LEFT JOIN tournee tr     ON tr.id_intervention = i.id
GROUP BY t.id
ORDER BY benefice DESC;

--Bénéfice total par jour
SELECT i.date_jour,
       SUM(tr.recette - tr.carburant) AS benefice
FROM intervention i
JOIN tournee tr ON tr.id_intervention = i.id
GROUP BY i.date_jour
ORDER BY i.date_jour;

--Tracteurs disponibles à une date donnée (ici le 2026-12-15 ; seul le tracteur 4 est exclu)
SELECT t.id, t.immatriculation
FROM tracteur t
WHERE NOT EXISTS (
  SELECT 1 FROM panne pa
  WHERE pa.id_tracteur = t.id
    AND '2026-12-15' BETWEEN pa.date_debut AND pa.date_fin
);

-- Salaire journalier de chaque chauffeur
SELECT i.date_jour,
       c.nom AS chauffeur,
       t.immatriculation,
       SUM(tr.recette)  AS recette_jour,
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
  ON ts.date_effet = (SELECT MAX(date_effet) FROM taux_salaire
                      WHERE date_effet <= i.date_jour)
GROUP BY i.id
ORDER BY i.date_jour, c.nom;