<?php
require_once '../config/Database.php';
require_once '../models/UserModel.php';

header('Content-Type: application/json');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["message" => "Unauthorized. Please login again."]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["message" => "Method not allowed."]);
    exit;
}

$current_password = trim($_POST['current_password'] ?? '');
$new_password     = trim($_POST['new_password'] ?? '');
$confirm_password = trim($_POST['confirm_password'] ?? '');

if ($current_password === '' || $new_password === '' || $confirm_password === '') {
    http_response_code(422);
    echo json_encode(["message" => "All password fields are required."]);
    exit;
}

if (strlen($new_password) < 6) {
    http_response_code(422);
    echo json_encode(["message" => "New password must be at least 6 characters."]);
    exit;
}

if ($new_password !== $confirm_password) {
    http_response_code(422);
    echo json_encode(["message" => "New password and confirm password do not match."]);
    exit;
}

try {
    $db = (new Database())->connect();
    $userModel = new UserModel($db);

    // Uses your secure model method (verifies current password)
    $result = $userModel->changePassword($_SESSION['user_id'], $current_password, $new_password);

    if (!empty($result['success'])) {
        http_response_code(200);
        echo json_encode(["message" => $result['message'] ?? "Password updated successfully."]);
        exit;
    }

    // Incorrect current password or update failed
    http_response_code(400);
    echo json_encode(["message" => $result['message'] ?? "Failed to update password."]);
    exit;

} catch (Exception $e) {
    // Optional server-side logging
    file_put_contents(
        'logs/db_errors.log',
        date('Y-m-d H:i:s') . " - Update Password Controller Error: " . $e->getMessage() . "\n",
        FILE_APPEND
    );

    http_response_code(500);
    echo json_encode(["message" => "Server error. Please try again later."]);
    exit;
}
