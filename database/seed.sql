-- Ordre important : les tables référencées d'abord
INSERT INTO client (id, nom) VALUES
  (1, 'Ferme Rakoto'),
  (2, 'GAEC Rabe'),
  (3, 'Coopérative Rasoa');

INSERT INTO parcelle (id, client_id, nom, surface_ha) VALUES
  (1, 1, 'Les Grands Champs', 12.5),
  (2, 1, 'La Colline',         8.0),
  (3, 2, 'Rizière Nord',      15.0),
  (4, 2, 'Plateau',            6.5),
  (5, 3, 'Bas-fond',          10.0),
  (6, 3, 'Verger',             4.0);

INSERT INTO tracteur (id, immatriculation, versement_minimum) VALUES
  (1, 'TR-001-AA', 300),
  (2, 'TR-002-BB', 250),
  (3, 'TR-003-CC', 350),
  (4, 'TR-004-DD', 200);

INSERT INTO chauffeur (id, nom) VALUES
  (1, 'Andry'),
  (2, 'Hery'),
  (3, 'Miora'),
  (4, 'Tiana');

-- Pannes
INSERT INTO panne (id_tracteur, date_debut, date_fin) VALUES
  (2, '2026-12-10', '2026-12-12'),
  (4, '2026-12-15', '2026-12-16');

-- Barèmes : on AJOUTE une ligne, on ne modifie jamais l'ancienne
INSERT INTO taux_salaire (date_effet, taux_haut, taux_bas) VALUES
  ('2026-01-01', 20, 6),
  ('2026-12-16', 25, 8);

-- 10 interventions sur 3 jours
INSERT INTO intervention (id, date_jour, id_tracteur, id_chauffeur) VALUES
  (1,  '2026-12-14', 1, 1),
  (2,  '2026-12-14', 2, 2),
  (3,  '2026-12-14', 3, 3),
  (4,  '2026-12-14', 4, 4),
  (5,  '2026-12-15', 1, 2),
  (6,  '2026-12-15', 2, 3),
  (7,  '2026-12-15', 3, 1),
  (8,  '2026-12-16', 1, 3),
  (9,  '2026-12-16', 2, 1),
  (10, '2026-12-16', 3, 4);

-- Tournées (début, fin, recette, gasoil)
INSERT INTO tournee (id_intervention, id_parcelle, debut, fin, recette, carburant) VALUES
  (1,  1, '2026-12-14 08:00', '2026-12-14 12:00', 250, 40),
  (1,  2, '2026-12-14 13:00', '2026-12-14 16:00', 160, 28),
  (2,  3, '2026-12-14 07:30', '2026-12-14 12:30', 300, 50),
  (3,  5, '2026-12-14 08:00', '2026-12-14 11:30', 180, 30),
  (3,  6, '2026-12-14 13:00', '2026-12-14 15:00',  80, 12),
  (4,  4, '2026-12-14 08:00', '2026-12-14 14:00', 130, 35),
  (5,  3, '2026-12-15 08:00', '2026-12-15 13:00', 320, 52),
  (6,  1, '2026-12-15 08:00', '2026-12-15 16:00', 240, 60),
  (7,  5, '2026-12-15 08:00', '2026-12-15 12:00', 200, 33),
  (7,  4, '2026-12-15 13:00', '2026-12-15 16:30', 170, 30),
  (8,  2, '2026-12-16 08:00', '2026-12-16 12:00', 150, 27),
  (8,  6, '2026-12-16 13:00', '2026-12-16 15:30',  90, 15),
  (9,  1, '2026-12-16 07:00', '2026-12-16 13:00', 280, 48),
  (10, 3, '2026-12-16 08:00', '2026-12-16 15:00', 400, 62);