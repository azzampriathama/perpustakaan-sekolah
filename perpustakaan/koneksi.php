<?php

$server = "localhost";
$user = "root";
$password = "";
$nama_db = "perpustakaan";

$koneksi = mysqli_connect($server, $user, $password, $nama_db);

if($koneksi == TRUE){
    //echo "berhasil terhubung ke database";
}else{
    echo "gagal terhubung";
}

?>