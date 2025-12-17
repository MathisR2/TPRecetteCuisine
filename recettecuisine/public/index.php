<?php
/**
 * ROUTEUR PUBLIC (VERSION SIMPLIFIÉE)
 * 
 * Ce fichier sert de point d'entrée simplifié pour les recettes.
 * Note: Utilisez plutôt le fichier index.php à la racine qui gère
 * également l'authentification et toutes les fonctionnalités.
 * 
 * @author Votre nom
 * @version 1.0
 */
require_once __DIR__ . '/controllers/RecetteController.php';

// Récupération de l'action demandée (par défaut: accueil)
$action = $_GET['action'] ?? 'accueil';

// Instanciation du contrôleur de recettes
$controller = new RecetteController();

// Routage des actions
switch ($action) {
    case 'accueil':
        $controller->accueil();
        break;
        
    case 'recette':
        $controller->afficherRecette();
        break;
        
    case 'ajouter':
        $controller->ajouterRecette();
        break;
        
    // Action par défaut: redirection vers l'accueil
    default:
        $controller->accueil();
        break;
}
?>