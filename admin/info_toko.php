<?php
// admin/info_toko.php
require_once 'auth_check.php';
require_once '../config.php';

$pesan = "";
$tipe_pesan = "sukses";

// 1. Ambil data toko saat ini (id_toko = 1)
$query_get  = "SELECT * FROM toko WHERE id_toko = 1 LIMIT 1";
$result_get = mysqli_query($conn, $query_get);
$data_toko  = mysqli_fetch_assoc($result_get);

// 2. Memproses update data jika form disubmit via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_toko      = mysqli_real_escape_string($conn, $_POST['nama_toko']);
    $deskripsi_toko = mysqli_real_escape_string($conn, $_POST['deskripsi_toko']);
    $alamat         = mysqli_real_escape_string($conn, $_POST['alamat']);
    $jam            = mysqli_real_escape_string($conn, $_POST['jam']);
    $wa             = mysqli_real_escape_string($conn, $_POST['wa']);
    $shopee         = mysqli_real_escape_string($conn, $_POST['shopee']);
    $tiktok         = mysqli_real_escape_string($conn, $_POST['tiktok']);

    $query_update = "UPDATE toko SET 
                        nama_toko      = '$nama_toko',
                        deskripsi_toko = '$deskripsi_toko',
                        alamat         = '$alamat',
                        jam            = '$jam',
                        wa             = '$wa',
                        shopee         = '$shopee',
                        tiktok         = '$tiktok'
                    WHERE id_toko      = 1";

    if (mysqli_query($conn, $query_update)) {
        header("Location: info_toko.php?status=sukses");
        exit;
    } else {
        $pesan = "Gagal memperbarui info toko: " . mysqli_error($conn);
        $tipe_pesan = "gagal";
    }
}

if (isset($_GET['status']) && $_GET['status'] == 'sukses') {
    $pesan = "Data toko berhasil diperbarui!";
    // Ambil ulang data terbaru setelah update
    $result_get = mysqli_query($conn, $query_get);
    $data_toko  = mysqli_fetch_assoc($result_get);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Info Toko - Admin RK BIBIT ID</title>
    <style>
        :root {
            --hijau: #2e7d32;
            --hijau-muda: #e8f3e6;
            --merah: #b3261e;
            --merah-muda: #fde8e6;
            --teks: #1b2a1f;
            --teks-abu: #5f6b63;
            --garis: #e6e8e1;
            --garis-input: #d9dcd3;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Segoe UI", system-ui, -apple-system, "DejaVu Sans", sans-serif;
            color: var(--teks);
            background: #fff;
        }

        /* Navbar */
        .navbar {
            border-bottom: 1px solid var(--garis);
            background: #fff;
        }
        .navbar-inner {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 24px;
            height: 66px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 800;
            font-size: 18px;
            letter-spacing: .2px;
        }
        .brand-badge {
            background: #1f2a24;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 999px;
        }
        .nav-links { display: flex; align-items: center; gap: 28px; }
        .nav-links a {
            text-decoration: none;
            color: var(--teks-abu);
            font-size: 16px;
            padding: 22px 0 20px;
            border-bottom: 2px solid transparent;
        }
        .nav-links a:hover { color: var(--teks); }
        .nav-links a.aktif {
            color: var(--hijau);
            font-weight: 700;
            border-bottom-color: var(--hijau);
        }

        /* Konten */
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 48px 24px 64px;
        }
        .breadcrumb { font-size: 14px; color: var(--teks-abu); margin-bottom: 6px; }
        h1 { margin: 0 0 10px; font-size: 44px; font-weight: 800; line-height: 1.1; }
        .subjudul { margin: 0 0 28px; color: var(--teks-abu); font-size: 15px; }

        /* Pesan */
        .pesan {
            max-width: 640px;
            margin-bottom: 20px;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 15px;
        }
        .pesan-sukses { background: var(--hijau-muda); color: var(--hijau); }
        .pesan-gagal { background: var(--merah-muda); color: var(--merah); }

        /* Form */
        form { max-width: 640px; }
        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 700;
        }
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 13px 16px;
            font: inherit;
            font-size: 16px;
            color: var(--teks);
            background: #fff;
            border: 1px solid var(--garis-input);
            border-radius: 10px;
        }
        .form-group textarea { resize: vertical; min-height: 125px; }
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--hijau);
            box-shadow: 0 0 0 3px var(--hijau-muda);
        }

        .btn-simpan {
            background: var(--hijau);
            color: #fff;
            border: none;
            padding: 13px 24px;
            border-radius: 10px;
            cursor: pointer;
            font: inherit;
            font-size: 16px;
            font-weight: 700;
        }
        .btn-simpan:hover { background: #276a2b; }
        .btn-simpan:focus-visible,
        a:focus-visible { outline: 2px solid var(--hijau); outline-offset: 2px; }

        @media (max-width: 640px) {
            h1 { font-size: 32px; }
            .nav-links { gap: 16px; }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <header class="navbar">
        <div class="navbar-inner">
            <div class="brand">
                <img src="../public/assets/img/LOGO.jpeg" alt="RK Bibit ID" height="36">
                <span>RK BIBIT ID</span>
                <span class="brand-badge">Admin</span>
            </div>
            <nav class="nav-links">
                <a href="index.php">Bibit</a>
                <a href="info_toko.php" class="aktif">Info Toko</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <main class="container">

        <div class="breadcrumb">Dashboard</div>
        <h1>Info Toko</h1>
        <p class="subjudul">Data ini tampil di halaman Tentang Toko dan tombol pemesanan.</p>

        <?php if (!empty($pesan)): ?>
            <div class="pesan pesan-<?= $tipe_pesan; ?>"><?= htmlspecialchars($pesan); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="nama_toko">Nama toko</label>
                <input type="text" id="nama_toko" name="nama_toko" value="<?= htmlspecialchars($data_toko['nama_toko'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="deskripsi_toko">Deskripsi toko</label>
                <textarea id="deskripsi_toko" name="deskripsi_toko" rows="4" required><?= htmlspecialchars($data_toko['deskripsi_toko'] ?? ''); ?></textarea>
            </div>
            <div class="form-group">
                <label for="alamat">Alamat</label>
                <input type="text" id="alamat" name="alamat" value="<?= htmlspecialchars($data_toko['alamat'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="jam">Jam operasional</label>
                <input type="text" id="jam" name="jam" value="<?= htmlspecialchars($data_toko['jam'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="wa">Nomor WhatsApp (format 62...)</label>
                <input type="text" id="wa" name="wa" value="<?= htmlspecialchars($data_toko['wa'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="shopee">Link Shopee</label>
                <input type="url" id="shopee" name="shopee" value="<?= htmlspecialchars($data_toko['shopee'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="tiktok">Link TikTok Shop</label>
                <input type="url" id="tiktok" name="tiktok" value="<?= htmlspecialchars($data_toko['tiktok'] ?? ''); ?>" required>
            </div>
            <button type="submit" class="btn-simpan">Simpan</button>
        </form>

    </main>

</body>
</html>