-- Base de données ComptaLite
CREATE DATABASE IF NOT EXISTS comptalite;
USE comptalite;

-- Table utilisateurs (propriétaire/employé)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table articles
CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    prix DECIMAL(10,2) NOT NULL,
    quantity INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table ventes
CREATE TABLE ventes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    quantity INT NOT NULL,
    prix_total DECIMAL(10,2) NOT NULL,
    date_vente TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (article_id) REFERENCES articles(id)
);

-- Table achats
CREATE TABLE achats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    quantity INT NOT NULL,
    prix_total DECIMAL(10,2) NOT NULL,
    date_achat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (article_id) REFERENCES articles(id)
);

-- Table stock (historique des mouvements)
CREATE TABLE stock (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    type ENUM('vente', 'achat') NOT NULL,
    quantity INT NOT NULL,
    date_mouvement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (article_id) REFERENCES articles(id)
);

-- Table dépenses (factures, salaires, autres)
CREATE TABLE depenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type ENUM('facture', 'autre') NOT NULL,
    montant DECIMAL(10,2) NOT NULL,
    description TEXT,
    date_depense TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-- Table personnel (employés)
CREATE TABLE personnel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    poste VARCHAR(100),
    salaire DECIMAL(10,2),
    date_embauche DATE,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
CREATE TABLE employes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    role ENUM('Admin','Vente','Stock') NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);



