<?php
session_start();

//hapus sesi secara total dari server
session_destroy();

//arahkan kembali ke halaman login utama
echo "<script>alert('Anda berhasil logout'); window.location='login.php';</script>";
exit();
?>