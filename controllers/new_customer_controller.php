<?php
require_once '../config/Database.php';
require_once '../models/CustomerModel.php';

session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["message" => "Unauthorized"]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["message" => "Method not allowed"]);
    exit;
}

$db = (new Database())->connect();
$customerModel = new CustomerModel($db);

// =========================
// VALIDATE FILE UPLOADS
// =========================
$uploadDir = "../uploads/nrc/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

function uploadFile($file, $uploadDir) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $allowed = ['jpg','jpeg','png'];

    if (!in_array(strtolower($ext), $allowed)) {
        return false;
    }

    $fileName = uniqid() . "." . $ext;
    $filePath = $uploadDir . $fileName;

    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        return "uploads/nrc/" . $fileName;
    }

    return false;
}

// Upload NRC images
$nrcFrontPath = uploadFile($_FILES['nrc_front'], $uploadDir);
$nrcBackPath  = uploadFile($_FILES['nrc_back'], $uploadDir);

if (!$nrcFrontPath || !$nrcBackPath) {
    http_response_code(400);
    echo json_encode(["message" => "Invalid NRC image upload"]);
    exit;
}

// =========================
// SAVE CUSTOMER
// =========================
$created = $customerModel->createCustomer(
    $_POST['first_name'],
    $_POST['last_name'],
    $_POST['phone_number'],
    $_POST['nrc_number'],
    $nrcFrontPath,
    $nrcBackPath,
    $_POST['date_of_birth'],
    $_POST['employment_status']
);

if ($created) {
    http_response_code(201);
    echo json_encode(["message" => "Customer added successfully"]);
} else {
    http_response_code(500);
    echo json_encode(["message" => "Failed to add customer"]);
}
