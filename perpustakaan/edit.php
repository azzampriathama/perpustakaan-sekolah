<?php
include('koneksi.php');
$no = $_GET['no'];
$data = mysqli_query($koneksi, "SELECT * FROM data WHERE no='$no'");
$baris = mysqli_fetch_array($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
          crossorigin="anonymous">

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-ka7Sk0G1n4gmtz2MlQnikT1wXgYs0g+OMhuP+IlRH9SENBOOLRn5q+8nbTov4+1p"
            crossorigin="anonymous"></script>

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
    </style>
</head>

<body class="bg-primary-subtle text-primary-emphasis">

<?php include('navbar.php'); ?>

<div class="container col-md-8 mt-5">

    <h1 class="fw-bold">Edit Data</h1>
    <p>Silakan edit data dibawah ini.</p>

    <form method="POST" action="update.php" autocomplete="off">

        <input type="hidden" name="no" value="<?= $no; ?>">

        <div class="row">

            <!-- KOLOM KIRI -->
            <div class="col-md-6">

                <div class="mb-3">
                    <label class="form-label">Nama:</label>
                    <input class="form-control" type="text" name="nama"
                           value="<?= $baris['nama']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kelas:</label>
                    <input class="form-control" type="text" name="kelas"
                           value="<?= $baris['kelas']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">ID Buku:</label>
                    <input class="form-control" type="number" name="id"
                           value="<?= $baris['id']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Judul:</label>
                    <input class="form-control" type="text" name="judul"
                           value="<?= $baris['judul']; ?>" required>
                </div>

            </div>

            <!-- KOLOM KANAN -->
            <div class="col-md-6">

                <div class="mb-3">
                    <label class="form-label">Pengarang:</label>
                    <input class="form-control" type="text" name="pengarang"
                           value="<?= $baris['pengarang']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Penerbit:</label>
                    <input class="form-control" type="text" name="penerbit"
                           value="<?= $baris['penerbit']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status:</label>
                    <select name="status" class="form-control" required>
                        <option value="meminjam" <?= $baris['status']=='meminjam' ? 'selected' : '' ?>>
                            Meminjam
                        </option>
                        <option value="mengembalikan" <?= $baris['status']=='mengembalikan' ? 'selected' : '' ?>>
                            Mengembalikan
                        </option>
                    </select>
                </div>

            </div>
        </div>

        <!-- TOMBOL -->
        <div class="text-end mt-3">
            <button class="btn btn-primary px-4" type="submit">Simpan</button>
            <a href="data.php" class="btn btn-secondary ms-2">Batal</a>
        </div>

    </form>

</div>

</body>
</html>
