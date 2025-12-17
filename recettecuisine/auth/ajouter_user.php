<?php
/**
 * FORMULAIRE D'AJOUT D'UTILISATEUR
 * 
 * Ce fichier contient un formulaire pour ajouter des utilisateurs.
 * Note: Cette version est obsolète, utilisez plutôt le système d'inscription
 * via AuthController pour une meilleure sécurité et organisation.
 * 
 * @author Votre nom
 * @version 1.0 (Legacy)
 */
require_once 'connexion.php';

// Initialisation du message de retour
$message = ""; 

// Traitement du formulaire si soumis en POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Récupération et nettoyage des données du formulaire
    $login = trim($_POST['login']);
    $mdp = trim($_POST['mdp']);
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $mail = trim($_POST['mail']);

    // Hashage sécurisé du mot de passe
    $mdp_hash = password_hash($mdp, PASSWORD_DEFAULT);

    try {
        // Insertion du nouvel utilisateur en base
        $stmt = $pdo->prepare("INSERT INTO user (login, mdp, nom, prenom, mail) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$login, $mdp_hash, $nom, $prenom, $mail]);

        // Message de succès
        $message = '<div class="mb-4 text-sm text-green-700 bg-green-100 p-3 rounded text-center">
                        ✅ Utilisateur ajouté avec succès !
                    </div>';

    } catch (PDOException $e) {
        // Gestion des erreurs (login déjà existant, etc.)
        $message = '<div class="mb-4 text-sm text-red-700 bg-red-100 p-3 rounded text-center">
                        ❌ Erreur : ' . htmlspecialchars($e->getMessage()) . '
                    </div>';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajouter user</title>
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

  <!-- 🔥 Conteneur pour centrer le formulaire malgré la navbar -->
  <div class="flex justify-center items-center min-h-screen pt-20">

    <form action="" method="post" class="bg-white p-8 rounded-lg shadow-md w-full max-w-sm">

      <h2 class="text-2xl font-bold mb-6 text-center text-orange-400">Ajouter un utilisateur</h2>

      <!-- Message succès / erreur -->
      <?= $message ?>

      <div class="mb-4">
        <label for="login" class="block text-gray-700 mb-2">Login</label>
        <input type="text" id="login" name="login" required class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-orange-300">
      </div>

      <div class="mb-4">
        <label for="mdp" class="block text-gray-700 mb-2">Mot de passe</label>
        <input type="password" id="mdp" name="mdp" required class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-orange-300">
      </div>

      <div class="mb-4">
        <label for="nom" class="block text-gray-700 mb-2">Nom</label>
        <input type="text" id="nom" name="nom" required class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-orange-300">
      </div>

      <div class="mb-4">
        <label for="prenom" class="block text-gray-700 mb-2">Prénom</label>
        <input type="text" id="prenom" name="prenom" required class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-orange-300">
      </div>

      <div class="mb-4">
        <label for="mail" class="block text-gray-700 mb-2">Mail</label>
        <input type="email" id="mail" name="mail" required class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-orange-300">
      </div>

      <button type="submit" class="w-full bg-orange-300 text-white font-semibold py-2 rounded hover:bg-orange-400 transition">
        Ajouter
      </button>

    </form>

  </div>

</body>
</html>
