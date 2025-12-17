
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
        <a href="index.php" class="text-white font-medium hover:underline bg-orange-400 px-2 py-1 rounded">Recettes récentes</a>
        <a href="index.php?action=meilleures" class="text-white font-medium hover:underline">Meilleures recettes</a>
        <a href="index.php?action=ajouter" class="text-white font-medium hover:underline">Ajouter recette</a>
        <a href="index.php?action=logout" class="text-white font-medium hover:underline">Déconnexion</a>
      </div>
  </nav>

  <main class="pt-20 container mx-auto px-4">
    <h1 class="text-2xl font-semibold text-gray-800 mb-6">Recettes récentes</h1>

    <?php if (empty($recipes)): ?>
      <div class="bg-white p-6 rounded shadow">Aucune recette pour le moment.</div>
    <?php else: ?>
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php foreach ($recipes as $r): 
            $img = $r['image'] ? 'image.php?id=' . $r['id'] : 'assets/img/default.jpg';
            $name = htmlspecialchars($r['nom_recette']);
        ?>
          <a href="index.php?action=recette&id=<?= $r['id'] ?>" class="block bg-white rounded-lg shadow hover:shadow-lg overflow-hidden transition">
            <div class="w-full h-44 bg-gray-200">
              <img src="<?= $img ?>" alt="<?= $name ?>" class="w-full h-full object-cover">
            </div>
            <div class="p-4">
              <h2 class="text-lg font-medium text-gray-800"><?= $name ?></h2>
              <div class="flex items-center mt-2">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                  <span class="text-yellow-400 text-sm"><?= $i <= $r['moyenne_note'] ? '★' : '☆' ?></span>
                <?php endfor; ?>
                <span class="ml-2 text-sm text-gray-600">(<?= $r['moyenne_note'] ?>/5)</span>
              </div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>

</body>
</html>