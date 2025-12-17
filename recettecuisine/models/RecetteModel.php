<?php
/**
 * MODÈLE RECETTE
 * 
 * Gère toutes les opérations liées aux recettes en base de données :
 * - Récupération des recettes
 * - Ajout de nouvelles recettes
 * - Suppression de recettes
 * - Gestion des images
 * 
 * @author Votre nom
 * @version 1.0
 */
require_once __DIR__ . '/../config/database.php';

class RecetteModel {
    /** @var PDO Connexion à la base de données */
    private $pdo;
    
    /**
     * Constructeur - Initialise la connexion à la base de données
     */
    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }
    
    /**
     * Récupère toutes les recettes de la base de données
     * 
     * @return array Liste de toutes les recettes avec leurs détails
     */
    public function getAllRecettes() {
        try {
            // Requête pour récupérer toutes les recettes triées par nom
            $stmt = $this->pdo->query("SELECT *, nom_recette as nom, id_recette as id FROM recette ORDER BY nom_recette DESC");
            $recipes = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Normalisation des données (ajout user_id si manquant)
            foreach ($recipes as $key => $recipe) {
                if (!isset($recipe['user_id'])) {
                    $recipes[$key]['user_id'] = null;
                }
            }
            return $recipes;
        } catch (PDOException $e) {
            // Retour d'un tableau vide en cas d'erreur
            return [];
        }
    }
    
    /**
     * Récupère une recette spécifique par son ID
     * 
     * @param int $id ID de la recette à récupérer
     * @return array|false Données de la recette ou false si non trouvée
     */
    public function getRecetteById($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT *, id_recette as id FROM recette WHERE id_recette = ?");
            $stmt->execute([$id]);
            $recette = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Normalisation des données (ajout user_id si manquant)
            if ($recette && !isset($recette['user_id'])) {
                $recette['user_id'] = null;
            }
            return $recette;
        } catch (PDOException $e) {
            return false;
        }
    }
    
    /**
     * Ajoute une nouvelle recette en base de données
     * 
     * @param string $nom Nom de la recette
     * @param string $ingredient Liste des ingrédients
     * @param string $etapes Étapes de préparation
     * @param int|null $userId ID de l'utilisateur créateur
     * @param string|null $imageData Données binaires de l'image (optionnel)
     * @return bool True si ajout réussi, false sinon
     */
    public function addRecette($nom, $ingredient, $etapes, $userId, $imageData = null) {
        // Insertion avec image si fournie
        if ($imageData !== null) {
            $stmt = $this->pdo->prepare("INSERT INTO recette (nom_recette, ingredient, image, etapes, user_id) VALUES (?, ?, ?, ?, ?)");
            $stmt->bindParam(1, $nom);
            $stmt->bindParam(2, $ingredient);
            $stmt->bindParam(3, $imageData, PDO::PARAM_LOB); // Stockage binaire de l'image
            $stmt->bindParam(4, $etapes);
            $stmt->bindParam(5, $userId);
        } else {
            // Insertion sans image
            $stmt = $this->pdo->prepare("INSERT INTO recette (nom_recette, ingredient, etapes, user_id) VALUES (?, ?, ?, ?)");
            $stmt->bindParam(1, $nom);
            $stmt->bindParam(2, $ingredient);
            $stmt->bindParam(3, $etapes);
            $stmt->bindParam(4, $userId);
        }
        
        return $stmt->execute();
    }
    
    /**
     * Supprime une recette de la base de données
     * 
     * @param int $id ID de la recette à supprimer
     * @param int|null $userId ID de l'utilisateur (pour vérifications futures)
     * @return bool True si suppression réussie, false sinon
     */
    public function deleteRecette($id, $userId) {
        $stmt = $this->pdo->prepare("DELETE FROM recette WHERE id_recette = ?");
        return $stmt->execute([$id]);
    }
    
    /**
     * Récupère les meilleures recettes triées par note moyenne
     * 
     * @return array Liste des recettes avec leurs moyennes de notes
     */
    public function getMeilleuresRecettes() {
        try {
            // Requête complexe avec jointure pour calculer les moyennes
            $stmt = $this->pdo->query("
                SELECT r.*, r.nom_recette as nom, r.id_recette as id, AVG(n.note) as moyenne_note
                FROM recette r 
                LEFT JOIN notes n ON r.id_recette = n.recette_id 
                GROUP BY r.id_recette 
                HAVING moyenne_note IS NOT NULL
                ORDER BY moyenne_note DESC, r.nom_recette ASC
            ");
            $recipes = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Normalisation et formatage des données
            foreach ($recipes as $key => $recipe) {
                if (!isset($recipe['user_id'])) {
                    $recipes[$key]['user_id'] = null;
                }
                // Arrondi de la moyenne à 1 décimale
                $recipes[$key]['moyenne_note'] = round($recipe['moyenne_note'], 1);
            }
            return $recipes;
        } catch (PDOException $e) {
            return [];
        }
    }
}