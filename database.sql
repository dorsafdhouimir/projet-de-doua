-- ============================================
-- Forma Desk - Script de creation de la base
-- Base : gestion_formations
-- ============================================

CREATE DATABASE IF NOT EXISTS gestion_formations
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE gestion_formations;

CREATE TABLE IF NOT EXISTS formations (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    titre         VARCHAR(180) NOT NULL,
    description   TEXT NULL,
    categorie     VARCHAR(100) NULL,
    niveau        ENUM('Debutant','Intermediaire','Avance') NOT NULL DEFAULT 'Debutant',
    duree_heures  INT NOT NULL DEFAULT 1,
    prix          DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    date_debut    DATE NULL,
    date_fin      DATE NULL,
    places        INT NOT NULL DEFAULT 1,
    statut        ENUM('Planifiee','En cours','Terminee','Annulee') NOT NULL DEFAULT 'Planifiee',
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS participants (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(100) NOT NULL,
    prenom      VARCHAR(100) NOT NULL,
    email       VARCHAR(180) NOT NULL UNIQUE,
    telephone   VARCHAR(40) NULL,
    profession  VARCHAR(120) NULL,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS inscriptions (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    formation_id      INT NOT NULL,
    participant_id    INT NOT NULL,
    date_inscription  DATE NOT NULL,
    statut            ENUM('En attente','Confirmee','Annulee') NOT NULL DEFAULT 'En attente',
    paiement          ENUM('Non paye','Partiel','Paye') NOT NULL DEFAULT 'Non paye',
    notes             TEXT NULL,
    created_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_inscription_formation (formation_id),
    INDEX idx_inscription_participant (participant_id),
    CONSTRAINT fk_inscriptions_formation
        FOREIGN KEY (formation_id) REFERENCES formations(id) ON DELETE CASCADE,
    CONSTRAINT fk_inscriptions_participant
        FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS payments (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    reference       VARCHAR(40) NOT NULL UNIQUE,
    formation_id    INT NOT NULL,
    participant_id  INT NOT NULL,
    inscription_id  INT NOT NULL,
    amount          DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    method          ENUM('Carte bancaire','Virement','Espèces') NOT NULL DEFAULT 'Carte bancaire',
    status          ENUM('Paye','En attente','Echoue','Rembourse') NOT NULL DEFAULT 'Paye',
    card_last4      VARCHAR(4) NULL,
    payer_name      VARCHAR(160) NOT NULL,
    payer_email     VARCHAR(180) NOT NULL,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_payment_formation (formation_id),
    INDEX idx_payment_participant (participant_id),
    INDEX idx_payment_inscription (inscription_id),
    CONSTRAINT fk_payments_formation
        FOREIGN KEY (formation_id) REFERENCES formations(id) ON DELETE CASCADE,
    CONSTRAINT fk_payments_participant
        FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE CASCADE,
    CONSTRAINT fk_payments_inscription
        FOREIGN KEY (inscription_id) REFERENCES inscriptions(id) ON DELETE CASCADE
);

INSERT INTO formations
    (titre, description, categorie, niveau, duree_heures, prix, places, statut)
VALUES
    (
        'Developpement Web HTML CSS JS',
        'Bases solides pour creer des interfaces web modernes.',
        'Web',
        'Debutant',
        40,
        250.00,
        20,
        'Planifiee'
    ),
    (
        'PHP et MySQL',
        'Creation d applications dynamiques avec une connexion securisee.',
        'Backend',
        'Intermediaire',
        36,
        300.00,
        16,
        'Planifiee'
    ),
    (
        'Data science',
        'Organisation, planification et suivi des projets numeriques.',
        'Management',
        'Debutant',
        24,
        180.00,
        25,
        'Planifiee'
    );
