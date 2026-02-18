<?php
require_once '../config/Database.php';
require_once '../models/LoanModel.php';

header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['message' => 'Method not allowed']);
    exit;
}

$id = trim($_POST['plan_id'] ?? '');
$duration = trim($_POST['plan_duration'] ?? '');
$interest = trim($_POST['interest_percentage'] ?? '');

if ($duration === '' || $interest === '') {
    http_response_code(422);
    echo json_encode(['message' => 'All fields are required']);
    exit;
}

$db = (new Database())->connect();
$loanPlanModel = new LoanModel($db);

if ($loanPlanModel->editPlan($id,$duration, $interest)) {
    http_response_code(201);
    echo json_encode(['message' => 'Loan edited successfully']);
} else {
    http_response_code(500);
    echo json_encode(['message' => 'Failed to edit loan plan']);
}
