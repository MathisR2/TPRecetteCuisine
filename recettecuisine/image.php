<?php
/**
 * GESTIONNAIRE D'IMAGES DES RECETTES
 * 
 * Ce fichier sert à afficher les images des recettes stockées en base de données.
 * Il récupère l'image binaire et l'affiche avec le bon type MIME.
 * En cas d'erreur ou d'absence d'image, il génère une image SVG par défaut.
 * 
 * @author Votre nom
 * @version 1.0
 */

require_once __DIR__ . '/config/database.php';

// Récupération et validation de l'ID de la recette
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Vérification que l'ID est valide
if ($id > 0) {
    try {
        // Connexion à la base de données
        $pdo = Database::getInstance()->getConnection();
        
        // Requête pour récupérer l'image de la recette
        $stmt = $pdo->prepare("SELECT image FROM recette WHERE id_recette = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Vérification si une image existe
        if ($result && $result['image']) {
            // Affichage de l'image avec le bon type MIME
            header('Content-Type: image/jpeg');
            echo $result['image'];
        } else {
            // Génération d'une image SVG par défaut si pas d'image
            header('Content-Type: image/svg+xml');
            echo '<svg width="200" height="150" xmlns="http://www.w3.org/2000/svg"><rect width="200" height="150" fill="#f0f0f0"/><text x="100" y="75" text-anchor="middle" fill="#999">Pas d\'image</text></svg>';
        }
    } catch (Exception $e) {
        // Gestion des erreurs avec image SVG d'erreur
        header('Content-Type: image/svg+xml');
        echo '<svg width="200" height="150" xmlns="http://www.w3.org/2000/svg"><rect width="200" height="150" fill="#f0f0f0"/><text x="100" y="75" text-anchor="middle" fill="#999">Erreur</text></svg>';
    }
} else {
    // Cas où l'ID est manquant ou invalide
    header('Content-Type: image/svg+xml');
    echo '<svg width="200" height="150" xmlns="http://www.w3.org/2000/svg"><rect width="200" height="150" fill="#f0f0f0"/><text x="100" y="75" text-anchor="middle" fill="#999">ID manquant</text></svg>';
}
?>