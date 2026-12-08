<?php
session_start();
date_default_timezone_set("Asia/Jakarta");

$koneksi = mysqli_connect("localhost", "root", "", "peminjaman_alat");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
