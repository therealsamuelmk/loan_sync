<?php
session_start();

header('Content-Type: application/json');

require_once '../config/Database.php';
require_once '../models/UserModel.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["message" => "Unauthorized"]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["message" => "Method not allowed"]);
    exit();
}

$db = (new Database())->connect();
$userModel = new UserModel($db);

$firstName   = trim($_POST['first_name'] ?? '');
$lastName    = trim($_POST['last_name'] ?? '');
$phoneNumber = trim($_POST['phone_number'] ?? '');
$role        = trim($_POST['role'] ?? '');

if (!$firstName || !$lastName || !$phoneNumber || !$role) {
    http_response_code(422);
    echo json_encode(["message" => "All fields are required"]);
    exit();
}

// Default password
$password = '1234';

if ($userModel->createUser($firstName, $lastName, $phoneNumber, $role, $password)) {
    http_response_code(201);
    echo json_encode(["message" => "User created successfully"]);
} else {
    http_response_code(500);
    echo json_encode(["message" => "User not created"]);
}
