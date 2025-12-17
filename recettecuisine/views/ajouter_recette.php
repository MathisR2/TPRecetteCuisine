
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajouter une recette</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

  <!-- NAVBAR -->
  <nav class="w-full bg-orange-300 text-white flex justify-between items-center px-8 py-3 fixed top-0 left-0 z-50 shadow">
      <div class="font-bold text-xl tracking-wide">Recette cuisine</div>
      <div class="flex gap-4">
        <a href="index.php" class="text-white font-medium hover:underline">Recettes récentes</a>
        <a href="index.php?action=meilleures" class="text-white font-medium hover:underline">Meilleures recettes</a>
        <a href="index.php?action=ajouter" class="text-white font-medium hover:underline bg-orange-400 px-2 py-1 rounded">Ajouter recette</a>
        <a href="index.php?action=logout" class="text-white font-medium hover:underline">Déconnexion</a>
      </div>
  </nav>

  <!-- Conteneur pour centrer le formulaire -->
  <div class="flex justify-center items-center min-h-screen pt-20">

    <form action="" method="post" enctype="multipart/form-data" 
          class="bg-white p-8 rounded-lg shadow-md w-full max-w-lg">

      <h2 class="text-2xl font-bold mb-6 text-center text-orange-400">Ajouter une recette</h2>

      <!-- Message succès / erreur -->
      <?= $message ?>

      <div class="mb-4">
        <label class="block text-gray-700 mb-2">Nom de la recette</label>
        <input type="text" name="nom_recette" required 
               class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-orange-300">
      </div>

      <div class="mb-4">
        <label class="block text-gray-700 mb-2">Ingrédients</label>
        <textarea name="ingredient" required rows="4"
                  class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-orange-300"></textarea>
      </div>

      <div class="mb-4">
        <label class="block text-gray-700 mb-2">Étapes</label>
        <textarea name="etapes" required rows="6"
                  class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-orange-300"></textarea>
      </div>

      <div class="mb-4">
        <label class="block text-gray-700 mb-2">Image (optionnelle)</label>
        <input type="file" name="image" accept="image/*"
               class="w-full px-3 py-2 border border-gray-300 rounded">
      </div>

      <button type="submit" 
              class="w-full bg-orange-300 text-white font-semibold py-2 rounded hover:bg-orange-400 transition">
        Ajouter la recette
      </button>

    </form>

  </div>

</body>
</html>
