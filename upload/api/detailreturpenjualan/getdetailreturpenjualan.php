<?php

include_once '../../config/Database.php';
include_once '../../models/DetailReturPenjualan.php';

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// Instantiate DB & connect
$database = new Database();
$db = $database->connect();

// Instantiate FileCustomer object
$detailreturpenjualan = new DetailReturPenjualan($db);

$noretur = isset($_GET['noretur']) ? $_GET['noretur'] : null;

// Get customer(s)
$response = $detailreturpenjualan->getdetailreturpenjualan($noretur);

// Output JSON response
echo json_encode($response);