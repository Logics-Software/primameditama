<?php
    // Headers
    header('Access-Control-Allow-Origin: *');
    header('Content-Type: application/json');
    header('Access-Control-Allow-Methods: POST');
    header('Access-Control-Allow-Headers: Access-Control-Allow-Headers, Content-Type, Access-Control-Allow-Methods, Authorization,X-Requested-With');

    include_once '../../config/Database.php';
    include_once '../../models/DetailReturPenjualan.php';

    // Instantiate DB & connect
    $database = new Database();
    $db = $database->connect();

    // Instantiate blog post object
    $detailreturpenjualan = new DetailReturPenjualan($db);

    // Get raw posted data
    $data = json_decode(file_get_contents("php://input"));

    //delete data
    if (is_array($data)) {
      $noretur = '';
      foreach ($data as $item) {
          if ($noretur  !== $item->noretur) {
            $detailreturpenjualan->noretur = isset($item->noretur) ? urldecode($item->noretur) : null;
            $detailreturpenjualan->delete();

            $noretur = isset($item->noretur) ? urldecode($item->noretur) : null;
          } 
      }
    } else {
        $detailreturpenjualan->noretur = isset($data->noretur) ? urldecode($data->noretur) : null;
        $detailreturpenjualan->delete();
    }

    if (!is_array($data)) {
            $success = 0;
            $fail = 0;
            //insert data
            $detailreturpenjualan->noretur = isset($data->noretur) ? urldecode($data->noretur) : null;
            $detailreturpenjualan->kodebarang = isset($data->kodebarang) ? urldecode($data->kodebarang) : null;
            $detailreturpenjualan->nopembelian = isset($data->nopembelian) ? urldecode($data->nopembelian) : null;
            $detailreturpenjualan->nomorbatch = isset($data->nomorbatch) ? urldecode($data->nomorbatch) : null;
            $detailreturpenjualan->expireddate = isset($data->expireddate) ? urldecode($data->expireddate) : null;
            $detailreturpenjualan->jumlah = isset($data->jumlah) ? urldecode($data->jumlah) : null;
            $detailreturpenjualan->hargajual = isset($data->hargajual) ? urldecode($data->hargajual) : null;
            $detailreturpenjualan->discount1= isset($data->discount1) ? urldecode($data->discount1) : null;
            $detailreturpenjualan->discount2= isset($data->discount2) ? urldecode($data->discount2) : null;
            $detailreturpenjualan->totalharga = isset($data->totalharga) ? urldecode($data->totalharga) : null;
            $detailreturpenjualan->nourut = isset($data->nourut) ? urldecode($data->nourut) : null;
            if ($detailreturpenjualan->create()) {
                $success++;
            } else {
                $fail++;
            }
    } else {
        $success = 0;
        $fail = 0;
        foreach ($data as $item) {
            //insert data
            $detailreturpenjualan->noretur = isset($item->noretur) ? urldecode($item->noretur) : null;
            $detailreturpenjualan->kodebarang = isset($item->kodebarang) ? urldecode($item->kodebarang) : null;
            $detailreturpenjualan->nopembelian = isset($item->nopembelian) ? urldecode($item->nopembelian) : null;
            $detailreturpenjualan->nomorbatch = isset($item->nomorbatch) ? urldecode($item->nomorbatch) : null;
            $detailreturpenjualan->expireddate = isset($item->expireddate) ? urldecode($item->expireddate) : null;
            $detailreturpenjualan->jumlah = isset($item->jumlah) ? urldecode($item->jumlah) : null;
            $detailreturpenjualan->hargajual = isset($item->hargajual) ? urldecode($item->hargajual) : null;
            $detailreturpenjualan->discount1= isset($item->discount1) ? urldecode($item->discount1) : null;
            $detailreturpenjualan->discount2= isset($item->discount2) ? urldecode($item->discount2) : null;
            $detailreturpenjualan->totalharga = isset($item->totalharga) ? urldecode($item->totalharga) : null;
            $detailreturpenjualan->nourut = isset($item->nourut) ? urldecode($item->nourut) : null;
            if ($detailreturpenjualan->create()) {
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