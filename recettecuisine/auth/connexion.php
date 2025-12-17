<?php
/**
 * FICHIER DE CONNEXION LEGACY
 * 
 * Ce fichier contient la configuration de connexion à la base de données.
 * Note: Cette version est obsolète, utilisez plutôt la classe Database
 * dans config/database.php pour une meilleure organisation.
 * 
 * @author Votre nom
 * @version 1.0 (Legacy)
 */

// Paramètres de connexion à la base de données
$host = '127.0.0.1';
$dbname = 'recettecuisine';
$username = 'root';
$password = '';

try {
    // Création de la connexion PDO avec encodage UTF-8
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // Configuration pour lever des exceptions en cas d'erreur SQL
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Arrêt de l'application en cas d'échec de connexion
    die("Erreur de connexion : " . $e->getMessage());
}
?>
