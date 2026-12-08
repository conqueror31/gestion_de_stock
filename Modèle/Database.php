<?php
class Database {
    // Paramètres de connexion
    private $host = "db";
    private $db_name = "gestion_de_stock";
    private $username = "root"; // Par défaut sur XAMPP/WAMP
    private $password = "labpassword";     // Par défaut vide sur XAMPP/WAMP
    public $conn;

    /**
     * Établit et retourne la connexion PDO
     */
    public function getConnection() {
        $this->conn = null;

        try {
            // Création de l'instance PDO
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password
            );

            // Configuration des options PDO pour la sécurité et le débogage
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        } catch(PDOException $exception) {
            // En cas d'erreur (ex: serveur éteint, mauvais mot de passe)
            echo "Erreur de connexion : " . $exception->getMessage();
        }

        return $this->conn;
    }
}
?>
