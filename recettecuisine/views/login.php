<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion - Recette Cuisine</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
  
  <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
    <h2 class="text-2xl font-bold mb-6 text-center text-orange-400">Connexion</h2>
    
    <?= $message ?? '' ?>
    
    <form method="post">
      <div class="mb-4">
        <label class="block text-gray-700 mb-2">Login</label>
        <input type="text" name="login" required 
               class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-orange-300">
      </div>
      
      <div class="mb-6">
        <label class="block text-gray-700 mb-2">Mot de passe</label>
        <input type="password" name="password" required 
               class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-orange-300">
      </div>
      
      <button type="submit" 
              class="w-full bg-orange-300 text-white font-semibold py-2 rounded hover:bg-orange-400 transition mb-4">
        Se connecter
      </button>
    </form>
    
    <div class="text-center">
      <a href="index.php?action=register" class="text-orange-400 hover:underline">Pas de compte ? Créer un compte</a>
    </div>
  </div>
  
</body>
</html>