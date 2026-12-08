<?php
include "koneksi.php";
$pesan = "";

// ganti kode ini sesuai keinginan, hanya diberitahukan ke petugas
$kode_petugas = "PETUGAS123";

if (isset($_POST['daftar'])) {
    $nama     = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $kode     = $_POST['kode'];

    if ($nama == "" || $username == "" || $password == "") {
        $pesan = "Semua kolom wajib diisi.";
    } elseif ($kode != $kode_petugas) {
        $pesan = "Kode pendaftaran salah.";
    } else {
        // cek apakah username sudah dipakai
        $stmt = mysqli_prepare($koneksi, "SELECT id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);

        if (mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0) {
            $pesan = "Username sudah dipakai.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($koneksi, "INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, 'admin')");
            mysqli_stmt_bind_param($stmt, "sss", $nama, $username, $hash);
            mysqli_stmt_execute($stmt);
            header("Location: login.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width: 420px;">
    <div class="card shadow border-0">
        <div class="card-body p-4">
            <div class="text-center mb-3">
                <img src="logo.jpg" alt="Logo" width="100" class="mb-3">
                <h4 class="mb-1">Daftar Petugas</h4>
                <p class="text-muted">Aplikasi Peminjaman Alat</p>
            </div>
            <?php if ($pesan != "") { ?>
                <div class="alert alert-danger"><?= $pesan ?></div>
            <?php } ?>
            <form method="post">
                <input type="text" name="nama" class="form-control mb-2" placeholder="Nama lengkap" maxlength="100" required>
                <input type="text" name="username" class="form-control mb-2" placeholder="Username" maxlength="50" required>
                <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
                <input type="password" name="kode" class="form-control mb-3" placeholder="Kode pendaftaran" required>
                <button type="submit" name="daftar" class="btn btn-primary w-100">Daftar</button>
            </form>
            <div class="text-center mt-3">
                <p class="mb-1">Sudah punya akun? <a href="login.php">Login</a></p>
                <a href="index.php">&larr; Kembali ke halaman utama</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
