<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <title>Créer un Challenge - ChallengeHub</title>
  <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>

<div class="navbar">
<div>
<b>ChallengeHub</b>
</div>
<div>
Bienvenue <?php echo htmlspecialchars($_SESSION['user_name']); ?>
<a href="../../index.php">Accueil</a>
<a href="../../logout.php">Logout</a>
</div>
</div>

<div class="container">
<h2>Créer un Challenge</h2>

<form action="../controllers/ChallengeController.php" method="POST" class="form-box" enctype="multipart/form-data">
<input type="text" name="title" placeholder="Titre" required>
<textarea name="description" placeholder="Description"></textarea>
<input type="text" name="category" placeholder="Catégorie">
<input type="date" name="deadline">
<label for="image">Ajouter une image (optionnel)</label>
<input type="file" name="image" id="image" accept="image/*">
<button name="create">Créer</button>
</form>

<a href="challenges.php" class="btn">Retour aux Challenges</a>
</div>

</body>
</html>