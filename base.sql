create database Caisse;
use Caisse;

CREATE TABLE Produits(
    id INT PRIMARY KEY AUTO_INCREMENT,
    Designation VARCHAR(255) NOT NULL,
    Prix DECIMAL(10,2) NOT NULL,
    Quantite INT NOT NULL
);

-- CREATE TABLE Stock(
--     id INT PRIMARY KEY AUTO_INCREMENT,
--     Produit_id INT NOT NULL,
--     Quantite INT NOT NULL,
--     Prix DECIMAL(10,2) NOT NULL,
--     FOREIGN KEY (Produit_id) REFERENCES Produits(id)
-- );

CREATE TABLE Caisse(
    id INT PRIMARY KEY AUTO_INCREMENT,
    Nom VARCHAR(255) NOT NULL
);

CREATE TABLE Achat(
    id INT PRIMARY KEY AUTO_INCREMENT,
    Produit_id INT NOT NULL,
    Caisse_id INT NOT NULL,
    Quantite INT NOT NULL,
    Montant DECIMAL(10,2) NOT NULL,
    DateAchat DATETIME NOT NULL,
    FOREIGN KEY (Produit_id) REFERENCES Produits(id),
    FOREIGN KEY (Caisse_id) REFERENCES Caisse(id)
);

CREATE TABLE Historique_achat(
    id INT PRIMARY KEY AUTO_INCREMENT,
    Achat_id INT NOT NULL,
    Produit_id INT NOT NULL,
    Caisse_id INT NOT NULL,
    Quantite INT NOT NULL,
    Montant DECIMAL(10,2) NOT NULL,
    DateAchat DATETIME NOT NULL,
    FOREIGN KEY (Achat_id) REFERENCES Achat(id),
    FOREIGN KEY (Produit_id) REFERENCES Produits(id),
    FOREIGN KEY (Caisse_id) REFERENCES Caisse(id)
);

