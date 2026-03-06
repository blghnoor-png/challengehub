<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: app/views/log_reg.php");
    exit();
}

try {
    $pdo = new PDO("mysql:host=localhost;dbname=challenge_hub", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("SELECT * FROM challenges ORDER BY created_at DESC");
    $challenges = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur DB");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<title>ChallengeHub</title>
<link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<div class="navbar">
<div>
<b>ChallengeHub</b>
</div>
<div>
Bienvenue <?php echo htmlspecialchars($_SESSION['user_name']); ?>
<a href="app/views/create_challenge.php">Créer Challenge</a>
<a href="logout.php">Logout</a>
</div>
</div>

<div class="container">
<h2>Challenges récents</h2>

<?php if(count($challenges) == 0){ ?>
<p>Aucun challenge pour le moment.</p>
<?php } else { ?>
<?php foreach($challenges as $challenge){ ?>
<div class="challenge">
<h3><?php echo htmlspecialchars($challenge['title']); ?></h3>
<p><?php echo htmlspecialchars($challenge['description']); ?></p>
<p>Catégorie: <?php echo htmlspecialchars($challenge['category']); ?></p>
<p>Deadline: <?php echo htmlspecialchars($challenge['deadline']); ?></p>
</div>
<?php } ?>
<?php } ?>

</div>

</body>
</html>