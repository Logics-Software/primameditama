<?php
class HeaderReturPenjualan {
  // DB Stuff
  private $conn;
  private $table = 'headerreturpenjualan';

  // Properties
  public $kodeformulir;
  public $noretur;
  public $tanggalretur;
  public $noreferensi;
  public $nopenjualan;
  public $kodecustomer;
  public $kodesalesman;
  public $keterangan;
  public $dpp;
  public $ppn;
  public $nilairetur;
  public $userid;
  public $kodegudang;
  public $status;

  // Constructor with DB
  public function __construct($db) {
    $this->conn = $db;
  }

  // Create Category
  public function create() {
    // Create Query
    $query = 'INSERT INTO ' .
      $this->table . ' SET
      kodeformulir = :kodeformulir, noretur = :noretur, tanggalretur = :tanggalretur, noreferensi = :noreferensi,
      nopenjualan = :nopenjualan, kodecustomer = :kodecustomer, kodesalesman = :kodesalesman, keterangan = :keterangan, 
      dpp = :dpp, ppn = :ppn, nilairetur = :nilairetur, userid = :userid, kodegudang = :kodegudang, status = :status';  

  // Prepare Statement
  $stmt = $this->conn->prepare($query);

  // Clean data
  $this->kodeformulir = $this->kodeformulir !== null ? strip_tags($this->kodeformulir) : null;
  $this->noretur = $this->noretur !== null ? strip_tags($this->noretur) : null;
  $this->tanggalretur = $this->tanggalretur !== null ? strip_tags($this->tanggalretur) : null;
  $this->noreferensi = $this->noreferensi !== null ? strip_tags($this->noreferensi) : null;
  $this->nopenjualan = $this->nopenjualan !== null ? strip_tags($this->nopenjualan) : null;
  $this->kodecustomer = $this->kodecustomer !== null ? strip_tags($this->kodecustomer) : null;
  $this->kodesalesman = $this->kodesalesman !== null ? strip_tags($this->kodesalesman) : null;
  $this->keterangan = $this->keterangan !== null ? strip_tags($this->keterangan) : null;
  $this->dpp = $this->dpp !== null ? strip_tags($this->dpp) : null;
  $this->ppn = $this->ppn !== null ? strip_tags($this->ppn) : null;
  $this->nilairetur = $this->nilairetur !== null ? strip_tags($this->nilairetur) : null;
  $this->userid = $this->userid !== null ? strip_tags($this->userid) : null;
  $this->kodegudang = $this->kodegudang !== null ? strip_tags($this->kodegudang) : null;
  $this->status = $this->status !== null ? strip_tags($this->status) : null;

  // Bind data
  $stmt->bindParam(':kodeformulir', $this->kodeformulir);
  $stmt->bindParam(':noretur', $this->noretur);
  $stmt->bindParam(':tanggalretur', $this->tanggalretur);
  $stmt->bindParam(':noreferensi', $this->noreferensi);
  $stmt->bindParam(':nopenjualan', $this->nopenjualan);
  $stmt->bindParam(':keterangan', $this->keterangan);
  $stmt->bindParam(':kodecustomer', $this->kodecustomer);
  $stmt->bindParam(':kodesalesman', $this->kodesalesman);
  $stmt->bindParam(':keterangan', $this->keterangan);
  $stmt->bindParam(':dpp', $this->dpp);
  $stmt->bindParam(':ppn', $this->ppn);
  $stmt->bindParam(':nilairetur', $this->nilairetur);
  $stmt->bindParam(':userid', $this->userid);
  $stmt->bindParam(':kodegudang', $this->kodegudang);
  $stmt->bindParam(':status', $this->status);

  // Execute query
  if($stmt->execute()) {
    return true;
  }

  // Print error if something goes wrong
  printf("Error: $stmt.\n", $stmt->error);

  return false;
  }

  // Delete Category
  public function delete() {
    // Create query
    $query = 'DELETE FROM ' . $this->table  . ' WHERE noretur = :noretur';

    // Prepare Statement
    $stmt = $this->conn->prepare($query);

    // Clean data
    $this->noretur = strip_tags($this->noretur);
    
    // Bind data
    $stmt->bindParam(':noretur', $this->noretur);
    
    // Execute query
    if($stmt->execute()) {
      return true;
    }

    // Print error if something goes wrong
    printf("Error: $stmt.\n", $stmt->error);

    return false;
    }

  // Update Status Barang
  public function updatestatus() {
    // Create query
    $query = 'UPDATE ' . $this->table  . ' SET status = 1 WHERE noretur = :noretur';

    // Prepare Statement
    $stmt = $this->conn->prepare($query);

    // Clean data
    $this->noretur = strip_tags($this->noretur);
    
    // Bind data
    $stmt->bindParam(':noretur', $this->noretur);
    
    // Execute query
    if($stmt->execute()) {
      return true;
    }

    // Print error if something goes wrong
    printf("Error: %stmt.\n", $stmt->error);

    return false;
    }

  public function getheaderreturpenjualan() {
    $query = "SELECT * FROM " . $this->table . " WHERE status = 0 AND kodegudang = :kodegudang ORDER BY noretur";

    // Prepare Statement
    $stmt = $this->conn->prepare($query);

    // Clean data
    $this->kodegudang  = strip_tags($this->kodegudang);
    
    // Bind data
    $stmt->bindParam(':kodegudang', $this->kodegudang);

    $stmt->execute();

    $data = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $data[] = $row;
    }

    if (empty($data)) {
        return [
            'status' => 404,
            'message' => 'Data Retur Penjualan not found.',
            'data' => null
        ];
    }

    return [
        'status' => 200,
        'message' => 'Get Data Retur Penjualan Successfully.',
        'data' => $data
    ];
  }    
}
