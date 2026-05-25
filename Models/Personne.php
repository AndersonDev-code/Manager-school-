<?php
abstract class Personne {
    protected $id;
    protected $username;
    protected $password; // Stocké en clair dans l'objet pour la session/manipulation
    protected $nom;
    protected $prenom;
    protected $email;    // AJOUT : Propriété manquante
    protected $role;

    public function __construct($username, $password, $nom, $prenom, $email, $role) {
        $this->username = $username;
        $this->password = $password; // On ne hache pas immédiatement ici
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->role = $role;
    }

    // Méthode de connexion commune
    public static function connecter($pdo, $email, $password, $attenduRole) {
     // 1. On cherche l'utilisateur par son email
      $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
      $stmt->execute([$email]);
      $user = $stmt->fetch(PDO::FETCH_ASSOC);

      // 2. On vérifie le mot de passe ET si le rôle correspond au type de compte choisi
        if ($user && password_verify($password, $user['password'])) {
           if ($user['role'] === $attenduRole) {
             return $user; // Authentification réussie
           }
        }
        return false; // Échec
    }
}

class Administrateur extends Personne {
    public function __construct($username, $password, $nom, $prenom, $email) {
        parent::__construct($username, $password, $nom, $prenom, $email, 'admin');
    }

    public function inscrire($pdo) {
        // Hachage uniquement au moment de l'écriture en base de données
        $hash = password_hash($this->password, PASSWORD_DEFAULT);

        // Correction : Ajout de l'email dans la requête
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (username, password, nom, prenom, email, role) VALUES (?, ?, ?, ?, ?, 'admin')");
        $stmt->execute([$this->username, $hash, $this->nom, $this->prenom, $this->email]);
        $id = $pdo->lastInsertId();
        
        $stmtAdmin = $pdo->prepare("INSERT INTO administrateurs (id) VALUES (?)");
        return $stmtAdmin->execute([$id]);
    }
    
    // Fonctions CRUD de l'admin
    public static function creerFiliere($pdo, $nom) {
        $stmt = $pdo->prepare("INSERT INTO filieres (nom) VALUES (?)");
        return $stmt->execute([$nom]);
    }

    public static function creerPlanning($pdo, $cours_id, $date, $debut, $fin, $salle) {
        $stmt = $pdo->prepare("INSERT INTO plannings (cours_id, date_cours, heure_debut, heure_fin, salle) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$cours_id, $date, $debut, $fin, $salle]);
    }
}

class Enseignant extends Personne {
    private $matricule;
    private $specialite_id;

    public function __construct($username, $password, $nom, $prenom, $email, $matricule, $specialite_id) {
        parent::__construct($username, $password, $nom, $prenom, $email, 'enseignant');
        $this->matricule = $matricule;
        $this->specialite_id = $specialite_id;
    }

    public function inscrire($pdo) {
        $hash = password_hash($this->password, PASSWORD_DEFAULT);

        // Correction : Ajout de l'email
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (username, password, nom, prenom, email, role) VALUES (?, ?, ?, ?, ?, 'enseignant')");
        $stmt->execute([$this->username, $hash, $this->nom, $this->prenom, $this->email]);
        $id = $pdo->lastInsertId();

        $stmtEns = $pdo->prepare("INSERT INTO enseignants (id, matricule, specialite_id) VALUES (?, ?, ?)");
        return $stmtEns->execute([$id, $this->matricule, $this->specialite_id]);
    }

    public static function creerCours($pdo, $intitule, $enseignant_id) {
        $stmt = $pdo->prepare("INSERT INTO cours (intitule, enseignant_id) VALUES (?, ?)");
        return $stmt->execute([$intitule, $enseignant_id]);
    }
}

class Etudiant extends Personne {
    private $matricule;
    private $niveau;
    private $filiere_id;

    public function __construct($username, $password, $nom, $prenom, $email, $matricule, $niveau, $filiere_id) {
        parent::__construct($username, $password, $nom, $prenom, $email, 'etudiant');
        $this->matricule = $matricule;
        $this->niveau = $niveau;
        $this->filiere_id = $filiere_id;
    }

    public function inscrire($pdo) {
        $hash = password_hash($this->password, PASSWORD_DEFAULT);

        // Correction : Ajout de l'email
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (username, password, nom, prenom, email, role) VALUES (?, ?, ?, ?, ?, 'etudiant')");
        $stmt->execute([$this->username, $hash, $this->nom, $this->prenom, $this->email]);
        $id = $pdo->lastInsertId();

        $stmtEtud = $pdo->prepare("INSERT INTO etudiants (id, matricule, niveau, filiere_id) VALUES (?, ?, ?, ?)");
        return $stmtEtud->execute([$id, $this->matricule, $this->niveau, $this->filiere_id]);
    }
}
?>