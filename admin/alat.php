<?php
include "../koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: ../login.php");
    exit;
}
$pesan = "";

// SIMPAN (tambah atau edit)
if (isset($_POST['simpan'])) {
    $id   = (int) $_POST['id'];
    $nama = trim($_POST['nama_alat']);
    $stok = (int) $_POST['stok'];
    $ket  = trim($_POST['keterangan']);

    if ($nama == "" || $stok < 0) {
        $pesan = "Nama wajib diisi dan stok tidak boleh minus.";
    } else {
        if ($id == 0) {
            $stmt = mysqli_prepare($koneksi, "INSERT INTO alat (nama_alat, stok, keterangan) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sis", $nama, $stok, $ket);
        } else {
            $stmt = mysqli_prepare($koneksi, "UPDATE alat SET nama_alat = ?, stok = ?, keterangan = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "sisi", $nama, $stok, $ket, $id);
        }
        mysqli_stmt_execute($stmt);
        header("Location: alat.php");
        exit;
    }
}

// HAPUS
if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id'];

    // alat yang punya riwayat peminjaman tidak boleh dihapus
    $cek = mysqli_query($koneksi, "SELECT id FROM peminjaman WHERE alat_id = $id");
    if (mysqli_num_rows($cek) > 0) {
        $pesan = "Alat tidak bisa dihapus karena punya riwayat peminjaman.";
    } else {
        mysqli_query($koneksi, "DELETE FROM alat WHERE id = $id");
        header("Location: alat.php");
        exit;
    }
}

// AMBIL DATA UNTUK FORM EDIT
$edit = ['id' => 0, 'nama_alat' => '', 'stok' => 0, 'keterangan' => ''];
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM alat WHERE id = $id"));
    if ($data) {
        $edit = $data;
    }
}

$daftar = mysqli_query($koneksi, "SELECT * FROM alat ORDER BY nama_alat");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Alat</title>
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
    <h3><?= $edit['id'] == 0 ? "Tambah Alat" : "Edit Alat" ?></h3>
    <?php if ($pesan != "") { ?>
        <div class="alert alert-danger"><?= $pesan ?></div>
    <?php } ?>

    <form method="post" action="alat.php" class="col-md-6 mb-4">
        <input type="hidden" name="id" value="<?= $edit['id'] ?>">
        <input type="text" name="nama_alat" class="form-control mb-2" placeholder="Nama alat" value="<?= htmlspecialchars($edit['nama_alat']) ?>" required>
        <input type="number" name="stok" class="form-control mb-2" placeholder="Stok" min="0" value="<?= $edit['stok'] ?>" required>
        <textarea name="keterangan" class="form-control mb-2" placeholder="Keterangan"><?= htmlspecialchars($edit['keterangan'] ?? '') ?></textarea>
        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
        <a href="alat.php" class="btn btn-secondary">Batal</a>
    </form>

    <div class="table-responsive">
    <table class="table table-bordered">
        <tr><th>No</th><th>Nama Alat</th><th>Stok</th><th>Keterangan</th><th>Aksi</th></tr>
        <?php $no = 1; while ($a = mysqli_fetch_assoc($daftar)) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($a['nama_alat']) ?></td>
            <td><?= $a['stok'] ?></td>
            <td><?= htmlspecialchars($a['keterangan'] ?? '') ?></td>
            <td>
                <a href="alat.php?edit=<?= $a['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <form method="post" action="alat.php" class="d-inline" onsubmit="return confirm('Yakin hapus alat ini?')">
                    <input type="hidden" name="id" value="<?= $a['id'] ?>">
                    <button type="submit" name="hapus" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
    </div>
</div>
</body>
</html>
