<?php
// api/login.php
session_start();
header('Content-Type: application/json; charset=UTF-8');
header("Access-Control-Allow-Methods: POST");

require_once '../Backend/config/db.php';

// Récupération des données du formulaire (FormData utilisé dans ton JS)
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';

if (!$email || empty($password)) {
    echo json_encode(["success" => false, "message" => "Veuillez remplir tous les champs correctement."]);
    exit;
}

try {
    // 1. On cherche l'utilisateur par son email peu importe son rôle
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // 2. On vérifie si l'utilisateur existe et si le mot de passe correspond
    if ($user && password_verify($password, $user['password'])) {
        
        // On stocke les informations importantes dans la session PHP
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_nom'] = $user['nom'];

        // 3. Redirection dynamique selon le rôle
        $redirectUrl = "";
        if ($user['role'] === 'admin') {
            $redirectUrl = "dashboard.html"; // Ta page pour l'admin
        } elseif ($user['role'] === 'etudiant') {
            $redirectUrl = "dashboard_etudiant.html"; // Ta page pour l'étudiant
        } elseif ($user['role'] === 'enseignant') {
            $redirectUrl = "page_enseignant.html"; // Ta page pour l'enseignant
        }

        echo json_encode([
            "success" => true,
            "message" => "Connexion réussie ! Bienvenue " . $user['prenom'],
            "redirect" => $redirectUrl,
            "user" => [
                "username" => $user['prenom'] . " " . $user['nom'],
                "role" => $user['role']
            ]
        ]);
    } else {
        echo json_encode(["success" => false, "message" => "Identifiants incorrects."]);
    }

} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Erreur serveur : " . $e->getMessage()]);
}
?>