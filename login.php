<?php
include "koneksi.php";
$pesan = "";

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['id']   = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        header("Location: admin/index.php");
        exit;
    }
    $pesan = "Username atau password salah.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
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
<body class="bg-light">
<div class="container py-5" style="max-width: 420px;">
    <div class="card shadow border-0">
        <div class="card-body p-4">
            <div class="text-center mb-3">
                <style>
                    .logo-bulat {
                        width: 100px;         /* Lebar dan tinggi wajib sama agar bulat sempurna */
                        height: 100px;
                        border-radius: 50%;   /* Membuat sudut menjadi lingkaran penuh */
                        object-fit: cover;    /* Mencegah gambar terlihat gepeng atau penyok */
                    }
                </style>
                <img src="logo.jpg" alt="Logo" class="logo-bulat">
                <h4 class="mb-1">Login Petugas</h4>
                <p class="text-muted">Aplikasi Peminjaman Alat</p>
            </div>
            <?php if ($pesan != "") { ?>
                <div class="alert alert-danger"><?= $pesan ?></div>
            <?php } ?>
            <form method="post">
                <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
                <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
            </form>
            <div class="text-center mt-3">
                <p class="mb-1">Belum punya akun? <a href="register.php">Daftar</a></p>
                <a href="index.php">&larr; Kembali ke halaman utama</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
