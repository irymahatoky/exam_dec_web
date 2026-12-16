PRAGMA foreign_keys = ON;

CREATE TABLE tracteur (
  id                INTEGER PRIMARY KEY AUTOINCREMENT,
  immatriculation   TEXT NOT NULL UNIQUE,
  versement_minimum REAL NOT NULL CHECK (versement_minimum >= 0)
);

CREATE TABLE chauffeur (
  id  INTEGER PRIMARY KEY AUTOINCREMENT,
  nom TEXT NOT NULL
);

CREATE TABLE intervention (
  id         INTEGER PRIMARY KEY AUTOINCREMENT,
  date_jour  DATE    NOT NULL,
  id_tracteur    INTEGER NOT NULL REFERENCES tracteur(id),
  id_chauffeur INTEGER NOT NULL REFERENCES chauffeur(id),
  UNIQUE (date_jour, id_tracteur),     -- un tracteur n'a qu'un chauffeur par jour
  UNIQUE (date_jour, id_chauffeur)   -- un chauffeur n'a qu'un tracteur par jour
);

CREATE TABLE tournee (
  id             INTEGER PRIMARY KEY AUTOINCREMENT,
  id_intervention INTEGER  NOT NULL REFERENCES intervention(id),
  id_parcelle      INTEGER  NOT NULL REFERENCES parcelle(id),
  debut          DATETIME NOT NULL,
  fin            DATETIME NOT NULL,
  recette        REAL     NOT NULL CHECK (recette >= 0),
  carburant      REAL     NOT NULL CHECK (carburant >= 0),
  CHECK (fin > debut)
);

CREATE TABLE panne (
  id         INTEGER PRIMARY KEY AUTOINCREMENT,
  id_tracteur    INTEGER NOT NULL REFERENCES tracteur(id),
  date_debut DATE NOT NULL,
  date_fin   DATE NOT NULL,
  CHECK (date_fin >= date_debut)
);

CREATE TABLE taux_salaire (
  id         INTEGER PRIMARY KEY AUTOINCREMENT,
  date_effet DATE NOT NULL UNIQUE,
  taux_haut  REAL NOT NULL,  -- % si versement >= minimum (25)
  taux_bas   REAL NOT NULL   -- % si versement <  minimum (8)
);

CREATE TABLE parcelle(
    id INTEGER PRIMARY KEY, 
    client_id INTEGER NOT NULL REFERENCES client(id),
    nom TEXT NOT NULL, 
    surface_ha REAL NOT NULL CHECK(surface_ha>0)
);

CREATE TABLE client(
  id INTEGER PRIMARY KEY, 
  nom TEXT NOT NULL
);
