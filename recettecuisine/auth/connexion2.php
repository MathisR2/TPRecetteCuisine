<?php
/**
 * FORMULAIRE DE CONNEXION
 * 
 * Ce fichier gère l'authentification des utilisateurs.
 * Note: Cette version est obsolète, utilisez plutôt AuthController
 * pour une meilleure sécurité et organisation du code.
 * 
 * @author Votre nom
 * @version 1.0 (Legacy)
 */

// Démarrage de la session pour l'authentification
session_start();
require_once 'connexion.php';

// Initialisation du message d'erreur
$error = '';

// Traitement du formulaire de connexion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et nettoyage des données
    $login = isset($_POST['login']) ? trim($_POST['login']) : '';
    $mdp = isset($_POST['mdp']) ? $_POST['mdp'] : '';

    // Validation des champs obligatoires
    if ($login === '' || $mdp === '') {
        $error = 'Veuillez remplir tous les champs.';
    } else {
        try {
            // Recherche de l'utilisateur par son login
            $stmt = $pdo->prepare('SELECT * FROM user WHERE login = ? LIMIT 1');
            $stmt->execute([$login]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Vérification du mot de passe hashé
            if ($user && password_verify($mdp, $user['mdp'])) {
                // Connexion réussie : création de la session
                $_SESSION['user_id'] = $user['id'] ?? null;
                $_SESSION['login'] = $user['login'];
                header('Location: accueil.php');
                exit;
            } else {
                // Échec de l'authentification
                $error = 'Login ou mot de passe incorrect.';
            }

        } catch (PDOException $e) {
            // Gestion des erreurs de base de données
            $error = 'Erreur serveur, réessayez plus tard.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

  <!-- NAVBAR -->
  <nav class="w-full bg-orange-300 text-white flex justify-between items-center px-8 py-3 fixed top-0 left-0 z-50 shadow">
      <div class="font-bold text-xl tracking-wide">Recette cuisine</div>
      <div class="flex gap-4">
        <a href="connexion2.php" class="text-white font-medium hover:underline">Connexion</a>
        <a href="ajouter_user.php" class="text-white font-medium hover:underline">Ajouter user</a>
                <a href="acceuil.php" class="text-white font-medium hover:underline">Ajouter user</a>

      </div>
  </nav>

  <!-- Conteneur pour centrer le formulaire -->
  <div class="flex justify-center items-center min-h-screen pt-20">

      <form action="connexion2.php" method="post" class="bg-white p-8 rounded-lg shadow-md w-full max-w-sm">

        <h2 class="text-2xl font-bold mb-6 text-center text-orange-400">Connexion</h2>

        <?php if (!empty($error)): ?>
          <div class="mb-4 text-sm text-red-700 bg-red-100 p-3 rounded">
            <?= htmlspecialchars($error) ?>
          </div>
        <?php endif; ?>

        <div class="mb-4">
          <label for="login" class="block text-gray-700 mb-2">Login</label>
          <input type="text" id="login" name="login" value="<?= isset($login) ? htmlspecialchars($login) : '' ?>" required class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-orange-300">
        </div>

        <div class="mb-6">
          <label for="mdp" class="block text-gray-700 mb-2">Mot de passe</label>
          <input type="password" id="mdp" name="mdp" required class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-orange-300">
        </div>

        <button type="submit" class="w-full bg-orange-300 text-white font-semibold py-2 rounded hover:bg-orange-400 transition">
          Se connecter
        </button>

      </form>

  </div>

</body>
</html>
