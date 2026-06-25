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

        echo json_encode(["status" => "error", "message" => "Action non reconnue"]);
        break;



    // ==========================================
    //         AJOUT : CRUD EMPLOIS DU TEMPS
    // ==========================================
    case 'read_emplois':
        $stmt = $pdo->query("SELECT * FROM emplois ORDER BY id DESC");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        break;

    case 'create_emploi':
        if (
            !empty($input['matiere']) && !empty($input['enseignant']) && !empty($input['filiere']) &&
            !empty($input['niveau']) && !empty($input['jour']) && !empty($input['type_seance']) &&
            !empty($input['date_cours']) && !empty($input['heure_debut']) && !empty($input['heure_fin']) &&
            !empty($input['semestre']) && !empty($input['salle'])
        ) {
            $stmt = $pdo->prepare("INSERT INTO emplois (matiere, enseignant, filiere, niveau, jour, type_seance, date_cours, heure_debut, heure_fin, semestre, salle) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $input['matiere'], $input['enseignant'], $input['filiere'],
                $input['niveau'], $input['jour'], $input['type_seance'],
                $input['date_cours'], $input['heure_debut'], $input['heure_fin'],
                $input['semestre'], $input['salle']
            ]);
            echo json_encode(["status" => "success", "message" => "Emploi du temps créé"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Champs manquants"]);
        }
        break;

    case 'update_emploi':
        if (
            !empty($input['id']) && !empty($input['matiere']) && !empty($input['enseignant']) && 
            !empty($input['filiere']) && !empty($input['niveau']) && !empty($input['jour']) && 
            !empty($input['type_seance']) && !empty($input['date_cours']) && !empty($input['heure_debut']) && 
            !empty($input['heure_fin']) && !empty($input['semestre']) && !empty($input['salle'])
        ) {
            $stmt = $pdo->prepare("UPDATE emplois SET matiere = ?, enseignant = ?, filiere = ?, niveau = ?, jour = ?, type_seance = ?, date_cours = ?, heure_debut = ?, heure_fin = ?, semestre = ?, salle = ? WHERE id = ?");
            $stmt->execute([
                $input['matiere'], $input['enseignant'], $input['filiere'],
                $input['niveau'], $input['jour'], $input['type_seance'],
                $input['date_cours'], $input['heure_debut'], $input['heure_fin'],
                $input['semestre'], $input['salle'], $input['id']
            ]);
            echo json_encode(["status" => "success", "message" => "Emploi du temps modifié"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Champs manquants pour la modification"]);
        }
        break;

    case 'delete_emploi':
        if (!empty($input['id'])) {
            $stmt = $pdo->prepare("DELETE FROM emplois WHERE id = ?");
            $stmt->execute([$input['id']]);
            echo json_encode(["status" => "success", "message" => "Élément supprimé"]);
        }
        break;

        case 'get_enseignant_list':
            $stmt = $pdo->query("SELECT e.id, u.nom, u.prenom FROM enseignants e JOIN utilisateurs u ON e.id = u.id ORDER BY u.nom ASC");
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            break;
    default:
        echo json_encode(["status" => "error", "message" => "Action non reconnue"]);
        break;


        // ==========================================
//            CRUD ÉTUDIANTS
// ==========================================
case 'read_etudiants':
    $stmt = $pdo->query("
        SELECT 
            e.id, e.matricule, e.niveau, e.sexe,
            e.filiere_id, e.specialite_id,
            u.nom, u.prenom, u.email,
            f.nom  AS filiere_nom,
            s.nom  AS specialite_nom
        FROM etudiants e
        JOIN utilisateurs  u ON e.id             = u.id
        LEFT JOIN filieres   f ON e.filiere_id    = f.id
        LEFT JOIN specialites s ON e.specialite_id = s.id
        ORDER BY e.id DESC
    ");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    break;

case 'create_etudiant':
    if (
        !empty($input['nom'])    && !empty($input['prenom']) &&
        !empty($input['email'])  && !empty($input['filiere_id']) &&
        !empty($input['niveau']) && !empty($input['sexe'])
    ) {
        // Transaction : on insère dans les 2 tables
        $pdo->beginTransaction();
        try {
            $hash = password_hash($input['password'], PASSWORD_DEFAULT); // MDP par défaut

            // 1. Insérer dans utilisateurs
            $stmt = $pdo->prepare("
                INSERT INTO utilisateurs (nom, prenom, email, password, role)
                VALUES (?, ?, ?, ?, 'etudiant')
            ");
            $stmt->execute([
                $input['nom'], $input['prenom'], $input['email'], $hash
            ]);
            $newId = $pdo->lastInsertId();

            // 2. Générer le matricule
            $matricule = date('y') . str_pad($newId, 4, '0', STR_PAD_LEFT);

            // 3. Insérer dans etudiants
            $stmt = $pdo->prepare("
                INSERT INTO etudiants (id, matricule, niveau, sexe, filiere_id, specialite_id)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $newId, $matricule,
                $input['niveau'], $input['sexe'],
                $input['filiere_id'],
                $input['specialite_id'] ?? null
            ]);

            $pdo->commit();
            echo json_encode(["status" => "success", "message" => "Étudiant enregistré (matricule : $matricule)"]);
        } catch (Exception $ex) {
            $pdo->rollBack();
            // Email déjà utilisé = erreur de contrainte UNIQUE
            echo json_encode(["status" => "error", "message" => "Erreur : " . $ex->getMessage()]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Tous les champs sont obligatoires"]);
    }
    break;

case 'update_etudiant':
    if (!empty($input['id']) && !empty($input['nom']) && !empty($input['prenom']) && !empty($input['email'])) {
        $pdo->beginTransaction();
        try {
            // Mettre à jour utilisateurs
            $stmt = $pdo->prepare("
                UPDATE utilisateurs SET nom = ?, prenom = ?, email = ? WHERE id = ?
            ");
            $stmt->execute([$input['nom'], $input['prenom'], $input['email'], $input['id']]);

            // Mettre à jour etudiants
            $stmt = $pdo->prepare("
                UPDATE etudiants 
                SET niveau = ?, sexe = ?, filiere_id = ?, specialite_id = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $input['niveau'],
                $input['sexe'],
                $input['filiere_id'],
                $input['specialite_id'] ?? null,
                $input['id']
            ]);

            $pdo->commit();
            echo json_encode(["status" => "success", "message" => "Étudiant modifié avec succès"]);
        } catch (Exception $ex) {
            $pdo->rollBack();
            echo json_encode(["status" => "error", "message" => "Erreur : " . $ex->getMessage()]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Champs manquants"]);
    }
    break;

case 'delete_etudiant':
    if (!empty($input['id'])) {
        // Grâce au CASCADE, supprimer dans utilisateurs suffit
        $stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE id = ?");
        $stmt->execute([$input['id']]);
        echo json_encode(["status" => "success", "message" => "Étudiant supprimé"]);
    } else {
        echo json_encode(["status" => "error", "message" => "ID manquant"]);
    }
    break;


    // ==========================================
    //            CRUD ENSEIGNANTS
    // ==========================================
    case 'read_enseignants':
        try {
            $stmt = $pdo->query("
                SELECT 
                    e.id, e.matricule, e.sexe,
                    u.nom, u.prenom, u.email
                FROM enseignants e
                JOIN utilisateurs u ON e.id = u.id
                ORDER BY e.id DESC
            ");
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        } catch (Exception $ex) {
            echo json_encode(["status" => "error", "message" => "Erreur de lecture : " . $ex->getMessage()]);
        }
        break;

    case 'create_enseignant':
        if (
            !empty($input['nom'])    && !empty($input['prenom']) &&
            !empty($input['email'])  && !empty($input['sexe']) && !empty($input['password'])
        ) {
            $pdo->beginTransaction();
            try {
                $hash = password_hash($input['password'], PASSWORD_DEFAULT); // Mot de passe par défaut

                // 1. Insertion dans la table utilisateurs
                $stmt = $pdo->prepare("
                    INSERT INTO utilisateurs (nom, prenom, email, password, role)
                    VALUES (?, ?, ?, ?, 'enseignant')
                ");
                $stmt->execute([
                    $input['nom'], $input['prenom'], $input['email'], $hash
                ]);
                $newId = $pdo->lastInsertId();

                // 2. Génération automatique du matricule (Ex: ENS260001)
                $matricule = "ENS" . date('y') . str_pad($newId, 4, '0', STR_PAD_LEFT);

                // 3. Insertion dans la table enseignants
                $stmt = $pdo->prepare("
                    INSERT INTO enseignants (id, matricule, sexe)
                    VALUES (?, ?, ?)
                ");
                $stmt->execute([
                    $newId, $matricule, $input['sexe']
                ]);

                $pdo->commit();
                echo json_encode(["status" => "success", "message" => "Enseignant enregistré (Matricule : $matricule)"]);
            } catch (Exception $ex) {
                $pdo->rollBack();
                echo json_encode(["status" => "error", "message" => "Cet email est probablement déjà utilisé ou une erreur est survenue."]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Tous les champs sont obligatoires"]);
        }
        break;

    case 'update_enseignant':
        if (!empty($input['id']) && !empty($input['nom']) && !empty($input['prenom']) && !empty($input['email']) && !empty($input['sexe'])) {
            $pdo->beginTransaction();
            try {
                // 1. Mise à jour de la table commune utilisateurs
                $stmt = $pdo->prepare("
                    UPDATE utilisateurs SET nom = ?, prenom = ?, email = ? WHERE id = ? AND role = 'enseignant'
                ");
                $stmt->execute([$input['nom'], $input['prenom'], $input['email'], $input['id']]);

                // 2. Mise à jour de la table enseignants
                $stmt = $pdo->prepare("
                    UPDATE enseignants SET sexe = ? WHERE id = ?
                ");
                $stmt->execute([$input['sexe'], $input['id']]);

                $pdo->commit();
                echo json_encode(["status" => "success", "message" => "Informations de l'enseignant mises à jour"]);
            } catch (Exception $ex) {
                $pdo->rollBack();
                echo json_encode(["status" => "error", "message" => "Erreur lors de la modification : " . $ex->getMessage()]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Champs requis manquants pour la modification"]);
        }
        break;

    case 'delete_enseignant':
        if (!empty($input['id'])) {
            try {
                // La clé étrangère étant définie sur ON DELETE CASCADE, 
                // la suppression dans 'utilisateurs' va nettoyer automatiquement 'enseignants'.
                $stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE id = ? AND role = 'enseignant'");
                $stmt->execute([$input['id']]);
                echo json_encode(["status" => "success", "message" => "Enseignant supprimé avec succès"]);
            } catch (Exception $ex) {
                echo json_encode(["status" => "error", "message" => "Erreur lors de la suppression : " . $ex->getMessage()]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "ID de l'enseignant manquant"]);
        }
        break;


        // ==========================================
    //          STATISTIQUES DASHBOARD
    // ==========================================
    case 'get_dashboard_stats':
        try {
            // Compter les étudiants
            $totalEtudiants = $pdo->query("SELECT COUNT(*) FROM etudiants")->fetchColumn();

            // Compter les enseignants
            $totalEnseignants = $pdo->query("SELECT COUNT(*) FROM enseignants")->fetchColumn();

            // Compter les cours programmés dans l'emploi du temps
            $totalEmplois = $pdo->query("SELECT COUNT(*) FROM emplois")->fetchColumn();

            // Compter les spécialités
            $totalSpecialites = $pdo->query("SELECT COUNT(*) FROM specialites")->fetchColumn();

            echo json_encode([
                "status" => "success",
                "stats" => [
                    "etudiants" => $totalEtudiants,
                    "enseignants" => $totalEnseignants,
                    "emplois" => $totalEmplois,
                    "specialites" => $totalSpecialites
                ]
            ]);
        } catch (Exception $ex) {
            echo json_encode(["status" => "error", "message" => $ex->getMessage()]);
        }
        break;

}
?>