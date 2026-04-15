<?php
session_start();
if (isset($_SESSION['admin'])) {
  header("Location: admin/index.php");
  exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $user = $_POST['username'];
  $pass = $_POST['password'];

  if ($user == "admin" && $pass == "Dlanggu") {
    $_SESSION['admin'] = true;
    header("Location: admin/index.php");
    exit;
  } else {
    $error = "Username / Password salah!";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SMKN 1 Dlanggu</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow p-4" style="width: 350px; border-radius: 15px;">

        <!--Judul -->
        <div class="text-center mb-3">
            <h5 class="fw-bold">Login Admin</h5>
            <small class="text-muted">SMKN 1 Dlanggu</small>
        </div>

        <!-- Error -->
        <?php if ($error): ?>
            <div class="alert alert-danger text-center py-2">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <!-- Form -->
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>

        <!-- Back -->
        <div class="text-center mt-3">
            <a href="index.php" class="text-decoration-none small">← Kembali ke Home</a>
        </div>

    </div>
</div>

</body>
</html>