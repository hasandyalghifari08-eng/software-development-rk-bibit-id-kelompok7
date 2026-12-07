<?php
// admin/edit_bibit.php
require_once 'auth_check.php';
require_once '../config.php';

$pesan = "";
$data_bibit = null;

// 1. Ambil data bibit lama berdasarkan ID yang dikirim via URL GET
if (isset($_GET['id'])) {
    $id_bibit = (int)$_GET['id'];
    $query_get = "SELECT * FROM bibit WHERE id_bibit = $id_bibit LIMIT 1";
    $result_get = mysqli_query($conn, $query_get);

    if ($result_get && mysqli_num_rows($result_get) > 0) {
        $data_bibit = mysqli_fetch_assoc($result_get);
    } else {
        header("Location: index.php?error=tidak_ditemukan");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}

// 2. Memproses perubahan data saat form disubmit via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_bibit    = (int)$_POST['id_bibit'];
    $id_kategori = (int)$_POST['id_kategori'];
    $nama        = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga       = (int)$_POST['harga'];
    $stok        = (int)$_POST['stok']; // Update jumlah stok di sini
    $ringkas     = mysqli_real_escape_string($conn, $_POST['ringkas']);
    $deskripsi   = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $cahaya      = mysqli_real_escape_string($conn, $_POST['cahaya']);
    $air         = mysqli_real_escape_string($conn, $_POST['air']);
    $media       = mysqli_real_escape_string($conn, $_POST['media']);
    $tinggi      = mysqli_real_escape_string($conn, $_POST['tinggi']);
    
    $gambar_lama = $_POST['gambar_lama'];
    $nama_gambar = $gambar_lama; // Default menggunakan gambar lama

    // Cek apakah admin mengunggah file gambar baru
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $nama_file   = $_FILES['gambar']['name'];
        $ukuran_file = $_FILES['gambar']['size'];
        $tmp_name    = $_FILES['gambar']['tmp_name'];

        $ekstensi_valid = ['jpg', 'jpeg', 'png'];
        $ekstensi_file  = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

        if (!in_array($ekstensi_file, $ekstensi_valid)) {
            $pesan = "Format gambar baru harus JPG, JPEG, atau PNG!";
        } elseif ($ukuran_file > 204800) { // Maksimal 200 KB
            $pesan = "Ukuran gambar terlalu besar! Maksimal 200 KB.";
        } else {
            // Generate nama file unik baru
            $nama_gambar_baru = uniqid('bibit_', true) . '.' . $ekstensi_file;
            $tujuan_upload    = '../uploads/' . $nama_gambar_baru;

            if (move_uploaded_file($tmp_name, $tujuan_upload)) {
                // Hapus file gambar lama jika ada di server
                $path_gambar_lama = '../uploads/' . $gambar_lama;
                if (file_exists($path_gambar_lama) && !empty($gambar_lama)) {
                    unlink($path_gambar_lama);
                }
                $nama_gambar = $nama_gambar_baru;
            } else {
                $pesan = "Gagal mengunggah gambar baru!";
            }
        }
    }

    // Eksekusi update jika tidak ada error validasi gambar
    if (empty($pesan)) {
        $query_update = "UPDATE bibit SET 
                            id_kategori = '$id_kategori',
                            nama        = '$nama',
                            harga       = '$harga',
                            stok        = '$stok',
                            ringkas     = '$ringkas',
                            deskripsi   = '$deskripsi',
                            cahaya      = '$cahaya',
                            air         = '$air',
                            media       = '$media',
                            tinggi      = '$tinggi',
                            gambar      = '$nama_gambar'
                        WHERE id_bibit  = $id_bibit";

        if (mysqli_query($conn, $query_update)) {
            header("Location: index.php?status=sukses_edit");
            exit;
        } else {
            $pesan = "Gagal memperbarui data: " . mysqli_error($conn);
        }
    }
}
?>

<?php
// Bagian tampilan (HTML): $v() memakai isian terakhir, atau data lama dari database
$v = fn($k) => htmlspecialchars((string)($_POST[$k] ?? ($data_bibit[$k] ?? '')));
$q_kat = mysqli_query($conn, "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Ubah Bibit — Admin RK Bibit ID</title>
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
    <h1 class="h3 fw-bold mb-3">Ubah Bibit</h1>

    <?php if (!empty($pesan)): ?>
        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($pesan); ?></div>
    <?php endif; ?>

    <div class="card p-4">
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="id_bibit" value="<?= (int)$data_bibit['id_bibit']; ?>">
            <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($data_bibit['gambar'] ?? ''); ?>">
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
                <?php if (!empty($data_bibit['gambar'])): ?>
                    <div class="mb-2">
                        <img src="../uploads/<?= htmlspecialchars($data_bibit['gambar']); ?>" alt="Gambar saat ini" class="img-thumbnail" style="max-height: 120px;">
                        <div class="form-text">Gambar saat ini. Kosongkan kalau tidak ingin menggantinya.</div>
                    </div>
                <?php endif; ?>
                <input class="form-control" type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png">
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
