<?php

include_once '../../config/Database.php';
include_once '../../models/ExFakturPenjualan.php';

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// Instantiate DB & connect
$database = new Database();
$db = $database->connect();

// Instantiate FileCustomer object
$exfakturpenjualan = new ExFakturPenjualan($db);
$exfakturpenjualan->kodegudang = isset($_GET['kodegudang']) ? urldecode($_GET['kodegudang']) : null;

// Get customer(s)
$response = $exfakturpenjualan->getexfakturpenjualan();

// Output JSON response
echo json_encode($response);