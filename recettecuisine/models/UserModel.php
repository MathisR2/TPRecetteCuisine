<?php
/**
 * MODÈLE UTILISATEUR
 * 
 * Gère toutes les opérations liées aux utilisateurs en base de données :
 * - Authentification
 * - Création de comptes
 * - Gestion des mots de passe
 * 
 * @author Votre nom
 * @version 1.0
 */
require_once __DIR__ . '/../config/database.php';

class UserModel {
    /** @var PDO Connexion à la base de données */
    private $pdo;
    
    /**
     * Constructeur - Initialise la connexion à la base de données
     */
    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }
    
    /**
     * Authentifie un utilisateur avec son login et mot de passe
     * 
     * @param string $login Login de l'utilisateur
     * @param string $password Mot de passe en clair
     * @return array|false Données utilisateur si authentification réussie, false sinon
     */
    public function authenticate($login, $password) {
        // Recherche de l'utilisateur par son login
        $stmt = $this->pdo->prepare("SELECT *, id_user as id FROM user WHERE login = ?");
        $stmt->execute([$login]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Vérification du mot de passe hashé
        if ($user && password_verify($password, $user['mdp'])) {
            return $user; // Authentification réussie
        }
        return false; // Échec de l'authentification
    }
    
    /**
     * Crée un nouvel utilisateur en base de données
     * 
     * @param string $login Login unique de l'utilisateur
     * @param string $password Mot de passe en clair (sera hashé)
     * @param string $nom Nom de famille
     * @param string $prenom Prénom
     * @param string $mail Adresse email
     * @return bool True si création réussie, false sinon
     */
    public function createUser($login, $password, $nom, $prenom, $mail) {
        // Hashage sécurisé du mot de passe
        $mdp_hash = password_hash($password, PASSWORD_DEFAULT);
        
        // Insertion du nouvel utilisateur
        $stmt = $this->pdo->prepare("INSERT INTO user (login, mdp, nom, prenom, mail) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$login, $mdp_hash, $nom, $prenom, $mail]);
    }
}