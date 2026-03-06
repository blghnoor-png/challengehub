<?php

require_once '../models/User.php';

class AuthController {

    private $userModel;

    public function __construct() {
        session_start();
        $this->userModel = new User();
    }

    public function register($name, $email, $password) {

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            die("Email invalide");
        }

        if (strlen($password) < 6) {
            die("Mot de passe trop court");
        }

        if ($this->userModel->findByEmail($email)) {
            die("Email déjà utilisé");
        }

        $this->userModel->create($name, $email, $password);

        header("Location: log_reg.php");
        exit();
    }

    public function login($email, $password) {

        $user = $this->userModel->findByEmail($email);

        if (!$user) {
            die("Utilisateur introuvable");
        }

        if (!password_verify($password, $user['password'])) {
            die("Mot de passe incorrect");
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        session_regenerate_id(true);

        header("Location: index.php");
        exit();
    }

    public function logout() {
        session_unset();
        session_destroy();
        header("Location: logreg.php");
        exit();
    }
}