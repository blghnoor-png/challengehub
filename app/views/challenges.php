<?php

require_once "../../config/config.php";
require_once "../models/database.php";
require_once "../models/challenge.php";

$db = Database::getInstance();
$conn = $db->getConnection();

$challenge = new Challenge($conn);

$data = $challenge->getAll();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <title>Challenges - ChallengeHub</title>
  <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>

<div class="navbar">
<div>
<b>ChallengeHub</b>
</div>
<div>
Bienvenue <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Utilisateur'); ?>
<a href="../../index.php">Accueil</a>
<a href="create_challenge.php">Créer Challenge</a>
<a href="../../logout.php">Logout</a>
</div>
</div>

<div class="container">
<h2>Challenges</h2>

<?php if(empty($data)){ ?>
<p>Aucun challenge disponible.</p>
<?php } else { ?>
<?php foreach($data as $c){ ?>
<div class="challenge">
<h3><?php echo htmlspecialchars($c['title']); ?></h3>
<p><?php echo htmlspecialchars($c['description']); ?></p>
<p>Catégorie: <?php echo htmlspecialchars($c['category']); ?></p>
<?php if(!empty($c['image'])): ?>
    <img src="../../public/<?php echo htmlspecialchars($c['image']); ?>" alt="" style="max-width:100%;border-radius:8px;margin:0.5rem 0;">
<?php endif; ?>
<p>Deadline: <?php echo htmlspecialchars($c['deadline']); ?></p>
<a href="challenge_view.php?id=<?php echo $c['id']; ?>" class="btn">Voir le défi</a>
</div>
<?php } ?>
<?php } ?>

</div>

</body>
</html>