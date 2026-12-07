<?php
// admin/tambah_bibit.php
require_once 'auth_check.php';
require_once '../config.php';

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_kategori = $_POST['id_kategori'];
    $nama        = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga       = (int)$_POST['harga'];
    $stok        = (int)$_POST['stok'];
    $ringkas     = mysqli_real_escape_string($conn, $_POST['ringkas']);
    $deskripsi   = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $cahaya      = mysqli_real_escape_string($conn, $_POST['cahaya']);
    $air         = mysqli_real_escape_string($conn, $_POST['air']);
    $media       = mysqli_real_escape_string($conn, $_POST['media']);
    $tinggi      = mysqli_real_escape_string($conn, $_POST['tinggi']);

    // Logika Pengolahan Upload Gambar
    $nama_file   = $_FILES['gambar']['name'];
    $ukuran_file = $_FILES['gambar']['size'];
    $tmp_name    = $_FILES['gambar']['tmp_name'];
    $error       = $_FILES['gambar']['error'];

    if ($error === 0) {
        $ekstensi_valid = ['jpg', 'jpeg', 'png'];
        $ekstensi_file  = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

        if (!in_array($ekstensi_file, $ekstensi_valid)) {
            $pesan = "Format gambar harus JPG, JPEG, atau PNG!";
        } elseif ($ukuran_file > 204800) { // Max 200 KB (200 * 1024 bytes)
            $pesan = "Ukuran gambar terlalu besar! Maksimal 200 KB.";
        } else {
            // Generate nama file unik
            $nama_gambar_baru = uniqid('bibit_', true) . '.' . $ekstensi_file;
            $tujuan_upload    = '../uploads/' . $nama_gambar_baru;

            if (move_uploaded_file($tmp_name, $tujuan_upload)) {
                $query = "INSERT INTO bibit (id_kategori, nama, harga, stok, ringkas, deskripsi, cahaya, air, media, tinggi, gambar) 
                          VALUES ('$id_kategori', '$nama', '$harga', '$stok', '$ringkas', '$deskripsi', '$cahaya', '$air', '$media', '$tinggi', '$nama_gambar_baru')";
                
                if (mysqli_query($conn, $query)) {
                    header("Location: index.php?status=sukses_tambah");
                    exit;
                } else {
                    $pesan = "Gagal menyimpan ke database: " . mysqli_error($conn);
                }
            } else {
                $pesan = "Gagal mengunggah file gambar ke folder uploads!";
            }
        }
    } else {
        $pesan = "Silakan pilih file gambar!";
    }
}
?>

<?php
// Bagian tampilan (HTML): $v() mengisi ulang isian form kalau ada error validasi
$v = fn($k) => htmlspecialchars($_POST[$k] ?? '');
$q_kat = mysqli_query($conn, "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Tambah Bibit — Admin RK Bibit ID</title>
<link rel="stylesheet" href="../public/assets/vendor/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="../public/assets/style.css">
<script src="../public/assets/vendor/bootstrap/js/bootstrap.bundle.min.js" defer></script>
</head>
<body>
<nav class="navbar bg-white border-bottom mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">RK BIBIT ID · Admin</a>
        <div class="d-flex gap-3 small">
            <a href="index.php">Bibit</a>
            <a href="info_toko.php">Info Toko</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
</nav>

<main class="container pb-5" style="max-width: 720px;">
    <a class="d-inline-block small mb-2" href="index.php">← Kembali ke daftar bibit</a>
    <h1 class="h3 fw-bold mb-3">Tambah Bibit Baru</h1>

    <?php if (!empty($pesan)): ?>
        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($pesan); ?></div>
    <?php endif; ?>

    <div class="card p-4">
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="nama" class="form-label">Nama bibit</label>
                <input type="text" class="form-control" id="nama" name="nama" maxlength="80" value="<?= $v('nama'); ?>" required>
            </div>
            <div class="mb-3">
                <label for="id_kategori" class="form-label">Kategori</label>
                <select class="form-select" id="id_kategori" name="id_kategori" required>
                    <option value="">Pilih kategori</option>
                    <?php while ($k = mysqli_fetch_assoc($q_kat)): ?>
                        <option value="<?= (int)$k['id_kategori']; ?>" <?= ($v('id_kategori') === (string)$k['id_kategori']) ? 'selected' : ''; ?>><?= htmlspecialchars($k['nama_kategori']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="harga" class="form-label">Harga (Rp)</label>
                    <input type="number" class="form-control" id="harga" name="harga" min="0" value="<?= $v('harga'); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="stok" class="form-label">Stok</label>
                    <input type="number" class="form-control" id="stok" name="stok" min="0" value="<?= $v('stok'); ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="ringkas" class="form-label">Ringkasan singkat</label>
                <input type="text" class="form-control" id="ringkas" name="ringkas" maxlength="120" value="<?= $v('ringkas'); ?>">
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4"><?= $v('deskripsi'); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="cahaya" class="form-label">Kebutuhan cahaya</label>
                <input type="text" class="form-control" id="cahaya" name="cahaya" maxlength="100" value="<?= $v('cahaya'); ?>">
            </div>
            <div class="mb-3">
                <label for="air" class="form-label">Penyiraman</label>
                <input type="text" class="form-control" id="air" name="air" maxlength="100" value="<?= $v('air'); ?>">
            </div>
            <div class="mb-3">
                <label for="media" class="form-label">Media tanam</label>
                <input type="text" class="form-control" id="media" name="media" maxlength="100" value="<?= $v('media'); ?>">
            </div>
            <div class="mb-3">
                <label for="tinggi" class="form-label">Tinggi bibit</label>
                <input type="text" class="form-control" id="tinggi" name="tinggi" maxlength="30" value="<?= $v('tinggi'); ?>">
            </div>
            <div class="mb-4">
                <label for="gambar" class="form-label">Gambar (JPG atau PNG, maksimal 200 KB)</label>
                <input class="form-control" type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</main>
<script>
document.getElementById('gambar').addEventListener('change', function () {
    var f = this.files[0];
    if (f && f.size > 200 * 1024) { alert('Ukuran gambar maksimal 200 KB.'); this.value = ''; }
});
</script>
</body>
</html>
