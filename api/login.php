<?php

session_start();
header('Content-Type: application/json');

// Remplacer par ton fichier d'initialisation PDO ou tes classes
require_once '../Backend/config/db.php'; 
require_once '../Models/Personne.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et nettoyage des données reçues du formulaire
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    $accountType = $_POST['accountType'] ?? ''; // 'etudiant', 'enseignant', 'administrateur'
    $remember = isset($_POST['remember']);

    // Table de correspondance car ton select HTML utilise 'administrateur' et ta BDD utilise 'admin'
    $roleMap = [
        'etudiant' => 'etudiant',
        'enseignant' => 'enseignant',
        'administrateur' => 'admin'
    ];

    $roleBDD = $roleMap[$accountType] ?? null;

    if (!$email || empty($password) || !$roleBDD) {
        echo json_encode(['success' => false, 'message' => 'Veuillez remplir tous les champs correctement.']);
        exit;
    }

    // Tentative de connexion
    $userData = Personne::connecter($pdo, $email, $password, $roleBDD);

    // ... À l'intérieur du if ($userData) dans api/login.php ...
    if ($userData) {
        // Enregistrement en Session PHP pour sécuriser le traitement backend postérieur
        $_SESSION['user_id'] = $userData['id'];
        $_SESSION['username'] = $userData['username'];
        $_SESSION['role'] = $userData['role'];

        // Correction du chemin : on redirige vers le fichier au même niveau que connexion.html
        $redirection = ($userData['role'] === 'admin') ? 'dashboard.html' : 'acceuil.html';

        echo json_encode([
            'success' => true,
            'message' => 'Connexion réussie ! Redirection...',
            'redirect' => $redirection,
            'user' => [
                'username' => $userData['username'],
                'role' => $userData['role']
            ]
        ]);
        exit;
    } else {
        echo json_encode(['success' => false, 'message' => 'Identifiants invalides ou type de compte incorrect.']);
        exit;
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
}