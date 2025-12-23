<?php
class Model {
    private $pdo;

    public function __construct() {
        
        try {
            $this->pdo = new PDO("mysql:host=localhost;dbname=uballers;charset=utf8", "root", "");
        } catch(Exception $e) { die("Erreur BDD : " . $e->getMessage()); }
    }

    public function saveUser($prenom, $nom, $email, $mdp, $sexe, $date) {
        $sql = "INSERT INTO users (firstname, lastname, email, password, gender, birthdate) VALUES (?,?,?,?,?,?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$prenom, $nom, $email, password_hash($mdp, PASSWORD_DEFAULT), $sexe, $date]);
    }

    public function checkUser($email, $mdp) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($mdp, $user['password'])) return true;
        return false;
    }
}
?>