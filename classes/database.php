<?php
class Database {

    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "db_modular";

    protected $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);

        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }

    // SELECT
    public function getData($query) {
        $result = $this->conn->query($query);
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        return $rows;
    }

    // INSERT / UPDATE / DELETE
    public function execute($query) {
        return $this->conn->query($query);
    }
}
?>
