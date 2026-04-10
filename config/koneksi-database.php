<?php

$koneksi = mysqli_connect("localhost", "root", "", "db_2026_12rpl1_ujikom_zakiyyah");

if(!$koneksi){
    echo "Gagal koneksi ke database";
    } 