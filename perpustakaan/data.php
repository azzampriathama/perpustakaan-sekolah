<html>
    <head>
        <title>Data Buku</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0G1n4gmtz2MlQnikT1wXgYs0g+OMhuP+IlRH9SENBOOLRn5q+8nbTov4+1p" crossorigin="anonymous">
        </script>
        <style>
  /* ===== NAVBAR: tombol timbul ===== */
  .navbar-nav .nav-link {
    background-color: rgba(255, 255, 255, 0.15);
    border-radius: 8px;
    padding: 6px 14px;
    margin-left: 8px;
    box-shadow: 0 4px 0 rgba(0, 0, 0, 0.2);
    transition: all 0.25s ease;
    color: #fff;
  }

  .navbar-nav .nav-link:hover {
    background-color: rgba(255, 255, 255, 0.25);
    box-shadow: 0 2px 0 rgba(0, 0, 0, 0.3);
    transform: translateY(2px);
    color: #fff;
  }

  .navbar-nav .nav-link.active {
    background-color: rgba(255, 255, 255, 0.35);
    box-shadow: 0 2px 0 rgba(0, 0, 0, 0.4);
    font-weight: 600;
  }

  /* ===== TABEL: tombol Edit & Hapus ===== */
  .btn-action {
    transition: all 0.25s ease;
    margin: 2px;
  }

  .btn-action:hover {
    transform: scale(1.05);
    opacity: 0.9;
  }
</style>

    </head>
<body class="bg-primary-subtle text-primary-emphasis">
    <?php include('navbar.php'); ?>

    <div class="container mt-5">
    <h1>Data Buku Perpustakaan SMKN 1</h1>
    <p>Berikut adalah data buku yang sudah terdaftar</p>

    <table class="table table-striped table table-bordered">
        <thead>
            <tr>
                <th>No</th>    
                <th>Nama</th>    
                <th>Kelas</th>    
                <th>ID Buku</th>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Penerbit</th>
                <th>Status</th>
                <th>Opsi</th>
            </tr>
        </thead>

        <tbody class="table-group-divider">
            <?php
            include('koneksi.php');
            $data = mysqli_query($koneksi, "SELECT * FROM data");
            $no = 0;
            while($baris = mysqli_fetch_array($data)) {
                $no++;
            ?>
            <tr>
                <td><?php echo $no; ?></td>
                <td><?php echo $baris['nama']; ?></td>
                <td><?php echo $baris['kelas']; ?></td>
                <td><?php echo $baris['id']; ?></td>
                <td><?php echo $baris['judul']; ?></td>
                <td><?php echo $baris['pengarang']; ?></td>
                <td><?php echo $baris['penerbit']; ?></td>
                <td><?php echo $baris['status']; ?></td>

                <td class="text-center">
                    <a href="edit.php?no=<?php echo $baris['no']; ?>" class="btn btn-sm btn-warning btn-action">Edit</a>
                    <a href="hapus.php?no=<?php echo $baris['no']; ?>" class="btn btn-sm btn-danger btn-action" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                </td>
            </tr>
        <?php } ?>

        </tbody>
    </table>
</div>
</body>
</html>
