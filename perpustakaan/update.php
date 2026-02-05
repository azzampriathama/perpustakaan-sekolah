<?php
include('koneksi.php');

$no = $_POST['no'];
$nama = $_POST['nama'];
$kelas = $_POST['kelas'];
$id = $_POST['id'];
$judul = $_POST['judul'];
$pengarang = $_POST['pengarang'];
$penerbit = $_POST['penerbit'];
$status = $_POST['status'];

$update = mysqli_query(
    $koneksi,
    "UPDATE data SET
        nama='$nama',
        kelas='$kelas',
        id='$id',
        judul='$judul',
        pengarang='$pengarang',
        penerbit='$penerbit',
        status='$status'
     WHERE no='$no'"
);

if ($update) {
    header("location: data.php");
    exit;
} else {
    echo "Gagal Tidak Tersimpan";
}
?>
