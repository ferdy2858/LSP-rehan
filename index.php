<?php
include 'config/koneksi.php';

// ambil data artikel
$data = mysqli_query($conn, "SELECT * FROM artikel ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Artikel Kegiatan SMKN 1 Dlanggu</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        html, body {
            height: 100%;
        }

        body {
            display: flex;
            flex-direction: column;
        }

        .content {
            flex: 1;
        }

        footer {
            position: absolute;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">

            <!-- Logo + Nama -->
            <a class="navbar-brand d-flex align-items-center text-black" href="#">
                <img src="assets/img/logo.png" alt="logo" width="40" height="40" class="me-2">
                <span>SMKN 1 Dlanggu</span> 
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link active text-black" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-black" href="kontak.php">Hubungi Kami</a>
                    </li>
                    <li class="nav-item ms-3">
                        <a href="login.php" class="btn btn-primary btn-sm">Login</a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>

    <!-- Content -->
    <div class="content">

        <!-- Header -->
        <div class="bg-light py-5 text-center">
            <div class="container">
                <h1 class="fw-bold">Kegiatan Sekolah</h1>
                <p class="text-muted">Berita dan aktivitas terbaru siswa SMKN 1 Dlanggu</p>
            </div>
        </div>

        <!-- Artikel -->
        <div class="container my-5">
            <div class="row">

                <?php if (mysqli_num_rows($data) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($data)): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 shadow-sm">

                                <!-- Gambar -->
                                <?php if ($row['gambar']): ?>
                                    <img src="assets/upload/<?= $row['gambar'] ?>" 
                                         class="card-img-top"
                                         style="height:200px; object-fit:cover;">
                                <?php else: ?>
                                    <img src="https://via.placeholder.com/350x200" 
                                         class="card-img-top">
                                <?php endif; ?>

                                <div class="card-body">
                                    <h5 class="card-title"><?= $row['judul'] ?></h5>

                                    <p class="card-text">
                                        <?= substr($row['isi'], 0, 80) ?>...
                                    </p>

                                    <a href="detail.php?id=<?= $row['id'] ?>" 
                                       class="btn btn-primary btn-sm">
                                       Baca Selengkapnya
                                    </a>
                                </div>

                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-center">Belum ada artikel</p>
                <?php endif; ?>

            </div>
        </div>

    </div>

    <!-- Footer -->
    <footer class="text-black text-center py-3">
        <p class="mb-0">&copy; 2026 SMKN 1 Dlanggu</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>