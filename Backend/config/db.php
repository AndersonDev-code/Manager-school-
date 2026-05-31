<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "gestion_taches";

try {
    // Connexion initiale sans base de données
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Création de la BD
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    // Connexion à la BD créée
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Création des 8 Tables
    $sql = "
    CREATE TABLE IF NOT EXISTS filieres (
        id INT AUTO_INCREMENT PRIMARY KEY,
        code VARCHAR(30) NOT NULL UNIQUE,
        nom VARCHAR(100) NOT NULL
    ) ENGINE=InnoDB;

    CREATE TABLE IF NOT EXISTS specialites (
        id INT AUTO_INCREMENT PRIMARY KEY,
        code varchar(30) NOT NULL UNIQUE,
        nom VARCHAR(100) NOT NULL,
        filiere_id INT,
        FOREIGN KEY (filiere_id) REFERENCES filieres(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;

    CREATE TABLE IF NOT EXISTS utilisateurs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        password VARCHAR(255) NOT NULL,
        nom VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE, -- Ajout de UNIQUE pour éviter les doublons
        prenom VARCHAR(100) NOT NULL,
        role ENUM('admin', 'enseignant', 'etudiant') NOT NULL
    ) ENGINE=InnoDB;

    CREATE TABLE IF NOT EXISTS administrateurs (
        id INT PRIMARY KEY,
        FOREIGN KEY (id) REFERENCES utilisateurs(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;

    CREATE TABLE IF NOT EXISTS etudiants (
    id            INT PRIMARY KEY,
    matricule     VARCHAR(50) NOT NULL UNIQUE,
    niveau        VARCHAR(20) NOT NULL,
    sexe          CHAR(10) NOT NULL DEFAULT 'Masculin',
    filiere_id    INT,
    specialite_id INT,
    FOREIGN KEY (id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (filiere_id)    REFERENCES filieres(id)    ON DELETE SET NULL,
    FOREIGN KEY (specialite_id) REFERENCES specialites(id) ON DELETE SET NULL
    ) ENGINE=InnoDB;

    CREATE TABLE IF NOT EXISTS etudiants (
        id INT PRIMARY KEY,
        matricule VARCHAR(50) NOT NULL UNIQUE,
        niveau VARCHAR(20) NOT NULL,
        filiere_id INT,
        FOREIGN KEY (id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
        FOREIGN KEY (filiere_id) REFERENCES filieres(id) ON DELETE SET NULL
    ) ENGINE=InnoDB;

    CREATE TABLE IF NOT EXISTS cours (
        id INT AUTO_INCREMENT PRIMARY KEY,
        code VARCHAR(30) NOT NULL UNIQUE,
        intitule VARCHAR(150) NOT NULL,
        enseignant_id INT,
        FOREIGN KEY (enseignant_id) REFERENCES enseignants(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;

    CREATE TABLE IF NOT EXISTS plannings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        cours_id INT,
        date_cours DATE NOT NULL,
        heure_debut TIME NOT NULL,
        heure_fin TIME NOT NULL,
        salle VARCHAR(50) NOT NULL,
        FOREIGN KEY (cours_id) REFERENCES cours(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;


    CREATE TABLE IF NOT EXISTS emplois (
        id INT AUTO_INCREMENT PRIMARY KEY,
        matiere VARCHAR(255) NOT NULL,
        enseignant VARCHAR(255) NOT NULL,
        filiere VARCHAR(255) NOT NULL,
        niveau VARCHAR(50) NOT NULL,
        jour VARCHAR(50) NOT NULL,
        type_seance VARCHAR(50) NOT NULL,
        date_cours DATE NOT NULL,
        heure_debut TIME NOT NULL,
        heure_fin TIME NOT NULL,
        semestre VARCHAR(50) NOT NULL,
        salle VARCHAR(100) NOT NULL
    ) ENGINE=InnoDB;
    ";

    $pdo->exec($sql);
    
    // Insertion sécurisée d'un admin par défaut si la table est vide
    $stmt = $pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE role = 'admin'");
    if ($stmt->fetchColumn() == 0) {
        $hash = password_hash("admin123", PASSWORD_DEFAULT);
        
        // 1. Préparation de l'insertion dans utilisateurs (avec le champ email corrigé)
        $stmtUser = $pdo->prepare("INSERT INTO utilisateurs ( password, nom, prenom, email, role) VALUES (:password, :nom, :prenom, :email, :role)");
        $stmtUser->execute([
            ':password' => $hash,
            ':nom'      => 'Admin',
            ':prenom'   => 'Principal',
            ':email'    => 'admin@filiere.com', 
            ':role'     => 'admin'
        ]);
        
        $last_id = $pdo->lastInsertId();
        
        // 2. Préparation de l'insertion dans administrateurs
        $stmtAdmin = $pdo->prepare("INSERT INTO administrateurs (id) VALUES (:id)");
        $stmtAdmin->execute([':id' => $last_id]);
    }

} catch (PDOException $e) {
    die("Erreur de connexion/création : " . $e->getMessage());
}

?>