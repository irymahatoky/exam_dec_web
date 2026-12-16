-- 1. Liste par jour : tracteur, chauffeur, hectare, recette, carburant
SELECT a.date_jour, m.immatriculation, l.nom AS livreur,
       COALESCE(2*SUM(tr.distance_km),0) AS km,
       COALESCE(SUM(t.recette),0)   AS recette,
       COALESCE(SUM(t.carburant),0) AS carburant
FROM intervention i
JOIN tracteur t ON t.id=i.id_tracteur JOIN chauffeur c ON c.id=i.id_chauffeur
LEFT JOIN tournee t ON t.id_affectation=a.id
LEFT JOIN trajet tr ON tr.id=t.id_trajet
GROUP BY a.id ORDER BY a.date_jour, m.immatriculation;