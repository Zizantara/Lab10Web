<?php
require_once "classes/mobil.php";
$mobil = new Mobil();

if (isset($_POST['submit'])) {
    $mobil->insert($_POST['merk'], $_POST['warna'], $_POST['tahun']);
    echo "<script>alert('Data disimpan');location='index.php?page=mobil'</script>";
}
?>

<h2>Tambah Data Mobil</h2>

<form method="POST" class="card p-4 shadow-sm">
    <label>Merk:</label>
    <input type="text" name="merk" class="form-control mb-3" required>

    <label>Warna:</label>
    <input type="text" name="warna" class="form-control mb-3" required>

    <label>Tahun:</label>
    <input type="number" name="tahun" class="form-control mb-3" required>

    <button name="submit" class="btn btn-success">Simpan</button>
</form>
