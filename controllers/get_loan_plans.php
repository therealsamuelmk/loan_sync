<?php
require_once '../config/Database.php';
require_once '../models/LoanModel.php';

header('Content-Type: application/json');

$db = (new Database())->connect();
$model = new LoanModel($db);

/*
Expected fields:
id, duration_days, interest_percentage
*/
$plans = $model->getLoanPlans();

echo json_encode($plans);
