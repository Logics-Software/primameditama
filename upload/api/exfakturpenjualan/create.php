<?php
    // Headers
    header('Access-Control-Allow-Origin: *');
    header('Content-Type: application/json');
    header('Access-Control-Allow-Methods: POST');
    header('Access-Control-Allow-Headers: Access-Control-Allow-Headers, Content-Type, Access-Control-Allow-Methods, Authorization,X-Requested-With');

    include_once '../../config/Database.php';
    include_once '../../models/ExFakturPenjualan.php';

    // Instantiate DB & connect
    $database = new Database();
    $db = $database->connect();

    // Instantiate blog post object
    $exfakturpenjualan = new ExFakturPenjualan($db);

    // Get raw posted data
    $data = json_decode(file_get_contents("php://input"));

    $success = 0;
    $fail = 0;
    if (!is_array($data)) {
        //delete data
        $exfakturpenjualan->noretur = isset($data->noretur) ? urldecode($data->noretur) : null;
        $exfakturpenjualan->delete();

        //insert data
        $exfakturpenjualan->noretur = isset($data->noretur) ? urldecode($data->noretur) : null;
        $exfakturpenjualan->nopenjualan = isset($data->nopenjualan) ? urldecode($data->nopenjualan) : null;
        $exfakturpenjualan->nofaktur= isset($data->nofaktur) ? urldecode($data->nofaktur) : null;
        $exfakturpenjualan->kodegudang = isset($data->kodegudang) ? urldecode($data->kodegudang) : null;
        if ($exfakturpenjualan->create()) {
            $success++;
        } else {
            $fail++;
        }
    } else {
        foreach ($data as $item) {
            //delete data
            $exfakturpenjualan->noretur = isset($item->noretur) ? urldecode($item->noretur) : null;
            $exfakturpenjualan->delete();

            //insert data
            $exfakturpenjualan->noretur = isset($item->noretur) ? urldecode($item->noretur) : null;
            $exfakturpenjualan->nopenjualan = isset($item->nopenjualan) ? urldecode($item->nopenjualan) : null;
            $exfakturpenjualan->nofaktur= isset($item->nofaktur) ? urldecode($item->nofaktur) : null;
            $exfakturpenjualan->kodegudang = isset($item->kodegudang) ? urldecode($item->kodegudang) : null;    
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