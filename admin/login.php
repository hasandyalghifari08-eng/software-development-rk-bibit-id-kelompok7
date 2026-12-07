<?php
session_start();
require_once '../config.php';

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: index.php");
    exit;
}

$pesan_error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM admin WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $row['password_hash'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['username'] = $row['username'];
            
            header("Location: index.php"); 
            exit;
        } else {
            $pesan_error = "Password salah!";
        }
    } else {
        $pesan_error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Login — Admin RK Bibit ID</title>
<link rel="stylesheet" href="../public/assets/vendor/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="../public/assets/style.css">
<script src="../public/assets/vendor/bootstrap/js/bootstrap.bundle.min.js" defer></script>
</head>
<body>
<main class="login-wrap">
    <div class="card login-box p-4">
        <h1 class="h4 fw-bold mb-1">Login Admin</h1>
        <p class="text-secondary small mb-3">RK BIBIT ID</p>

        <?php if (!empty($pesan_error)): ?>
            <div class="alert alert-danger py-2 small" role="alert"><?= htmlspecialchars($pesan_error); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required autofocus>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Masuk</button>
        </form>

        <a href="../public/index.html" class="small d-block text-center mt-3">← Kembali ke website</a>
    </div>
</main>
</body>
</html>
