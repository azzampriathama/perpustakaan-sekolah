<?php
include('koneksi.php');

$id = $_POST['id'];
$nama = $_POST['nama'];
$kelas = $_POST['kelas'];
$judul = $_POST['judul'];
$pengarang = $_POST['pengarang'];
$penerbit = $_POST['penerbit'];
$status = $_POST['status'];

$submit = mysqli_query(
    $koneksi,
    "INSERT INTO data (id,nama,kelas,judul,pengarang,penerbit,status) VALUES ('$id','$nama','$kelas','$judul','$pengarang','$penerbit','$status')"
);

if ($submit == TRUE) {
    // otomatis pindah ke data.php
    header("Location: data.php");
    exit;
} else {
    echo "Gagal Tidak Tersimpan";
}
?> 
