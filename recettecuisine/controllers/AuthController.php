<?php
/**
 * CONTRÔLEUR D'AUTHENTIFICATION
 * 
 * Gère toutes les opérations liées à l'authentification des utilisateurs :
 * - Connexion (login)
 * - Déconnexion (logout) 
 * - Inscription (register)
 * 
 * @author Votre nom
 * @version 1.0
 */
require_once __DIR__ . '/../models/UserModel.php';

class AuthController {
    /** @var UserModel Modèle pour les opérations utilisateur */
    private $userModel;
    
    /**
     * Constructeur - Initialise le modèle utilisateur
     */
    public function __construct() {
        $this->userModel = new UserModel();
    }
    
    /**
     * Gère la connexion des utilisateurs
     * Traite le formulaire de connexion et authentifie l'utilisateur
     */
    public function login() {
        $message = "";
        
        // Traitement du formulaire de connexion
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            // Récupération et nettoyage des données
            $login = trim($_POST['login']);
            $password = trim($_POST['password']);
            
            // Tentative d'authentification
            $user = $this->userModel->authenticate($login, $password);
            
            if ($user) {
                // Connexion réussie : création de la session
                session_start();
                $_SESSION['user'] = $user;
                header('Location: index.php');
                exit;
            } else {
                // Échec de connexion : message d'erreur
                $message = '<div class="mb-4 text-sm text-red-700 bg-red-100 p-3 rounded text-center">Login ou mot de passe incorrect</div>';
            }
        }
        
        // Affichage du formulaire de connexion
        require __DIR__ . '/../views/login.php';
    }
    
    /**
     * Gère la déconnexion des utilisateurs
     * Détruit la session et redirige vers la page de connexion
     */
    public function logout() {
        session_start();
        session_destroy(); // Destruction de toutes les données de session
        header('Location: index.php?action=login');
        exit;
    }
    
    /**
     * Gère l'inscription de nouveaux utilisateurs
     * Traite le formulaire d'inscription et crée un nouveau compte
     */
    public function register() {
        $message = "";
        
        // Traitement du formulaire d'inscription
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            // Récupération et nettoyage des données du formulaire
            $login = trim($_POST['login']);
            $password = trim($_POST['password']);
            $nom = trim($_POST['nom']);
            $prenom = trim($_POST['prenom']);
            $mail = trim($_POST['mail']);
            
            try {
                // Tentative de création du nouvel utilisateur
                $this->userModel->createUser($login, $password, $nom, $prenom, $mail);
                $message = '<div class="mb-4 text-sm text-green-700 bg-green-100 p-3 rounded text-center">Compte créé avec succès ! Vous pouvez maintenant vous connecter.</div>';
            } catch (PDOException $e) {
                // Gestion des erreurs (login déjà existant, etc.)
                $message = '<div class="mb-4 text-sm text-red-700 bg-red-100 p-3 rounded text-center">Erreur : ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
        }
        
        // Affichage du formulaire d'inscription
        require __DIR__ . '/../views/register.php';
    }
}