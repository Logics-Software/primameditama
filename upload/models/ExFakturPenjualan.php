<?php
class ExFakturPenjualan {
  // DB Stuff
  private $conn;
  private $table = 'exfakturpenjualan';

  // Properties
  public $noretur;
  public $nopenjualan;
  public $nofaktur;
  public $kodegudang;

  // Constructor with DB
  public function __construct($db) {
    $this->conn = $db;
  }

  // Create Category
  public function create() {
    // Create Query
    $query = 'INSERT INTO ' .
      $this->table . ' SET
      noretur = :noretur, nopenjualan = :nopenjualan, nofaktur = :nofaktur';

  // Prepare Statement
  $stmt = $this->conn->prepare($query);

  // Clean data
  $this->noretur = strip_tags($this->noretur);
  $this->nopenjualan = strip_tags($this->nopenjualan);
  $this->nofaktur = strip_tags($this->nofaktur);
  $this->kodegudang = strip_tags($this->kodegudang);

  // Bind data
  $stmt->bindParam(':noretur', $this->noretur);
  $stmt->bindParam(':nopenjualan', $this->nopenjualan);
  $stmt->bindParam(':nofaktur', $this->nofaktur);
  $stmt->bindParam(':kodegudang', $this->kodegudang);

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

  public function getexfakturpenjualan() {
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
            'message' => 'Data Ex Faktur Penjualan not found.',
            'data' => null
        ];
    }

    return [
        'status' => 200,
        'message' => 'Get Data Ex Faktur Penjualan Successfully.',
        'data' => $data
    ];
  }    
}
