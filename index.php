<?php
include "koneksi.php";

$daftar = mysqli_query($koneksi, "SELECT * FROM alat WHERE stok > 0 ORDER BY nama_alat");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Alat Tersedia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('bg.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
            margin: 0;
            opacity: 0.9;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container">
        <span class="navbar-brand">
            <img src="logo.jpg" alt="Logo" height="35" class="me-2 rounded">PinjamAja
        </span>
        <div>
            <a href="login.php" class="btn btn-light btn-sm">Login</a>
        </div>
    </div>
</nav>
<div class="container">
    <h3>Data Alat Tersedia</h3>
    <div class="table-responsive">
    <table class="table table-bordered">
        <tr><th>No</th><th>Nama Alat</th><th>Stok</th><th>Keterangan</th></tr>
        <?php $no = 1; while ($a = mysqli_fetch_assoc($daftar)) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($a['nama_alat']) ?></td>
            <td><?= $a['stok'] ?></td>
            <td><?= htmlspecialchars($a['keterangan'] ?? '') ?></td>
        </tr>
        <?php } ?>
        <?php if (mysqli_num_rows($daftar) == 0) { ?>
        <tr><td colspan="4" class="text-center">Belum ada alat yang tersedia.</td></tr>
        <?php } ?>
    </table>
    </div>
</div>
</body>
</html>
