<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Créer un compte - Recette Cuisine</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
  
  <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
    <h2 class="text-2xl font-bold mb-6 text-center text-orange-400">Créer un compte</h2>
    
    <?= $message ?? '' ?>
    
    <form method="post">
      <div class="mb-4">
        <label class="block text-gray-700 mb-2">Login</label>
        <input type="text" name="login" required 
               class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-orange-300">
      </div>
      
      <div class="mb-4">
        <label class="block text-gray-700 mb-2">Mot de passe</label>
        <input type="password" name="password" required 
               class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-orange-300">
      </div>
      
      <div class="mb-4">
        <label class="block text-gray-700 mb-2">Nom</label>
        <input type="text" name="nom" required 
               class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-orange-300">
      </div>
      
      <div class="mb-4">
        <label class="block text-gray-700 mb-2">Prénom</label>
        <input type="text" name="prenom" required 
               class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-orange-300">
      </div>
      
      <div class="mb-6">
        <label class="block text-gray-700 mb-2">Email</label>
        <input type="email" name="mail" required 
               class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-orange-300">
      </div>
      
      <button type="submit" 
              class="w-full bg-orange-300 text-white font-semibold py-2 rounded hover:bg-orange-400 transition mb-4">
        Créer le compte
      </button>
    </form>
    
    <div class="text-center">
      <a href="index.php?action=login" class="text-orange-400 hover:underline">Déjà un compte ? Se connecter</a>
    </div>
  </div>
  
</body>
</html>