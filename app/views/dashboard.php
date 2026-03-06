<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Dashboard - ChallengeHub</title>
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>

<div class="navbar">
<div>
<b>ChallengeHub</b>
</div>
<div>
Bienvenue <?php echo htmlspecialchars($_SESSION['user_name']); ?> 👋
<a href="../index.php">Accueil</a>
<a href="../logout.php">Déconnexion</a>
</div>
</div>

<div class="container">
<h2>Tableau de Bord</h2>
<p>Bienvenue sur votre tableau de bord ! Ici, vous pouvez gérer vos challenges et soumissions.</p>
<a href="create_challenge.php" class="btn">Créer un nouveau challenge</a>
<a href="challenges.php" class="btn">Voir tous les challenges</a>
</div>

</body>
</html>