<?php
require_once '../config/Database.php';
require_once '../models/CustomerModel.php';

header('Content-Type: application/json');

$q = trim($_GET['q'] ?? '');

if (strlen($q) < 2) {
    echo json_encode([]);
    exit;
}

$db = (new Database())->connect();
$model = new CustomerModel($db);

/*
Expected method:
SELECT id, first_name, last_name, nrc_number FROM customers WHERE nrc_number LIKE ?
*/
$customers = $model->searchByNRC($q);

echo json_encode($customers);
