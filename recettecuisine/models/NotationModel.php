<?php
/**
 * MODÈLE NOTATION
 * 
 * Gère toutes les opérations liées aux notes des recettes :
 * - Ajout et mise à jour des notes utilisateur
 * - Calcul des moyennes de notes
 * - Récupération des notes individuelles
 * 
 * @author Votre nom
 * @version 1.0
 */
require_once __DIR__ . '/../config/database.php';

class NotationModel {
    /** @var PDO Connexion à la base de données */
    private $pdo;
    
    /**
     * Constructeur - Initialise la connexion à la base de données
     */
    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }
    
    /**
     * Ajoute ou met à jour la note d'un utilisateur pour une recette
     * 
     * @param int $recetteId ID de la recette
     * @param int $userId ID de l'utilisateur
     * @param int $note Note entre 1 et 5
     * @return bool True si opération réussie, false sinon
     */
    public function addNote($recetteId, $userId, $note) {
        // Utilisation d'ON DUPLICATE KEY UPDATE pour éviter les doublons
        $stmt = $this->pdo->prepare("INSERT INTO notes (recette_id, user_id, note) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE note = ?");
        return $stmt->execute([$recetteId, $userId, $note, $note]);
    }
    
    /**
     * Calcule la moyenne des notes pour une recette
     * 
     * @param int $recetteId ID de la recette
     * @return float Moyenne des notes arrondie à 1 décimale, 0 si aucune note
     */
    public function getMoyenneNote($recetteId) {
        $stmt = $this->pdo->prepare("SELECT AVG(note) as moyenne FROM notes WHERE recette_id = ?");
        $stmt->execute([$recetteId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? round($result['moyenne'], 1) : 0;
    }
    
    /**
     * Récupère la note donnée par un utilisateur spécifique pour une recette
     * 
     * @param int $recetteId ID de la recette
     * @param int $userId ID de l'utilisateur
     * @return int Note de l'utilisateur (1-5) ou 0 si aucune note
     */
    public function getUserNote($recetteId, $userId) {
        $stmt = $this->pdo->prepare("SELECT note FROM notes WHERE recette_id = ? AND user_id = ?");
        $stmt->execute([$recetteId, $userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['note'] : 0;
    }
}