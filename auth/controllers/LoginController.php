<?php
    require_once '../../models/UserModel.php';
    require_once '../../config/Database.php';
    session_start();
    $db = (new Database())->connect();
    $userModel = new UserModel($db);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $user = $userModel->authenticateUser($username, $password);

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['phone'] = $user['phone'];
            $_SESSION['user_type'] = $user['user_type'];

            header("Location: ../../index.php");
            exit();
        } else {
            $_SESSION['error'] = "Invalid username or password.";
            header("Location: ../index.php?$_SESSION[error]");
            exit();
        }
    } else {
        header("Location: ../index.php");
        exit();
    }