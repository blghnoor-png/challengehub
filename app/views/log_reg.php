<?php
session_start();
ob_start(); // prevent accidental output before redirects

require_once '../../config/config.php';

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur connexion DB");
}

$message = "";


if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($name) && !empty($email) && !empty($password)) {

      
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {
            $message = "Email déjà utilisé.";
        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $hashedPassword]);

            // Auto-login after registration
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['user_name'] = $name;

            // after creating account also redirect
            $base = dirname(dirname(dirname($_SERVER['PHP_SELF'])));
            header("Location: {$base}/index.php");
            exit();
        }
    } else {
        $message = "Tous les champs sont obligatoires.";
    }
}


if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

            // set session data
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            // redirect to root index using absolute path (adjust if your project is in a subfolder)
            $base = dirname(dirname(dirname($_SERVER['PHP_SELF'])));
            header("Location: {$base}/index.php");
            exit();

        } else {
            $message = "Email ou mot de passe incorrect.";
        }
}


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Login & Inscription - ChallengeHub</title>
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>

<div class="form-container">
    <div class="container">
        <?php if ($message): ?>
            <div class="message <?php echo strpos($message, 'succès') !== false ? 'success' : 'error'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <div id="loginForm" class="form-box">
            <h2>Connexion</h2>
            <form method="post">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Mot de passe" required>
                <button type="submit" name="login">Se connecter</button>
            </form>
            <div class="switch" onclick="showRegister()">Pas de compte ? S'inscrire</div>
        </div>

        <div id="registerForm" class="form-box hidden">
            <h2>Inscription</h2>
            <form method="post">
                <input type="text" name="name" placeholder="Nom" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Mot de passe" required>
                <button type="submit" name="register">Créer un compte</button>
            </form>
            <div class="switch" onclick="showLogin()">Déjà un compte ? Connexion</div>
        </div>
    </div>
</div>

<script src="../../public/js/control.js"></script>
</body>
</html>
