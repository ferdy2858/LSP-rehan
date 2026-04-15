<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

include '../config/koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM artikel WHERE id=$id"));

if (isset($_POST['update'])) {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];

    if ($_FILES['gambar']['name']) {
        // hapus gambar lama
        if ($data['gambar']) {
            unlink("../assets/upload/" . $data['gambar']);
        }

        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];

        move_uploaded_file($tmp, "../assets/upload/" . $gambar);

        mysqli_query($conn, "UPDATE artikel 
            SET judul='$judul', isi='$isi', gambar='$gambar' 
            WHERE id=$id");
    } else {
        mysqli_query($conn, "UPDATE artikel 
            SET judul='$judul', isi='$isi' 
            WHERE id=$id");
    }

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Artikel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4">
        <h4>Edit Artikel</h4>

        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label>Judul</label>
                <input type="text" name="judul" class="form-control" value="<?= $data['judul'] ?>" required>
            </div>

            <div class="mb-3">
                <label>Gambar</label><br>
                <?php if ($data['gambar']): ?>
                    <img src="../upload/<?= $data['gambar'] ?>" width="100"><br><br>
                <?php endif; ?>
                <input type="file" name="gambar" class="form-control">
            </div>

            <div class="mb-3">
                <label>Isi</label>
                <textarea name="isi" class="form-control" rows="5"><?= $data['isi'] ?></textarea>
            </div>

            <button name="update" class="btn btn-warning">Update</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>

        </form>
    </div>
</div>

</body>
</html>