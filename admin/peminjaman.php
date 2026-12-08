<?php
include "../koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ../login.php");
    exit;
}
$pesan = "";

// CATAT PEMINJAMAN BARU
if (isset($_POST['pinjam'])) {
    $nama    = trim($_POST['nama_peminjam']);
    $alat_id = (int) $_POST['alat_id'];
    $jumlah  = (int) $_POST['jumlah'];
    $hari_ini = date("Y-m-d");

    if ($nama == "" || $alat_id == 0 || $jumlah < 1) {
        $pesan = "Data belum lengkap.";
    } else {
        // kurangi stok, hanya jika stoknya masih cukup
        mysqli_query($koneksi, "UPDATE alat SET stok = stok - $jumlah WHERE id = $alat_id AND stok >= $jumlah");

        if (mysqli_affected_rows($koneksi) == 1) {
            $stmt = mysqli_prepare($koneksi, "INSERT INTO peminjaman (nama_peminjam, alat_id, jumlah, tgl_pinjam) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "siis", $nama, $alat_id, $jumlah, $hari_ini);
            mysqli_stmt_execute($stmt);
            header("Location: peminjaman.php");
            exit;
        }
        $pesan = "Stok tidak cukup.";
    }
}

// PENGEMBALIAN
if (isset($_POST['kembali'])) {
    $id = (int) $_POST['id'];
    $hari_ini = date("Y-m-d");
    $p = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id = $id AND status = 'dipinjam'"));

    if ($p) {
        $alat_id = (int) $p['alat_id'];
        $jumlah  = (int) $p['jumlah'];
        mysqli_query($koneksi, "UPDATE peminjaman SET status = 'dikembalikan', tgl_kembali = '$hari_ini' WHERE id = $id");
        mysqli_query($koneksi, "UPDATE alat SET stok = stok + $jumlah WHERE id = $alat_id");
    }
    header("Location: peminjaman.php");
    exit;
}

$alat = mysqli_query($koneksi, "SELECT * FROM alat WHERE stok > 0 ORDER BY nama_alat");

// yang masih dipinjam tampil paling atas
$daftar = mysqli_query($koneksi, "SELECT p.*, a.nama_alat FROM peminjaman p
    JOIN alat a ON p.alat_id = a.id
    ORDER BY p.status = 'dikembalikan', p.id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Peminjaman</title>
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
            <img src="../logo.jpg" alt="Logo" height="35" class="me-2 rounded">SIPEMA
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
    <h3>Tambah Peminjaman</h3>
    <?php if ($pesan != "") { ?>
        <div class="alert alert-danger"><?= $pesan ?></div>
    <?php } ?>

    <form method="post" class="col-md-6 mb-4">
        <input type="text" name="nama_peminjam" class="form-control mb-2" placeholder="Nama peminjam" maxlength="100" required>
        <select name="alat_id" class="form-select mb-2" required>
            <option value="">-- Pilih alat --</option>
            <?php while ($a = mysqli_fetch_assoc($alat)) { ?>
                <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['nama_alat']) ?> (tersedia: <?= $a['stok'] ?>)</option>
            <?php } ?>
        </select>
        <input type="number" name="jumlah" class="form-control mb-2" placeholder="Jumlah" min="1" required>
        <button type="submit" name="pinjam" class="btn btn-primary">Simpan</button>
    </form>

    <h3>Data Peminjaman</h3>
    <div class="table-responsive">
    <table class="table table-bordered">
        <tr><th>No</th><th>Peminjam</th><th>Alat</th><th>Jumlah</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th><th>Aksi</th></tr>
        <?php $no = 1; while ($p = mysqli_fetch_assoc($daftar)) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($p['nama_peminjam']) ?></td>
            <td><?= htmlspecialchars($p['nama_alat']) ?></td>
            <td><?= $p['jumlah'] ?></td>
            <td><?= $p['tgl_pinjam'] ?></td>
            <td><?= $p['tgl_kembali'] ?? "-" ?></td>
            <td><?= $p['status'] ?></td>
            <td>
                <?php if ($p['status'] == "dipinjam") { ?>
                    <form method="post" onsubmit="return confirm('Alat sudah dikembalikan?')">
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <button type="submit" name="kembali" class="btn btn-success btn-sm">Dikembalikan</button>
                    </form>
                <?php } else { echo "-"; } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
    </div>
</div>
</body>
</html>
