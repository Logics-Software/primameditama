<?php
    // Headers
    header('Access-Control-Allow-Origin: *');
    header('Content-Type: application/json');
    header('Access-Control-Allow-Methods: POST');
    header('Access-Control-Allow-Headers: Access-Control-Allow-Headers, Content-Type, Access-Control-Allow-Methods, Authorization,X-Requested-With');

    include_once '../../config/Database.php';
    include_once '../../models/HeaderReturPenjualan.php';

    // Instantiate DB & connect
    $database = new Database();
    $db = $database->connect();

    // Instantiate blog post object
    $headerreturpenjualan = new HeaderReturPenjualan($db);

    // Get raw posted data
    $data = json_decode(file_get_contents("php://input"));

    $success = 0;
    $fail = 0;
    if (!is_array($data)) {
        //delete data
        $headerreturpenjualan->noretur = isset($data->noretur) ? urldecode($data->noretur) : null;
        $headerreturpenjualan->delete();

        //insert data
        $headerreturpenjualan->kodeformulir = isset($data->kodeformulir) ? urldecode($data->kodeformulir) : null;
        $headerreturpenjualan->noretur = isset($data->noretur) ? urldecode($data->noretur) : null;
        $headerreturpenjualan->tanggalretur = isset($data->tanggalretur) ? urldecode($data->tanggalretur) : null;
        $headerreturpenjualan->noreferensi = isset($data->noreferensi) ? urldecode($data->noreferensi) : null;
        $headerreturpenjualan->nopenjualan = isset($data->nopenjualan) ? urldecode($data->nopenjualan) : null;
        $headerreturpenjualan->kodecustomer = isset($data->kodecustomer) ? urldecode($data->kodecustomer) : null;
        $headerreturpenjualan->kodesalesman= isset($data->kodesalesman) ? urldecode($data->kodesalesman) : null;
        $headerreturpenjualan->keterangan = isset($data->keterangan) ? urldecode($data->keterangan) : null;
        $headerreturpenjualan->dpp = isset($data->dpp) ? urldecode($data->dpp) : null;
        $headerreturpenjualan->ppn = isset($data->ppn) ? urldecode($data->ppn) : null;
        $headerreturpenjualan->nilairetur = isset($data->nilairetur) ? urldecode($data->nilairetur) : null;
        $headerreturpenjualan->userid = isset($data->userid) ? urldecode($data->userid) : null;
        $headerreturpenjualan->kodegudang = isset($data->kodegudang) ? urldecode($data->kodegudang) : null;
        $headerreturpenjualan->status = isset($data->status) ? urldecode($data->status) : null;
        if ($headerreturpenjualan->create()) {
            $success++;
        } else {
            $fail++;
        }
    } else {
        foreach ($data as $item) {
            //delete data
            $headerreturpenjualan->noretur = isset($item->noretur) ? urldecode($item->noretur) : null;
            $headerreturpenjualan->delete();

            //insert data
            $headerreturpenjualan->kodeformulir = isset($item->kodeformulir) ? urldecode($item->kodeformulir) : null;
            $headerreturpenjualan->noretur = isset($item->noretur) ? urldecode($item->noretur) : null;
            $headerreturpenjualan->tanggalretur = isset($item->tanggalretur) ? urldecode($item->tanggalretur) : null;
            $headerreturpenjualan->noreferensi = isset($item->noreferensi) ? urldecode($item->noreferensi) : null;
            $headerreturpenjualan->nopenjualan = isset($item->nopenjualan) ? urldecode($item->nopenjualan) : null;
            $headerreturpenjualan->kodecustomer = isset($item->kodecustomer) ? urldecode($item->kodecustomer) : null;
            $headerreturpenjualan->kodesalesman= isset($item->kodesalesman) ? urldecode($item->kodesalesman) : null;
            $headerreturpenjualan->keterangan = isset($item->keterangan) ? urldecode($item->keterangan) : null;
            $headerreturpenjualan->dpp = isset($item->dpp) ? urldecode($item->dpp) : null;
            $headerreturpenjualan->ppn = isset($item->ppn) ? urldecode($item->ppn) : null;
            $headerreturpenjualan->nilairetur = isset($item->nilairetur) ? urldecode($item->nilairetur) : null;
            $headerreturpenjualan->userid = isset($item->userid) ? urldecode($item->userid) : null;
            $headerreturpenjualan->kodegudang = isset($item->kodegudang) ? urldecode($item->kodegudang) : null;
            $headerreturpenjualan->status = isset($item->status) ? urldecode($item->status) : null;
            if ($headerreturpenjualan->create()) {
                $success++;
            } else {
                $fail++;
            }
        }
    }      
    $response = [
        'status' => $fail === 0 ? 200 : 207,
        'inserted' => "$success",
        'failed' => "$fail",
        'message' => "Inserted: $success, Failed: $fail"
    ];
    echo json_encode($response);