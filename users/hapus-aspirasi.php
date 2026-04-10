<?php
session_start();
include "../config/koneksi-database.php";
include "../config/auth.php";

// pastikan yang masuk siswa
if ($_SESSION['role'] !== 'siswa') {
    header("Location: ../login.php?pesan=Anda tidak memiliki akses");
    exit();
}

$nis_login = $_SESSION['nis'];

// ambil id dari url
if (!isset($_GET['id'])) {
    header("Location: data-aspirasi.php");
    exit();
}

$id = $_GET['id'];

// cek data
$cek = mysqli_query($koneksi, "SELECT * FROM `input aspirasi` WHERE id_pelaporan='$id' AND nis='$nis_login'");

$data = mysqli_fetch_assoc($cek);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='data-aspirasi.php';</script>";
    exit();
}

//bisa hapus kalau status menunggu
if ($data['status'] == 'menunggu') {
    $hapus = mysqli_query($koneksi, "DELETE FROM `input aspirasi` WHERE id_pelaporan='$id' AND nis='$nis_login'");
    
    if ($hapus) {
        echo "<script>alert('Data berhasil dihapus!');window.location='data-aspirasi.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data :".mysqli_error($koneksi)."'); window.location='data-aspirasi.php';</script>";
    }
} else {
    echo "<script>alert('Maaf, data yang sudah diproses tidak bisa dihapus!');window.location='data-aspirasi.php';</script>";
}
?>