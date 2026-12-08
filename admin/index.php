<?php
include "../koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beranda Petugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('bg.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
            margin: 0;
            opacity: 0.8;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container">
        <span class="navbar-brand">
            <img src="../logo.jpg" alt="Logo" height="35" class="me-2 rounded">PinjamAja
        </span>
        <div>
            <a href="index.php" class="text-white me-3">Beranda</a>
            <a href="alat.php" class="text-white me-3">Data Alat</a>
            <a href="peminjaman.php" class="text-white me-3">Peminjaman</a>
            <a href="laporan.php" class="text-white me-3">Laporan</a>
            <a href="../logout.php" class="btn btn-light btn-sm">Logout</a>
        </div>
    </div>
</nav>
<div class="container">
    <h3>Halo, <?= htmlspecialchars($_SESSION['nama']) ?></h3>
    <a href="alat.php" class="btn btn-primary">Kelola Data Alat</a>
    <a href="peminjaman.php" class="btn btn-success">Kelola Peminjaman</a>
</div>
</body>
</html>
