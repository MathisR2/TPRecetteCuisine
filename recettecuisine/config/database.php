<?php
/**
 * CLASSE DE GESTION DE LA BASE DE DONNÉES
 * 
 * Cette classe implémente le pattern Singleton pour gérer la connexion à la base de données MySQL.
 * Elle assure qu'une seule instance de connexion existe dans toute l'application.
 * 
 * @author Votre nom
 * @version 1.0
 */
class Database {
    /** @var Database|null Instance unique de la classe */
    private static $instance = null;
    
    /** @var PDO Objet de connexion PDO */
    private $pdo;
    
    /**
     * Constructeur privé pour empêcher l'instanciation directe
     * Initialise la connexion à la base de données MySQL
     */
    private function __construct() {
        // Paramètres de connexion à la base de données
        $host = '127.0.0.1';
        $dbname = 'recettecuisine';
        $username = 'root';
        $password = '';
        
        try {
            // Création de la connexion PDO avec encodage UTF-8
            $this->pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
            
            // Configuration pour lever des exceptions en cas d'erreur
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            // Arrêt de l'application en cas d'échec de connexion
            die("Erreur de connexion : " . $e->getMessage());
        }
    }
    
    /**
     * Méthode statique pour obtenir l'instance unique de la classe
     * 
     * @return Database Instance unique de la classe Database
     */
    public static function getInstance() {
        // Création de l'instance si elle n'existe pas encore
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Retourne l'objet de connexion PDO
     * 
     * @return PDO Objet de connexion à la base de données
     */
    public function getConnection() {
        return $this->pdo;
    }
}