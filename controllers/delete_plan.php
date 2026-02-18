<?php
require_once '../config/Database.php';
require_once '../models/LoanModel.php';

session_start();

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

if (!isset($_POST['id'])) {
    http_response_code(400);
    echo json_encode(["message" => "loan ID is required"]);
    exit;
}

$db = (new Database())->connect();
$loanModel = new LoanModel($db);

$LoanId = (int) $_POST['id'];

if ($LoanModel->deleteLoanPlan($loanId)) {
    http_response_code(200);
    echo json_encode(["message" => "plan deleted successfully"]);
} else {
    http_response_code(500);
    echo json_encode(["message" => "Failed to delete plan"]);
}
