<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Modul OOP & Modularisasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php?page=home">OOP Modular</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="index.php?page=mobil">Data Mobil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php?page=form">Tambah Mobil</a>
        </li>
      </ul>
    </div>

  </div>
</nav>

<div class="container mt-4">
<?php
$page = isset($_GET['page']) ? $_GET['page'] : "home";

switch($page){
    case "mobil":
        include "modules/mobil_demo.php";
        break;
    case "form":
        include "modules/form_input.php";
        break;
    case "edit":
        include "modules/form_edit.php";
        break;

    default:
        echo "<div class='alert alert-info'><h3>Selamat datang di Modul OOP & Modularisasi</h3></div>";
}
?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
