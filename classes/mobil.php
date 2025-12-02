<?php
require_once "database.php";

class Mobil extends Database {

    public function getAll() {
        return $this->getData("SELECT * FROM mobil ORDER BY id DESC");
    }

    public function getById($id) {
        $result = $this->getData("SELECT * FROM mobil WHERE id = $id");
        return $result ? $result[0] : null;
    }

    public function insert($merk, $warna, $tahun) {
        return $this->execute("INSERT INTO mobil (merk, warna, tahun) VALUES ('$merk', '$warna', '$tahun')");
    }

    public function updateMobil($id, $merk, $warna, $tahun) {
        return $this->execute("
            UPDATE mobil SET merk='$merk', warna='$warna', tahun='$tahun'
            WHERE id=$id
        ");
    }

    public function delete($id) {
        return $this->execute("DELETE FROM mobil WHERE id = $id");
    }
}
?>
