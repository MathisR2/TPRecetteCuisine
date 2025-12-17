<?php
// CONTRÔLEUR - Logique métier des recettes
require_once __DIR__ . '/../models/RecetteModel.php';
require_once __DIR__ . '/../models/CommentaireModel.php';
require_once __DIR__ . '/../models/NotationModel.php';

class RecetteController {
    private $model; // Modèle des recettes
    private $commentaireModel; // Modèle des commentaires
    private $notationModel; // Modèle des notes
    
    public function __construct() {
        $this->model = new RecetteModel();
        $this->commentaireModel = new CommentaireModel();
        $this->notationModel = new NotationModel();
    }
    
    // Affiche la page d'accueil avec toutes les recettes
    public function accueil() {
        $recipes = $this->model->getAllRecettes();
        // Ajouter les moyennes de notes
        foreach ($recipes as $key => $recipe) {
            $recipes[$key]['moyenne_note'] = $this->notationModel->getMoyenneNote($recipe['id']);
        }
        require __DIR__ . '/../views/accueil.php';
    }
    
    // Affiche le détail d'une recette
    public function afficherRecette() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            header('Location: index.php');
            exit;
        }
        
        $message = "";
        
        // Traitement ajout commentaire
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['commentaire'])) {
            session_start();
            $auteur = $_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom'];
            $commentaire = trim($_POST['commentaire']);
            
            if (!empty($commentaire)) {
                try {
                    $this->commentaireModel->addCommentaire($id, $auteur, $commentaire);
                    $message = '<div class="mb-4 text-sm text-green-700 bg-green-100 p-3 rounded">Commentaire ajouté !</div>';
                } catch (Exception $e) {
                    $message = '<div class="mb-4 text-sm text-red-700 bg-red-100 p-3 rounded">Erreur lors de l\'ajout</div>';
                }
            }
        }
        
        // Traitement ajout note
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['note'])) {
            session_start();
            $note = (int)$_POST['note'];
            $userId = $_SESSION['user']['id'];
            
            if ($note >= 1 && $note <= 5) {
                try {
                    $this->notationModel->addNote($id, $userId, $note);
                    $message = '<div class="mb-4 text-sm text-green-700 bg-green-100 p-3 rounded">Note ajoutée !</div>';
                } catch (Exception $e) {
                    $message = '<div class="mb-4 text-sm text-red-700 bg-red-100 p-3 rounded">Erreur lors de l\'ajout de la note</div>';
                }
            }
        }
        
        $recette = $this->model->getRecetteById($id);
        $commentaires = $this->commentaireModel->getCommentairesByRecette($id);
        $moyenneNote = $this->notationModel->getMoyenneNote($id);
        $userNote = isset($_SESSION['user']) ? $this->notationModel->getUserNote($id, $_SESSION['user']['id']) : 0;
        require __DIR__ . '/../views/recette.php';
    }
    
    // Ajoute une nouvelle recette
    public function ajouterRecette() {
        $message = "";
        
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $nom_recette = trim($_POST['nom_recette']);
            $ingredient = trim($_POST['ingredient']);
            $etapes = trim($_POST['etapes']);
            
            $imageData = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $imageData = file_get_contents($_FILES['image']['tmp_name']);
            }
            
            try {
                session_start();
                $userId = isset($_SESSION['user']['id']) ? $_SESSION['user']['id'] : null;
                $this->model->addRecette($nom_recette, $ingredient, $etapes, $userId, $imageData);
                $message = '<div class="mb-4 text-sm text-green-700 bg-green-100 p-3 rounded text-center">✅ Recette ajoutée avec succès !</div>';
            } catch (PDOException $e) {
                $message = '<div class="mb-4 text-sm text-red-700 bg-red-100 p-3 rounded text-center">❌ Erreur : ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
        }
        
        require __DIR__ . '/../views/ajouter_recette.php';
    }
    
    // Supprime une recette
    public function supprimerRecette() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            header('Location: index.php');
            exit;
        }
        
        session_start();
        $userId = isset($_SESSION['user']['id']) ? $_SESSION['user']['id'] : null;
        
        try {
            $this->model->deleteRecette($id, $userId);
            header('Location: index.php?message=supprime');
        } catch (Exception $e) {
            header('Location: index.php?message=erreur');
        }
        exit;
    }
    
    // Affiche les meilleures recettes
    public function meilleures() {
        $recipes = $this->model->getMeilleuresRecettes();
        require __DIR__ . '/../views/meilleures.php';
    }
}