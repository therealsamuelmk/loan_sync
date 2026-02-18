<?php
session_start();

require_once '../config/Database.php';
require_once '../models/LoanModel.php';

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
$loanModel = new LoanModel($db);

$agent_id = $_SESSION['user_id'];

$customer_id = $_POST['customer_id'] ?? null;
$loan_plan_id = $_POST['loan_plan_id'] ?? null;
$amount = $_POST['amount'] ?? null;
$collateral_description = $_POST['collateral_description'] ?? '';
$return_amount = $_POST['return_amount'] ?? null;
$return_date = $_POST['return_date'] ?? null;
$date_obtained = date('Y-m-d');

// Upload photo
if (!isset($_FILES['photo_url']) || $_FILES['photo_url']['error'] !== 0) {
    http_response_code(400);
    echo json_encode(["message" => "Collateral photo required"]);
    exit;
}

$uploadDir = "../uploads/items/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$filename = time() . "_" . basename($_FILES['photo_url']['name']);
$targetPath = $uploadDir . $filename;

if (!move_uploaded_file($_FILES['photo_url']['tmp_name'], $targetPath)) {
    http_response_code(500);
    echo json_encode(["message" => "Failed to upload collateral image"]);
    exit;
}

$created = $loanModel->createLoan(
    $customer_id,
    $agent_id,
    $loan_plan_id,
    $amount,
    $collateral_description,
    $filename,
    $return_amount,
    $date_obtained,
    $return_date
);

if ($created) {
    http_response_code(201);
    echo json_encode(["message" => "Loan created successfully"]);
} else {
    http_response_code(500);
    echo json_encode(["message" => "Failed to create loan"]);
}
