CREATE TABLE IF NOT EXISTS users (
    id SERIAL PRIMARY KEY,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'MEMBRE',
    date_creation TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actif SMALLINT NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS membres (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    telephone VARCHAR(30) NOT NULL,
    adresse VARCHAR(255) NULL,
    date_adhesion DATE NOT NULL,
    user_id INT NOT NULL REFERENCES users(id),
    actif SMALLINT NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS cycles (
    id SERIAL PRIMARY KEY,
    numero INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    montant_cible NUMERIC(10,2) NOT NULL,
    beneficiaire_id INT NULL REFERENCES membres(id),
    statut VARCHAR(20) NOT NULL DEFAULT 'EN_COURS'
);

CREATE TABLE IF NOT EXISTS cotisations (
    id SERIAL PRIMARY KEY,
    montant NUMERIC(10,2) NOT NULL,
    date_paiement DATE NOT NULL,
    membre_id INT NOT NULL REFERENCES membres(id),
    cycle_id INT NOT NULL REFERENCES cycles(id),
    statut VARCHAR(20) NOT NULL DEFAULT 'RECUE'
);

INSERT INTO users (email, mot_de_passe, role, actif) VALUES
('admin@nattbi.sn', 'password123', 'ADMIN', 1)
ON CONFLICT (email) DO NOTHING;

INSERT INTO users (email, mot_de_passe, role, actif) VALUES
('membre1@nattbi.sn', 'password123', 'MEMBRE', 1)
ON CONFLICT (email) DO NOTHING;

INSERT INTO membres (nom, prenom, telephone, adresse, date_adhesion, user_id, actif)
SELECT 'Test', 'Membre', '700000000', NULL, CURRENT_DATE, u.id, 1
FROM users u
WHERE u.email = 'membre1@nattbi.sn'
  AND NOT EXISTS (
      SELECT 1
      FROM membres m
      WHERE m.user_id = u.id
  );
