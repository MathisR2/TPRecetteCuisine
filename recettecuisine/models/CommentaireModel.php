<?php
/**
 * MODÈLE COMMENTAIRE
 * 
 * Gère toutes les opérations liées aux commentaires des recettes :
 * - Récupération des commentaires par recette
 * - Ajout de nouveaux commentaires
 * - Gestion des dates de création
 * 
 * @author Votre nom
 * @version 1.0
 */
require_once __DIR__ . '/../config/database.php';

class CommentaireModel {
    /** @var PDO Connexion à la base de données */
    private $pdo;
    
    /**
     * Constructeur - Initialise la connexion à la base de données
     */
    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }
    
    /**
     * Récupère tous les commentaires d'une recette spécifique
     * 
     * @param int $recetteId ID de la recette
     * @return array Liste des commentaires triés par date (plus récent en premier)
     */
    public function getCommentairesByRecette($recetteId) {
        $stmt = $this->pdo->prepare("SELECT * FROM commentaires WHERE recette_id = ? ORDER BY date_creation DESC");
        $stmt->execute([$recetteId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Ajoute un nouveau commentaire à une recette
     * 
     * @param int $recetteId ID de la recette
     * @param string $auteur Nom de l'auteur du commentaire
     * @param string $commentaire Contenu du commentaire
     * @return bool True si ajout réussi, false sinon
     */
    public function addCommentaire($recetteId, $auteur, $commentaire) {
        $stmt = $this->pdo->prepare("INSERT INTO commentaires (recette_id, auteur, commentaire, date_creation) VALUES (?, ?, ?, NOW())");
        return $stmt->execute([$recetteId, $auteur, $commentaire]);
    }
}