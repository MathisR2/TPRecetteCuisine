<?php
if (!$recette) {
    $title = "Recette introuvable";
} else {
    $title = htmlspecialchars($recette['nom_recette']);
    $image = $recette['image'] ? 'image.php?id=' . $recette['id'] : 'assets/img/default.jpg';
    $ingredient = $recette['ingredient'] ?? '';
    $etapes = $recette['etapes'] ?? '';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title><?= $title ?> - Recette Cuisine</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
  <nav class="w-full bg-orange-300 text-white flex justify-between items-center px-8 py-3 fixed top-0 left-0 z-50 shadow">
      <div class="font-bold text-xl tracking-wide">Recette cuisine</div>
      <div class="flex gap-4">
        <a href="index.php" class="text-white font-medium hover:underline">Recettes récentes</a>
        <a href="index.php?action=meilleures" class="text-white font-medium hover:underline">Meilleures recettes</a>
        <a href="index.php?action=logout" class="text-white font-medium hover:underline">Déconnexion</a>
      </div>
  </nav>

  <main class="pt-20 container mx-auto px-4">
    <?php if (!$recette): ?>
      <div class="bg-white p-6 rounded shadow">Recette introuvable.</div>
    <?php else: ?>
      <div class="bg-white rounded shadow overflow-hidden">
        <div class="w-full h-64 bg-gray-200">
          <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($recette['nom_recette']) ?>" class="w-full h-full object-cover">
        </div>
        <div class="p-6">
          <h1 class="text-2xl font-semibold mb-4"><?= htmlspecialchars($recette['nom_recette']) ?></h1>
          
          <!-- Notation -->
          <div class="mb-4 p-4 bg-gray-50 rounded">
            <div class="flex items-center mb-3">
              <span class="font-semibold mr-2">Note moyenne :</span>
              <?php for ($i = 1; $i <= 5; $i++): ?>
                <span class="text-yellow-400 text-xl"><?= $i <= $moyenneNote ? '★' : '☆' ?></span>
              <?php endfor; ?>
              <span class="ml-2 text-gray-600">(<?= $moyenneNote ?>/5)</span>
            </div>
            
            <?php if (isset($_SESSION['user'])): ?>
              <form method="post" class="flex items-center">
                <span class="mr-2">Votre note :</span>
                <?php for ($i = 1; $i <= 5; $i++): ?>
                  <button type="submit" name="note" value="<?= $i ?>" class="text-2xl hover:text-yellow-500 <?= $i <= $userNote ? 'text-yellow-400' : 'text-gray-300' ?>">★</button>
                <?php endfor; ?>
              </form>
            <?php endif; ?>
          </div>
          <div class="mb-4">
            <h3 class="font-semibold text-lg mb-2">Ingrédients :</h3>
            <p class="text-gray-700 mb-4"><?= nl2br(htmlspecialchars($ingredient)) ?></p>
          </div>
          <div class="mb-4">
            <h3 class="font-semibold text-lg mb-2">Étapes :</h3>
            <p class="text-gray-700 mb-4"><?= nl2br(htmlspecialchars($etapes)) ?></p>
          </div>
          <div class="mt-4">
            <a href="index.php" class="inline-block bg-orange-300 text-white px-4 py-2 rounded mr-2">Retour</a>
            <?php if (isset($_SESSION['user']) && $recette): ?>
              <a href="index.php?action=supprimer&id=<?= $recette['id'] ?>" 
                 onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette recette ?')" 
                 class="inline-block bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Supprimer</a>
            <?php endif; ?>
          </div>
        </div>
        
        <!-- Section Commentaires -->
        <div class="border-t p-6">
          <h3 class="text-xl font-semibold mb-4">Commentaires</h3>
          
          <!-- Formulaire ajout commentaire -->
          <form method="post" class="mb-6 bg-gray-50 p-4 rounded">
            <?= isset($message) ? $message : '' ?>
            <div class="mb-3 text-sm text-gray-600">
              Commentaire de : <strong><?= htmlspecialchars($_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom']) ?></strong>
            </div>
            <div class="mb-3">
              <textarea name="commentaire" placeholder="Votre commentaire" required rows="3" class="w-full px-3 py-2 border rounded"></textarea>
            </div>
            <button type="submit" class="bg-orange-300 text-white px-4 py-2 rounded hover:bg-orange-400">Ajouter</button>
          </form>
          
          <!-- Liste des commentaires -->
          <?php if (empty($commentaires)): ?>
            <p class="text-gray-500">Aucun commentaire pour le moment.</p>
          <?php else: ?>
            <?php foreach ($commentaires as $c): ?>
              <div class="mb-4 p-4 bg-white border rounded">
                <div class="font-semibold text-orange-600"><?= htmlspecialchars($c['auteur']) ?></div>
                <div class="text-sm text-gray-500 mb-2"><?= $c['date_creation'] ?></div>
                <div class="text-gray-700"><?= nl2br(htmlspecialchars($c['commentaire'])) ?></div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>
  </main>
</body>
</html>