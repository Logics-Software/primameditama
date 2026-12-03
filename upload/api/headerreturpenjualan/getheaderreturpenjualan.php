<?php

include_once '../../config/Database.php';
include_once '../../models/HeaderReturPenjualan.php';

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// Instantiate DB & connect
$database = new Database();
$db = $database->connect();

// Instantiate FileCustomer object
$headerreturpenjualan = new HeaderReturPenjualan($db);
$headerreturpenjualan->kodegudang = isset($_GET['kodegudang']) ? urldecode($_GET['kodegudang']) : null;

// Get customer(s)
$response = $headerreturpenjualan->getheaderreturpenjualan();

// Output JSON response
echo json_encode($response);