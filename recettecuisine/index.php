<?php
/**
 * POINT D'ENTRÉE PRINCIPAL DE L'APPLICATION
 * 
 * Ce fichier sert de routeur principal pour l'application de recettes de cuisine.
 * Il gère l'authentification et redirige vers les bonnes actions selon les paramètres URL.
 * 
 * @author Votre nom
 * @version 1.0
 */

// Démarrage de la session pour gérer l'authentification
session_start();

// Inclusion des contrôleurs nécessaires
require_once __DIR__ . '/controllers/RecetteController.php';
require_once __DIR__ . '/controllers/AuthController.php';

// Récupération de l'action demandée (par défaut: accueil)
$action = $_GET['action'] ?? 'accueil';

// Vérification de l'authentification pour les actions protégées
// Seules les actions login, logout et register sont accessibles sans connexion
if (!isset($_SESSION['user']) && !in_array($action, ['login', 'logout', 'register'])) {
    header('Location: index.php?action=login');
    exit;
}

// Routage des actions selon le paramètre URL
switch ($action) {
    // Actions d'authentification
    case 'login':
        $authController = new AuthController();
        $authController->login();
        break;
        
    case 'logout':
        $authController = new AuthController();
        $authController->logout();
        break;
        
    case 'register':
        $authController = new AuthController();
        $authController->register();
        break;
        
    // Actions des recettes
    case 'accueil':
        $controller = new RecetteController();
        $controller->accueil();
        break;
        
    case 'recette':
        $controller = new RecetteController();
        $controller->afficherRecette();
        break;
        
    case 'ajouter':
        $controller = new RecetteController();
        $controller->ajouterRecette();
        break;
        
    case 'supprimer':
        $controller = new RecetteController();
        $controller->supprimerRecette();
        break;
        
    case 'meilleures':
        $controller = new RecetteController();
        $controller->meilleures();
        break;
        
    // Action par défaut: redirection vers l'accueil
    default:
        $controller = new RecetteController();
        $controller->accueil();
        break;
}
?>