<?php
require_once "classes/mobil.php";
$mobil = new Mobil();

// Hapus data
if (isset($_GET['delete'])) {
    $mobil->delete($_GET['delete']);
    echo "<script>location='index.php?page=mobil'</script>";
}

$data = $mobil->getAll();
?>

<h2 class="mb-3">Data Mobil</h2>

<a href="index.php?page=form" class="btn btn-primary mb-3">+ Tambah Data</a>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Merk</th>
            <th>Warna</th>
            <th>Tahun</th>
            <th width="180px">Aksi</th>
        </tr>
    </thead>
    <tbody>

    <?php foreach ($data as $row): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['merk'] ?></td>
        <td><?= $row['warna'] ?></td>
        <td><?= $row['tahun'] ?></td>
        <td>
            <a href="index.php?page=edit&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a onclick="return confirm('Hapus data?')" 
               href="index.php?page=mobil&delete=<?= $row['id'] ?>"
               class="btn btn-danger btn-sm">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>

    </tbody>
</table>
