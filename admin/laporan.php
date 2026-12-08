<?php
include "../koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ../login.php");
    exit;
}

// filter tanggal, bawaan: awal bulan ini sampai hari ini
$dari   = !empty($_GET['dari']) ? $_GET['dari'] : date("Y-m-01");
$sampai = !empty($_GET['sampai']) ? $_GET['sampai'] : date("Y-m-d");

$stmt = mysqli_prepare($koneksi, "SELECT p.*, a.nama_alat FROM peminjaman p
    JOIN alat a ON p.alat_id = a.id
    WHERE p.tgl_pinjam BETWEEN ? AND ?
    ORDER BY p.tgl_pinjam, p.id");
mysqli_stmt_bind_param($stmt, "ss", $dari, $sampai);
mysqli_stmt_execute($stmt);
$daftar = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<!-- class d-print-none = tidak ikut tercetak -->
<nav class="navbar navbar-dark bg-primary mb-4 d-print-none">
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
    <form method="get" class="row g-2 mb-4 d-print-none">
        <div class="col-auto">
            <label>Dari tanggal</label>
            <input type="date" name="dari" class="form-control" value="<?= htmlspecialchars($dari) ?>">
        </div>
        <div class="col-auto">
            <label>Sampai tanggal</label>
            <input type="date" name="sampai" class="form-control" value="<?= htmlspecialchars($sampai) ?>">
        </div>
        <div class="col-auto align-self-end">
            <button type="submit" class="btn btn-primary">Tampilkan</button>
            <button type="button" class="btn btn-success" onclick="window.print()">Cetak</button>
        </div>
    </form>

    <h3 class="text-center">Laporan Peminjaman Alat</h3>
    <p class="text-center">Periode: <?= htmlspecialchars($dari) ?> s/d <?= htmlspecialchars($sampai) ?></p>

    <div class="table-responsive">
    <table class="table table-bordered table-sm">
        <tr><th>No</th><th>Peminjam</th><th>Alat</th><th>Jumlah</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th></tr>
        <?php $no = 1; while ($p = mysqli_fetch_assoc($daftar)) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($p['nama_peminjam']) ?></td>
            <td><?= htmlspecialchars($p['nama_alat']) ?></td>
            <td><?= $p['jumlah'] ?></td>
            <td><?= $p['tgl_pinjam'] ?></td>
            <td><?= $p['tgl_kembali'] ?? "-" ?></td>
            <td><?= $p['status'] ?></td>
        </tr>
        <?php } ?>
        <?php if (mysqli_num_rows($daftar) == 0) { ?>
        <tr><td colspan="7" class="text-center">Tidak ada data.</td></tr>
        <?php } ?>
    </table>
    </div>

    <p>Total data: <?= mysqli_num_rows($daftar) ?></p>

    <div class="text-end mt-5">
        <p>Dicetak tanggal <?= date("d-m-Y") ?></p>
        <br><br>
        <p><?= htmlspecialchars($_SESSION['nama']) ?></p>
    </div>
</div>
</body>
</html>
