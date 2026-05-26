<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET");

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "gestion_taches";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Connexion échouée"]);
    exit;
}

// Récupération des données brutes reçues en JSON (via Fetch/Axios/jQuery)
$input = json_decode(file_get_contents("php://input"), true);
$action = $_GET['action'] ?? $input['action'] ?? '';

switch ($action) {

    // ==========================================
    //            CRUD FILIÈRES
    // ==========================================
    case 'read_filieres':
        $stmt = $pdo->query("SELECT * FROM filieres ORDER BY id DESC");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        break;

    case 'create_filiere':
        if (!empty($input['code']) && !empty($input['nom'])) {
            $stmt = $pdo->prepare("INSERT INTO filieres (code, nom) VALUES (?, ?)");
            $stmt->execute([$input['code'], $input['nom']]);
            echo json_encode(["status" => "success", "message" => "Filière créée"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Champs manquants"]);
        }
        break;

    case 'update_filiere':
        if (!empty($input['id']) && !empty($input['code']) && !empty($input['nom'])) {
            $stmt = $pdo->prepare("UPDATE filieres SET code = ?, nom = ? WHERE id = ?");
            $stmt->execute([$input['code'], $input['nom'], $input['id']]);
            echo json_encode(["status" => "success", "message" => "Filière modifiée"]);
        }
        break;

    case 'delete_filiere':
        if (!empty($input['id'])) {
            $stmt = $pdo->prepare("DELETE FROM filieres WHERE id = ?");
            $stmt->execute([$input['id']]);
            echo json_encode(["status" => "success", "message" => "Filière supprimée"]);
        }
        break;

    // ==========================================
    //            CRUD SPÉCIALITÉS
    // ==========================================
    case 'read_specialites':
        // Jointure pour récupérer le code de la filière parente
        $stmt = $pdo->query("SELECT s.*, f.code AS filiere_code FROM specialites s 
                             JOIN filieres f ON s.filiere_id = f.id ORDER BY s.id DESC");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        break;

    case 'create_specialite':
        if (!empty($input['code']) && !empty($input['nom']) && !empty($input['filiere_id'])) {
            $stmt = $pdo->prepare("INSERT INTO specialites (code, nom, filiere_id) VALUES (?, ?, ?)");
            $stmt->execute([$input['code'], $input['nom'], $input['filiere_id']]);
            echo json_encode(["status" => "success", "message" => "Spécialité créée"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Champs manquants"]);
        }
        break;

    case 'update_specialite':
        if (!empty($input['id']) && !empty($input['code']) && !empty($input['nom']) && !empty($input['filiere_id'])) {
            $stmt = $pdo->prepare("UPDATE specialites SET code = ?, nom = ?, filiere_id = ? WHERE id = ?");
            $stmt->execute([$input['code'], $input['nom'], $input['filiere_id'], $input['id']]);
            echo json_encode(["status" => "success", "message" => "Spécialité modifiée"]);
        }
        break;

    case 'delete_specialite':
        if (!empty($input['id'])) {
            $stmt = $pdo->prepare("DELETE FROM specialites WHERE id = ?");
            $stmt->execute([$input['id']]);
            echo json_encode(["status" => "success", "message" => "Spécialité supprimée"]);
        }
        break;

    default:
        echo json_encode(["status" => "error", "message" => "Action non reconnue"]);
        break;
}
?>