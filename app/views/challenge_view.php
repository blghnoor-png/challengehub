<?php
session_start();
require_once "../../config/config.php";
require_once "../models/database.php";
require_once "../models/challenge.php";
require_once "../models/comment.php";
require_once "../models/submission.php";
require_once "../models/vote.php";

$db = Database::getInstance();
$conn = $db->getConnection();

$challengeModel = new Challenge($conn);
$commentModel = new Comment($conn);
$submissionModel = new Submission($conn);
$voteModel = new Vote($conn);

if (!isset($_GET['id'])) {
    header("Location: challenges.php");
    exit();
}

$id = intval($_GET['id']);
$challenge = $challengeModel->getById($id);
if (!$challenge) {
    echo "Défi introuvable.";
    exit();
}

// handle new challenge comment
if (isset($_POST['comment']) && isset($_SESSION['user_id'])) {
    $content = trim($_POST['content']);
    if ($content !== '') {
        $commentModel->addToChallenge($id, $_SESSION['user_id'], $content);
    }
    header("Location: challenge_view.php?id={$id}");
    exit();
}

// handle new submission
if (isset($_POST['submit_participation']) && isset($_SESSION['user_id'])) {
    $desc = trim($_POST['description']);
    $mediaType = null;
    $mediaUrl = null;
    // image upload
    if (isset($_FILES['submission_image']) && $_FILES['submission_image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . "/../../public/uploads/submissions/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $filename = time() . '_' . basename($_FILES['submission_image']['name']);
        $target = $uploadDir . $filename;
        if (move_uploaded_file($_FILES['submission_image']['tmp_name'], $target)) {
            $mediaType = 'image';
            $mediaUrl = "uploads/submissions/" . $filename;
        }
    }
    // external link
    if (!empty($_POST['submission_link'])) {
        $mediaType = 'link';
        $mediaUrl = filter_var($_POST['submission_link'], FILTER_SANITIZE_URL);
    }
    $submissionModel->add($id, $_SESSION['user_id'], $desc, $mediaType, $mediaUrl);
    header("Location: challenge_view.php?id={$id}");
    exit();
}

// handle vote
if (isset($_POST['vote']) && isset($_SESSION['user_id']) && isset($_POST['submission_id'])) {
    $submissionModelId = intval($_POST['submission_id']);
    $voteModel->vote($submissionModelId, $_SESSION['user_id']);
    header("Location: challenge_view.php?id={$id}");
    exit();
}

// handle comment on submission
if (isset($_POST['comment_submission']) && isset($_SESSION['user_id']) && isset($_POST['submission_id'])) {
    $submissionModelId = intval($_POST['submission_id']);
    $text = trim($_POST['comment_text']);
    if ($text !== '') {
        $commentModel->add($submissionModelId, $_SESSION['user_id'], $text);
    }
    header("Location: challenge_view.php?id={$id}");
    exit();
}

$comments = $commentModel->getByChallenge($id);
$submissions = $submissionModel->getByChallenge($id);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <title><?php echo htmlspecialchars($challenge['title']); ?> - ChallengeHub</title>
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>

<div class="navbar">
<div><b>ChallengeHub</b></div>
<div>
    <?php if (isset($_SESSION['user_name'])): ?>
        Bienvenue <?php echo htmlspecialchars($_SESSION['user_name']); ?>
        <a href="../../index.php">Accueil</a>
        <a href="../../logout.php">Logout</a>
    <?php else: ?>
        <a href="log_reg.php">Connexion/Inscription</a>
    <?php endif; ?>
</div>
</div>

<div class="container">
    <h2><?php echo htmlspecialchars($challenge['title']); ?></h2>
    <?php if (!empty($challenge['image'])): ?>
        <img src="../../public/<?php echo htmlspecialchars($challenge['image']); ?>" alt="" style="max-width:100%;border-radius:8px;">
    <?php endif; ?>
    <p><?php echo nl2br(htmlspecialchars($challenge['description'])); ?></p>
    <p><b>Catégorie:</b> <?php echo htmlspecialchars($challenge['category']); ?></p>
    <p><b>Date limite:</b> <?php echo htmlspecialchars($challenge['deadline']); ?></p>

    <hr>
    <h3>Participations</h3>

    <?php if (isset($_SESSION['user_id'])): ?>
        <form method="post" enctype="multipart/form-data" class="form-box">
            <textarea name="description" placeholder="Décrivez votre participation" required></textarea>
            <input type="url" name="submission_link" placeholder="Lien externe (optionnel)">
            <input type="file" name="submission_image" accept="image/*">
            <button type="submit" name="submit_participation">Soumettre</button>
        </form>
    <?php else: ?>
        <p>Connectez-vous pour participer.</p>
    <?php endif; ?>

    <?php if (empty($submissions)): ?>
        <p>Aucune participation pour le moment.</p>
    <?php else: ?>
        <?php foreach ($submissions as $sub): ?>
            <div class="challenge">
                <p><?php echo nl2br(htmlspecialchars($sub['description'])); ?></p>
                <?php if($sub['media_type'] === 'image' && !empty($sub['media_url'])): ?>
                    <img src="../../public/<?php echo htmlspecialchars($sub['media_url']); ?>" style="max-width:100%;margin:0.5rem 0;" />
                <?php elseif($sub['media_type'] === 'link' && !empty($sub['media_url'])): ?>
                    <p><a href="<?php echo htmlspecialchars($sub['media_url']); ?>" target="_blank"><?php echo htmlspecialchars($sub['media_url']); ?></a></p>
                <?php endif; ?>
                <p>Posté par <?php echo htmlspecialchars($sub['user_name']); ?> le <?php echo $sub['created_at']; ?></p>
                <p>Votes: <?php echo $voteModel->count($sub['id'])['total']; ?></p>
                <?php if(isset($_SESSION['user_id']) && $_SESSION['user_id'] != $sub['user_id']): ?>
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="submission_id" value="<?php echo $sub['id']; ?>">
                        <button type="submit" name="vote" class="btn">Voter</button>
                    </form>
                <?php endif; ?>

                <!-- comments on this submission -->
                <?php $subComments = $commentModel->getBySubmission($sub['id']); ?>
                <?php if(!empty($subComments)): ?>
                    <?php foreach($subComments as $sc): ?>
                        <div class="comment">
                            <strong><?php echo htmlspecialchars($sc['user_name']); ?></strong> <em><?php echo $sc['created_at']; ?></em>
                            <p><?php echo nl2br(htmlspecialchars($sc['content'])); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <form method="post">
                        <input type="hidden" name="submission_id" value="<?php echo $sub['id']; ?>">
                        <textarea name="comment_text" rows="2" placeholder="Commentaire" required></textarea>
                        <button type="submit" name="comment_submission">Envoyer</button>
                    </form>
                <?php endif; ?>
                <hr>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <hr>
    <h3>Commentaires</h3>
    <?php if (empty($comments)): ?>
        <p>Aucun commentaire pour l'instant.</p>
    <?php else: ?>
        <?php foreach ($comments as $com): ?>
            <div class="comment">
                <strong><?php echo htmlspecialchars($com['user_name']); ?></strong> <em><?php echo $com['created_at']; ?></em>
                <p><?php echo nl2br(htmlspecialchars($com['content'])); ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['user_id'])): ?>
        <form method="post">
            <textarea name="content" rows="3" placeholder="Votre commentaire" required></textarea>
            <button type="submit" name="comment">Envoyer</button>
        </form>
    <?php else: ?>
        <p>Vous devez être connecté pour commenter.</p>
    <?php endif; ?>
</div>

</body>
</html>