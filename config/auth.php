<?php 
if (session_status() === PHP_SESSION_NONE){
    session_start();
}

//cek apakah user sudah login (apakah ada id user di session?)
if(!isset($_SESSION['id_user'])){
    //jika tidak ada, alihkan ke halaman login
    header("Location: ../login.php?pesan=Silahkan login terlebih dahulu");
    exit();
}
?>