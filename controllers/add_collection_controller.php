<?php
session_start();

require_once '../config/Database.php';
require_once '../models/CollectionModel.php';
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
$collctionModel = new CollectionModel($db);
$loanModel = new LoanModel($db);

$loan_status;
$agent_id = $_SESSION['user_id'];
$loan_id = $_POST['loan_id'] ?? null;
$customer_id = $_POST['customer_id'] ?? null;
$amount_paid = $_POST['amount_paid'] ?? null;
$collection_mode = $_POST['collection_mode'] ?? null;
$feedback_text = $_POST['feedback_text'] ?? null;

if($collection_mode == "full"){
    $status = "completed";
}else{
    $status = "overdue";
}

$created = $collctionModel->recordCollection($loan_id,$agent_id,
$customer_id,$amount_paid,
$collection_mode,$feedback_text);

if ($created) {
    $loanModel->changeStatus($loan_id,$status);
    $loanModel->reduceAmount($loan_id,$amount_paid);
    http_response_code(201);
    echo json_encode(["message" => "Loan collected successfully"]);
} else {
    http_response_code(500);
    echo json_encode(["message" => "Failed to collect loan"]);
}
