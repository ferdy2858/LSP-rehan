<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/koneksi.php';

// HAPUS
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    // ambil gambar dulu
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM artikel WHERE id=$id"));

    if ($data['gambar']) {
        unlink("../assets/upload/" . $data['gambar']);
    }

    mysqli_query($conn, "DELETE FROM artikel WHERE id=$id");
}

// AMBIL DATA
$data = mysqli_query($conn, "SELECT * FROM artikel ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Artikel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-3">
        <h3>Data Artikel</h3>
        <a href="create.php" class="btn btn-primary">+ Tambah Artikel</a>
    </div>

    <div class="card p-3">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Gambar</th>
                    <th>Isi</th>
                    <th width="200">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; ?>
                <?php while ($row = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['judul'] ?></td>
                        <td>
                            <?php if ($row['gambar']): ?>
                                <img src="../assets/upload/<?= $row['gambar'] ?>" width="80">
                            <?php endif; ?>
                        </td>
                        <td><?= $row['isi'] ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="?hapus=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Hapus data?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <a href="../logout.php" class="btn btn-secondary btn-sm mt-3">Logout</a>

</div>

</body>
</html>