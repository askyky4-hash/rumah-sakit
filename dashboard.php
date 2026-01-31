<?php
// Cek apakah file koneksi ada
if (file_exists("config/koneksi.php")) {
    include "config/koneksi.php";
} else {
    // Jika tidak ada, buat koneksi langsung di sini
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "rumah_sakit";
    
    $koneksi = mysqli_connect($host, $user, $pass, $db);
    
    // Cek koneksi
    if (!$koneksi) {
        die("
        <div style='background: #f8d7da; color: #721c24; padding: 20px; border-radius: 8px; margin: 20px; font-family: Arial;'>
            <h2>❌ Error Koneksi Database</h2>
            <p><strong>Pesan Error:</strong> " . mysqli_connect_error() . "</p>
            <hr>
            <p><strong>Solusi:</strong></p>
            <ul>
                <li>Pastikan XAMPP MySQL sudah running (hijau)</li>
                <li>Pastikan database 'rumah_sakit' sudah dibuat di phpMyAdmin</li>
                <li>Cek username dan password database (default: root / kosong)</li>
            </ul>
        </div>
        ");
    }
    
    mysqli_set_charset($koneksi, "utf8");
}

// Query untuk mendapatkan jumlah data dengan error handling
function getCount($koneksi, $table) {
    $query = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM $table");
    if ($query) {
        $result = mysqli_fetch_assoc($query);
        return $result['total'];
    } else {
        return 0;
    }
}

$total_dokter = getCount($koneksi, 'dokter');
$total_poli = getCount($koneksi, 'poli');
$total_tindakan = getCount($koneksi, 'tindakan');
$total_pendaftaran = getCount($koneksi, 'transaksi_pendaftaran');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Rumah Sakit</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Reset & Base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #ffc4d6 0%, #ffb3c9 50%, #ffa8c0 100%);
            min-height: 100vh;
        }

        /* Layout */
        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: rgba(255, 182, 203, 0.7);
            backdrop-filter: blur(10px);
            padding: 30px 0;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.05);
            overflow-y: auto;
            position: fixed;
            height: 100vh;
        }

        .logo {
            padding: 0 25px 30px;
            font-size: 26px;
            font-weight: 700;
            color: #7a2e65;
            letter-spacing: -0.5px;
        }

        .menu {
            list-style: none;
        }

        .menu-title {
            padding: 20px 25px 15px;
            font-size: 11px;
            font-weight: 600;
            color: #b96b9c;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu li a {
            padding: 14px 25px;
            display: block;
            color: #7a2e65;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 15px;
            border-left: 3px solid transparent;
        }

        .menu li a:hover {
            background: rgba(255, 255, 255, 0.4);
            border-left-color: #7a2e65;
        }

        .menu li a.active {
            background: rgba(255, 255, 255, 0.6);
            border-left-color: #7a2e65;
            font-weight: 600;
        }

        /* Main Content */
        .main {
            flex: 1;
            margin-left: 280px;
            padding: 40px 50px;
            overflow-y: auto;
        }

        /* Header Card */
        .header-card {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            margin-bottom: 35px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .header-card h1 {
            font-size: 42px;
            font-weight: 700;
            color: #7a2e65;
            letter-spacing: -1px;
        }

        .header-card p {
            font-size: 16px;
            color: #b96b9c;
            font-weight: 400;
            margin-top: 10px;
        }

        /* Content Card */
        .content-card {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(10px);
            padding: 35px;
            border-radius: 20px;
            margin-bottom: 25px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .content-card h3 {
            font-size: 24px;
            font-weight: 700;
            color: #7a2e65;
            margin-bottom: 20px;
            letter-spacing: -0.5px;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        }

        .stat-label {
            font-size: 13px;
            font-weight: 600;
            color: #b96b9c;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
        }

        .stat-value {
            font-size: 52px;
            font-weight: 700;
            color: #7a2e65;
            line-height: 1;
        }

        /* Table Styles */
        .activity-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .activity-table thead {
            background: rgba(255, 255, 255, 0.5);
        }

        .activity-table th {
            padding: 16px 20px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            color: #b96b9c;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid rgba(185, 107, 156, 0.2);
        }

        .activity-table td {
            padding: 18px 20px;
            color: #5a2850;
            font-size: 15px;
            border-bottom: 1px solid rgba(185, 107, 156, 0.1);
        }

        .activity-table tbody tr {
            background: rgba(255, 255, 255, 0.3);
            transition: all 0.2s ease;
        }

        .activity-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        /* Status Badge */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            background: rgba(76, 175, 80, 0.15);
            color: #2e7d32;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .status-badge::before {
            content: '✓';
            display: flex;
            align-items: center;
            justify-content: center;
            width: 16px;
            height: 16px;
            background: #4caf50;
            color: white;
            border-radius: 50%;
            font-size: 10px;
            font-weight: bold;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }
            
            .main {
                margin-left: 70px;
                padding: 20px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <h2 class="logo">📊 CRUD System</h2>

        <ul class="menu">
            <li>
                <a href="../index/dashboard.php" class="active">🏠 Dashboard</a>
            </li>

            <p class="menu-title">Master Data</p>

            <li>
                <a href="../master/asuransi.php">🏥 Data Asuransi</a>
            </li>
            <li>
                <a href="../master/obat.php">💊 Data Obat</a>
            </li>
            <li>
                <a href="../master/dokter.php">👨‍⚕️ Data Dokter</a>
            </li>
            <li>
                <a href="../master/pasien.php">😷 Data Pasien</a>
            </li>
            <li>
                <a href="../master/petugas.php">👷 Data Petugas</a>
            </li>
            <li>
                <a href="../master/poli.php">📋 Data Poli</a>
            </li>
            <li>
                <a href="../master/ruangan.php">🛏️ Data Ruangan</a>
            </li>
            <li> <a href="../master/tindakan.php"> ⚕️Tindakan</a></li>

            <p class="menu-title">Transaksi</p>
            <li><a href="../transaksi/transaksi_pendaftaran.php">transaksi pendaftaran</a></li>
            <li><a href="../transaksi/transaksi_pembayaran.php">transaksi pembayaran</a></li>
            <li><a href="../transaksi/transaksi_periksa.php">transaksi periksa</a></li>
            <li><a href="../transaksi/rawat_inap.php">rawat inap</a></li>
            <li><a href="../transaksi/resep.php">transaksi resep</a></li>

            <p class="menu-title">Laporan</p>
            <li><a href="../laporan/laporan1.php">Laporan 1 </a></li>
            <li><a href="../laporan/laporan_rawat_bayar.php">Laporan2</a></li>
        </ul>
    </aside>

    <!-- MAIN -->
    <main class="main">

        <div class="header-card">
            <h1>Dashboard</h1>
            <p>Selamat datang di Sistem Manajemen Data Rumah Sakit</p>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Dokter</div>
                <div class="stat-value"><?php echo $total_dokter; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Poli</div>
                <div class="stat-value"><?php echo $total_poli; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Tindakan</div>
                <div class="stat-value"><?php echo $total_tindakan; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Transaksi Pendaftaran</div>
                <div class="stat-value"><?php echo $total_pendaftaran; ?></div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="content-card">
            <h3>Aktivitas Terkini</h3>
            <table class="activity-table">
                <thead>
                    <tr>
                        <th>WAKTU</th>
                        <th>AKTIVITAS</th>
                        <th>USER</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
    <tr>
        <td>08:30</td>
        <td>Pendaftaran Pasien Baru</td>
        <td>Admin</td>
        <td><span class="status-badge">Selesai</span></td>
    </tr>
    <tr>
        <td>09:10</td>
        <td>Pemeriksaan Poli Umum</td>
        <td>dr. Andi</td>
        <td><span class="status-badge">Selesai</span></td>
    </tr>
    <tr>
        <td>10:00</td>
        <td>Input Data Asuransi</td>
        <td>Admin</td>
        <td><span class="status-badge">Selesai</span></td>
    </tr>
                </tbody>
            </table>
        </div>

    </main>

</div>

</body>
</html>