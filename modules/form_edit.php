<?php
require_once "classes/mobil.php";
$mobil = new Mobil();

$id = $_GET['id'];
$data = $mobil->getById($id);

if (!$data) {
    echo "<div class='alert alert-danger'>Data tidak ditemukan!</div>";
    exit;
}

// submit edit
if (isset($_POST['submit'])) {
    $mobil->updateMobil($id, $_POST['merk'], $_POST['warna'], $_POST['tahun']);
    echo "<script>alert('Data berhasil diupdate'); location='index.php?page=mobil'</script>";
}
?>

<h2>Edit Data Mobil</h2>

<form method="POST" class="card p-4 shadow-sm">

    <label>Merk:</label>
    <input type="text" name="merk" class="form-control mb-3" value="<?= $data['merk'] ?>" required>

    <label>Warna:</label>
    <input type="text" name="warna" class="form-control mb-3" value="<?= $data['warna'] ?>" required>

    <label>Tahun:</label>
    <input type="number" name="tahun" class="form-control mb-3" value="<?= $data['tahun'] ?>" required>

    <button name="submit" class="btn btn-primary">Update</button>
    <a href="index.php?page=mobil" class="btn btn-secondary">Kembali</a>

</form>
