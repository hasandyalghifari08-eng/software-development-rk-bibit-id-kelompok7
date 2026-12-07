<?php
// admin/index.php
require_once 'auth_check.php';
require_once '../config.php';

// 1. Query Statistik Ringkasan Stok
$q_total = mysqli_query($conn, "SELECT COUNT(*) as total FROM bibit");
$total_bibit = mysqli_fetch_assoc($q_total)['total'];

$q_tersedia = mysqli_query($conn, "SELECT COUNT(*) as tersedia FROM bibit WHERE stok > 0");
$stok_tersedia = mysqli_fetch_assoc($q_tersedia)['tersedia'];

$q_habis = mysqli_query($conn, "SELECT COUNT(*) as habis FROM bibit WHERE stok = 0");
$stok_habis = mysqli_fetch_assoc($q_habis)['habis'];

// 2. Query READ Data Bibit beserta Kategori
$query = "SELECT b.*, k.nama_kategori 
          FROM bibit b 
          LEFT JOIN kategori k ON b.id_kategori = k.id_kategori 
          ORDER BY b.id_bibit DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Bibit - Admin RK BIBIT ID</title>
    <style>
        :root {
            --hijau: #2e7d32;
            --hijau-muda: #e8f3e6;
            --merah: #b3261e;
            --merah-muda: #fde8e6;
            --teks: #1b2a1f;
            --teks-abu: #5f6b63;
            --garis: #e6e8e1;
            --header-tabel: #f6f7f0;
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
        .page-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .breadcrumb { font-size: 14px; color: var(--teks-abu); margin-bottom: 6px; }
        h1 { margin: 0 0 8px; font-size: 44px; font-weight: 800; line-height: 1.1; }
        .subjudul { margin: 0; color: var(--teks-abu); font-size: 16px; }

        .btn-tambah {
            background: var(--hijau);
            color: #fff;
            text-decoration: none;
            font-weight: 700;
            font-size: 17px;
            padding: 16px 28px;
            border-radius: 10px;
        }
        .btn-tambah:hover { background: #276a2b; }

        /* Statistik */
        .stats { display: flex; gap: 16px; flex-wrap: wrap; margin: 28px 0; }
        .stat {
            border: 1px solid var(--garis);
            border-radius: 14px;
            padding: 16px 26px;
            text-align: center;
            min-width: 124px;
        }
        .stat-angka { font-size: 32px; font-weight: 800; color: var(--hijau); line-height: 1.2; }
        .stat-label { font-size: 14px; color: var(--teks-abu); margin-top: 6px; }

        /* Tabel */
        .tabel-wrap {
            border: 1px solid var(--garis);
            border-radius: 14px;
            overflow: hidden;
            overflow-x: auto;
        }
        table { width: 100%; border-collapse: collapse; min-width: 640px; }
        thead th {
            background: var(--header-tabel);
            color: var(--teks-abu);
            font-size: 15px;
            font-weight: 700;
            text-align: left;
            padding: 16px 18px;
            border-bottom: 1px solid var(--garis);
        }
        tbody td {
            padding: 18px;
            font-size: 17px;
            border-bottom: 1px solid var(--garis);
            vertical-align: middle;
        }
        tbody tr:last-child td { border-bottom: none; }
        .nama { font-weight: 700; }

        .badge {
            display: inline-block;
            font-size: 13px;
            padding: 3px 12px;
            border-radius: 999px;
        }
        .badge-tersedia { background: var(--hijau-muda); color: var(--hijau); }
        .badge-habis { background: var(--merah-muda); color: var(--merah); }

        .aksi { display: flex; gap: 8px; }
        .btn {
            text-decoration: none;
            font-weight: 700;
            font-size: 15px;
            padding: 9px 16px;
            border-radius: 8px;
        }
        .btn-edit { background: var(--hijau-muda); color: var(--hijau); }
        .btn-hapus { background: var(--merah-muda); color: var(--merah); }
        .btn-edit:hover { background: #d9ebd6; }
        .btn-hapus:hover { background: #fad4d0; }

        .kosong { text-align: center; color: var(--teks-abu); padding: 32px 18px; }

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
                <a href="index.php" class="aktif">Bibit</a>
                <a href="info_toko.php">Info Toko</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <main class="container">

        <!-- Judul halaman -->
        <div class="page-head">
            <div>
                <div class="breadcrumb">Dashboard</div>
                <h1>Kelola Bibit</h1>
                <p class="subjudul">Tambah, ubah, atau hapus data bibit dan stoknya.</p>
            </div>
            <a href="tambah_bibit.php" class="btn-tambah">+ Tambah Bibit</a>
        </div>

        <!-- Ringkasan Statistik -->
        <div class="stats">
            <div class="stat">
                <div class="stat-angka"><?= $total_bibit; ?></div>
                <div class="stat-label">Total bibit</div>
            </div>
            <div class="stat">
                <div class="stat-angka"><?= $stok_tersedia; ?></div>
                <div class="stat-label">Stok tersedia</div>
            </div>
            <div class="stat">
                <div class="stat-angka"><?= $stok_habis; ?></div>
                <div class="stat-label">Stok habis</div>
            </div>
        </div>

        <!-- Tabel READ Data Bibit -->
        <div class="tabel-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama bibit</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td class="nama"><?= htmlspecialchars($row['nama']); ?></td>
                                <td><?= htmlspecialchars($row['nama_kategori'] ?? '-'); ?></td>
                                <td>Rp<?= number_format($row['harga'], 0, ',', '.'); ?></td>
                                <td><?= $row['stok']; ?></td>
                                <td>
                                    <?php if ($row['stok'] > 0): ?>
                                        <span class="badge badge-tersedia">Tersedia</span>
                                    <?php else: ?>
                                        <span class="badge badge-habis">Habis</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="aksi">
                                        <a href="edit_bibit.php?id=<?= $row['id_bibit']; ?>" class="btn btn-edit">Ubah</a>
                                        <a href="hapus_bibit.php?id=<?= $row['id_bibit']; ?>" class="btn btn-hapus" onclick="return confirm('Yakin ingin menghapus bibit ini?')">Hapus</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="kosong">Belum ada data bibit. Klik "+ Tambah Bibit" untuk mulai.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </main>

</body>
</html>