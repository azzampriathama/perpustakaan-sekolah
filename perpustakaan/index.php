<!DOCTYPE html>
<html>
<head>
    <title>Perpustakaan SMKN 1</title>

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

        /* ===== tombol hover ===== */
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

<div class="container col-md-8 mt-5">

    <!-- JUDUL & DESKRIPSI -->
    <h1 class="fw-bold">Selamat Datang Di Perpustakaan SMKN 1 </h1>
    <p>Silakan isi data dibawah ini dengan benar</p>

    <form method="POST" action="submit.php" autocomplete="off">

        <div class="row">
            <!-- KOLOM KIRI -->
            <div class="col-md-6">

                <div class="mb-3">
                    <label class="form-label">Nama:</label>
                    <input class="form-control" type="text" name="nama"
                           placeholder="Isi Dengan Nama Peminjam..." required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kelas:</label>
                    <input class="form-control" type="text" name="kelas"
                           placeholder="Isi Dengan Kelas..." required>
                </div>

                <div class="mb-3">
                    <label class="form-label">ID Buku:</label>
                    <input class="form-control" type="number" name="id"
                           placeholder="Isi Dengan ID Buku..." required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Judul:</label>
                    <input class="form-control" type="text" name="judul"
                           placeholder="Isi Dengan Judul Buku..." required>
                </div>

            </div>

            <!-- KOLOM KANAN -->
            <div class="col-md-6">

                <div class="mb-3">
                    <label class="form-label">Pengarang:</label>
                    <input class="form-control" type="text" name="pengarang"
                           placeholder="Isi dengan Pengarang Buku..." required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Penerbit:</label>
                    <input class="form-control" type="text" name="penerbit"
                           placeholder="Isi dengan Penerbit Buku..." required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status:</label>
                    <select name="status" class="form-control" required>
                        <option value="meminjam">Meminjam</option>
                        <option value="mengembalikan">Mengembalikan</option>
                    </select>
                </div>

            </div>
        </div>

        <!-- TOMBOL KANAN -->
        <div class="text-end mt-3">
            <button class="btn btn-primary px-4" type="submit">Submit</button>
        </div>

    </form>

</div>

</body>
</html>
