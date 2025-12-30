CREATE TABLE IF NOT EXISTS t_classeurs (
    code_classeur INTEGER PRIMARY KEY AUTO_INCREMENT,
    libelle_classeur TEXT,
    note_classeur TEXT,
    couleur_classeur TEXT,
    id_projet INTEGER,
    date_insertion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS t_feuille_ligne_type (
   code_feuille_ligne_type INTEGER PRIMARY KEY AUTOINCREMENT,
   valeur_feuille_ligne_type VARCHAR(255),
   structure_feuille_ligne_type VARCHAR(255),
);
CREATE TABLE IF NOT EXISTS t_feuille (
    code_feuille BIGINT PRIMARY KEY AUTOINCREMENT,
    code_classeur INTEGER,
    nom_feuille TEXT,
    libelle_feuille TEXT,
    nb_ligne_impr INTEGER,
    icone TEXT,
    note TEXT,
    table_feuille TEXT,
    structure_table INTEGER,
    structure_view TEXT,
    source_donnees enum ('Oui', 'Non') DEFAULT 'Non',
    statut INT,
    date_insertion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS t_feuille_ligne (
    code_feuille_ligne BIGINT PRIMARY KEY AUTOINCREMENT,
    code_feuille BIGINT,
    nom_ligne TEXT,
    libelle_ligne TEXT,
    type_ligne VARCHAR(255),
    requis enum('Oui', 'Non') DEFAULT 'Non',
    afficher enum('Oui', 'Non') DEFAULT 'Oui',
    nom_colonne TEXT,
    rang INTEGER,
    mobile enum('Oui', 'Non') DEFAULT 'Non',
    formulaire INTEGER,
    date_insertion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS t_feuille_etrangere (
    nom_table VARCHAR(255),
    nom_colonne VARCHAR(255),
    valeur VARCHAR(255) NOT NULL,
    date_insertion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (nom_table, nom_colonne)
);

CREATE TABLE IF NOT EXISTS t_feuille_partenaire (
    code_feuille BIGINT,
    code_partenaire INTEGER,
    date_insertion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (code_feuille, code_partenaire)
);