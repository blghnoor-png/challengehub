<?php

session_start();

require_once "../../config/config.php";
require_once "../models/database.php";
require_once "../models/challenge.php";

$db = Database::getInstance();
$conn = $db->getConnection();

$challenge = new Challenge($conn);

if(isset($_POST['create'])){

    $title = $_POST['title'];
    $desc = $_POST['description'];
    $cat = $_POST['category'];
    $deadline = $_POST['deadline'];

    $user = $_SESSION['user_id'];

    // handle image upload
    $imagePath = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . "/../../public/uploads/challenges/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $filename = time() . '_' . basename($_FILES['image']['name']);
        $target = $uploadDir . $filename;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            // store relative path for web access
            $imagePath = "uploads/challenges/" . $filename;
        }
    }

    $challenge->create($user, $title, $desc, $cat, $deadline, $imagePath);

    header("Location: ../views/challenges.php");

}