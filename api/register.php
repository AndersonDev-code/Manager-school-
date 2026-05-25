<?php
// api/register.php
session_start();
header('Content-Type: application/json');

ini_set('display_errors', 0); // Empêche les messages d'erreur de corrompre le JSON

require_once '../Backend/config/db.php'; 
require_once '../Models/Personne.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    $roleInput = $_POST['accountType'] ?? 'etudiant'; // récupère le choix du formulaire
    
    // Données spécifiques facultatives selon le rôle
    $matricule = $_POST['matricule'] ?? uniqid('MAT-');
    $specialite_id = !empty($_POST['speciality']) ? (int)$_POST['speciality'] : null;
    $niveau = $_POST['niveau'] ?? 'Niveau 1';

    if (empty($username) || !$email || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Données de formulaire invalides.']);
        exit;
    }

    try {
        // Vérification de doublon d'email en BDD
        $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Cette adresse e-mail est déjà enregistrée.']);
            exit;
        }

        // Instanciation de la bonne classe selon le rôle demandé
        if ($roleInput === 'administrateur') {
            $nouvelUsager = new Administrateur($username, $password, $username, $username, $email);
        } elseif ($roleInput === 'enseignant') {
            $nouvelUsager = new Enseignant($username, $password, $username, $username, $email, $matricule, $specialite_id);
        } else {
            $nouvelUsager = new Etudiant($username, $password, $username, $username, $email, $matricule, $niveau, null);
        }

        // Exécution de l'écriture en BDD (les requêtes préparées de tes classes)
        if ($nouvelUsager->inscrire($pdo)) {
            echo json_encode(['success' => true, 'message' => 'Compte créé avec succès en base de données !']);
        } else {
            echo json_encode(['success' => false, 'message' => "Échec de l'écriture en base de données."]);
        }

    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
}