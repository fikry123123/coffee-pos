<?php
require 'config.php';

// Memastikan zona waktu sudah sesuai dengan server lokal Indonesia (WIB)
date_default_timezone_set('Asia/Jakarta');
$today = date('Y-m-d');

// 1. Statistik Utama
// Menggunakan COALESCE agar jika grand_total kosong (NULL/0), sistem akan mengambil nilai dari kolom total (belanja murni)
$sales_today = $pdo->query("
    SELECT SUM(COALESCE(grand_total, total)) 
    FROM transactions 
    WHERE DATE(tanggal) = '$today'
")->fetchColumn() ?: 0;

$total_trx = $pdo->query("
    SELECT COUNT(*) 
    FROM transactions 
    WHERE DATE(tanggal) = '$today'
")->fetchColumn() ?: 0;

$total_menu = $pdo->query("
    SELECT COUNT(*) 
    FROM menus
")->fetchColumn() ?: 0;

// 2. Menu Terlaris (Top 5)
$top_menus = $pdo->query("
    SELECT m.nama_menu, SUM(td.qty) as total_sold 
    FROM transaction_details td 
    JOIN menus m ON td.menu_id = m.id 
    GROUP BY td.menu_id 
    ORDER BY total_sold DESC LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Analitik - KopiKuy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .summary-card { padding: 25px; border-radius: 16px; color: white; display: flex; justify-content: space-between; align-items: center; box-shadow: var(--shadow-soft); transition: transform 0.3s; }
        .summary-card:hover { transform: translateY(-5px); }
        .summary-card h3 { font-size: 16px; font-weight: 500; opacity: 0.9; margin-bottom: 5px; }
        .summary-card h2 { font-size: 32px; font-weight: 800; }
        .summary-card i { font-size: 50px; opacity: 0.3; }
        .stat-table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: var(--shadow-soft); }
        .stat-table th { background: #f8fafc; padding: 15px; text-align: left; font-weight: 700; color: var(--dark); border-bottom: 2px solid #edf2f7; }
        .stat-table td { padding: 15px; border-bottom: 1px solid #edf2f7; }
    </style>
</head>
<body>
    
    <div class="navbar">
        <h2><i class="fa-solid fa-chart-pie"></i> KopiKuy Analytics</h2>
        <div>
            <a href="index.php"><i class="fa-solid fa-cash-register"></i> Kasir</a>
            <a href="dashboard.php" style="background: var(--primary); color: white;"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="menu.php"><i class="fa-solid fa-boxes-stacked"></i> Kelola Menu</a>
            <a href="riwayat.php"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat</a>
        </div>
    </div>

    <div class="container" style="max-width: 1200px; padding: 20px;">
        
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px;">
            <div class="summary-card" style="background: linear-gradient(135deg, #27ae60, #2ecc71);">
                <div>
                    <h3>Omzet Bersih Hari Ini</h3>
                    <h2>Rp <?= number_format($sales_today, 0, ',', '.') ?></h2>
                </div>
                <i class="fa-solid fa-money-bill-trend-up"></i>
            </div>
            
            <div class="summary-card" style="background: linear-gradient(135deg, #3498db, #2980b9);">
                <div>
                    <h3>Transaksi Hari Ini</h3>
                    <h2><?= $total_trx ?> Pesanan</h2>
                </div>
                <i class="fa-solid fa-receipt"></i>
            </div>
            
            <div class="summary-card" style="background: linear-gradient(135deg, #9b59b6, #8e44ad);">
                <div>
                    <h3>Total Varian Menu Aktif</h3>
                    <h2><?= $total_menu ?> Menu</h2>
                </div>
                <i class="fa-solid fa-mug-hot"></i>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px;">
            
            <div>
                <h3 style="margin-bottom: 15px; color: var(--dark);"><i class="fa-solid fa-star" style="color: #f1c40f;"></i> Menu Paling Laris (Top 5)</h3>
                <table class="stat-table">
                    <tr>
                        <th>Peringkat & Nama Menu</th>
                        <th>Total Terjual</th>
                        <th style="width: 30%;">Indikator Popularitas</th>
                    </tr>
                    
                    <?php if(empty($top_menus)): ?>
                    <tr>
                        <td colspan="3" style="text-align: center; padding: 30px; color: #7f8c8d;">
                            Belum ada data penjualan hari ini.
                        </td>
                    </tr>
                    <?php else: ?>
                        <?php $rank=1; foreach($top_menus as $tm): ?>
                        <tr>
                            <td style="font-weight: 700;">
                                <span style="background: #f1c40f; color: white; padding: 2px 8px; border-radius: 5px; margin-right: 10px; font-size: 12px;"><?= $rank++ ?></span> 
                                <?= htmlspecialchars($tm['nama_menu']) ?>
                            </td>
                            <td style="color: var(--primary); font-weight: bold;">
                                <?= $tm['total_sold'] ?> Porsi
                            </td>
                            <td>
                                <div style="width: 100%; background: #eee; height: 10px; border-radius: 5px; overflow: hidden;">
                                    <div style="width: <?= min(($tm['total_sold'] / 50) * 100, 100) ?>%; background: var(--primary); height: 100%;"></div>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </table>
            </div>

            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: var(--shadow-soft); height: fit-content;">
                <h3 style="color: var(--dark); margin-bottom: 20px;"><i class="fa-solid fa-bolt" style="color: #f39c12;"></i> Aksi Cepat Admin</h3>
                
                <a href="export.php" class="btn-action" style="display: flex; background: #27ae60; color: white; padding: 15px; text-decoration: none; border-radius: 10px; margin-bottom: 15px; font-size: 15px; justify-content: center;">
                    <i class="fa-solid fa-file-excel"></i> Unduh Laporan Excel (.CSV)
                </a>
                
                <a href="riwayat.php" class="btn-action" style="display: flex; background: #34495e; color: white; padding: 15px; text-decoration: none; border-radius: 10px; margin-bottom: 15px; font-size: 15px; justify-content: center;">
                    <i class="fa-solid fa-clock-rotate-left"></i> Cek Pembukuan Riwayat
                </a>
                
                <a href="menu.php" class="btn-action" style="display: flex; background: var(--primary); color: white; padding: 15px; text-decoration: none; border-radius: 10px; font-size: 15px; justify-content: center;">
                    <i class="fa-solid fa-plus"></i> Tambah Menu Baru
                </a>
            </div>
            
        </div>
    </div>
</body>
</html>