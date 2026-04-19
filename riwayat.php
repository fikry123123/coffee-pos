<?php
require 'config.php';

// --- LOGIKA HAPUS TRANSAKSI ---
if (isset($_GET['delete'])) {
    $id_del = $_GET['delete'];
    try {
        $stmt = $pdo->prepare("DELETE FROM transactions WHERE id = ?");
        $stmt->execute([$id_del]);
        header("Location: riwayat.php");
        exit();
    } catch (Exception $e) {
        die("Gagal menghapus: " . $e->getMessage());
    }
}

// --- QUERY: Ambil transaksi beserta detail pesanannya ---
$query = "
    SELECT 
        t.*, 
        GROUP_CONCAT(CONCAT('<b>', td.qty, 'x</b> ', m.nama_menu) SEPARATOR '<br>') as detail_pesanan
    FROM transactions t
    LEFT JOIN transaction_details td ON t.id = td.transaction_id
    LEFT JOIN menus m ON td.menu_id = m.id
    GROUP BY t.id
    ORDER BY t.tanggal DESC
";

$stmt = $pdo->query($query);
$semua_transaksi = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Array untuk konversi nama bulan ke Bahasa Indonesia
$nama_bulan_indo = [
    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
    '04' => 'April', '05' => 'Mei', '06' => 'Juni',
    '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
    '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
];

$riwayat_per_bulan = [];
$total_pendapatan_semua = 0;

// Logika Pengelompokan Berdasarkan BULAN
foreach ($semua_transaksi as $trx) {
    $waktu_trx = strtotime($trx['tanggal']);
    $bln_angka = date('m', $waktu_trx);
    $tahun = date('Y', $waktu_trx);
    
    // Membuat format "April 2026"
    $kunci_bulan = $nama_bulan_indo[$bln_angka] . ' ' . $tahun;
    
    // Inisialisasi array jika bulan ini belum ada
    if (!isset($riwayat_per_bulan[$kunci_bulan])) {
        $riwayat_per_bulan[$kunci_bulan] = [
            'total_bulanan' => 0,
            'data_transaksi' => []
        ];
    }
    
    // Memasukkan data ke dalam bulan yang sesuai
    $riwayat_per_bulan[$kunci_bulan]['data_transaksi'][] = $trx;
    $riwayat_per_bulan[$kunci_bulan]['total_bulanan'] += $trx['total'];
    $total_pendapatan_semua += $trx['total'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi - KopiKuy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .month-header { 
            background: linear-gradient(135deg, var(--primary), var(--primary-hover)); 
            color: white; padding: 12px 25px; border-radius: 8px 8px 0 0; 
            margin-top: 30px; font-size: 18px; font-weight: 700;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 4px 10px rgba(211,84,0,0.1);
        }
        .month-header span { background: rgba(255,255,255,0.2); padding: 5px 15px; border-radius: 20px; font-size: 15px; }
        .summary-card { background: linear-gradient(135deg, #2c3e50, #34495e); color: white; padding: 20px; border-radius: 12px; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .summary-card h3 { font-size: 18px; font-weight: 500; color: #ecf0f1; }
        .summary-card h2 { font-size: 32px; font-weight: 800; color: #f1c40f; margin-top: 5px; }
        .pesanan-list { font-size: 13px; color: #555; line-height: 1.6; background: rgba(0,0,0,0.02); padding: 8px 12px; border-radius: 6px; border-left: 3px solid var(--primary); }
        .table-container { background: white; border-radius: 0 0 8px 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.02); overflow: hidden; margin-bottom: 20px;}
        table { margin-top: 0; border-radius: 0; box-shadow: none; }
    </style>
</head>
<body>  
    <?php include 'navbar.php'; ?>
    <div class="container" style="max-width: 1200px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 2px solid #edf2f7; padding-bottom: 15px;">
            <h3 style="font-size: 24px; color: var(--dark);">
                <i class="fa-solid fa-clipboard-list" style="color: var(--primary);"></i> Laporan Bulanan
            </h3>
        </div>

        <div class="summary-card">
            <div>
                <h3>Total Pendapatan Keseluruhan (Sepanjang Masa)</h3>
                <h2>Rp <?= number_format($total_pendapatan_semua, 0, ',', '.') ?></h2>
            </div>
            <i class="fa-solid fa-chart-line" style="font-size: 50px; color: rgba(255,255,255,0.2);"></i>
        </div>

        <?php if(empty($riwayat_per_bulan)): ?>
            <div style="text-align: center; padding: 50px; color: #7f8c8d;">
                <i class="fa-solid fa-folder-open" style="font-size: 50px; margin-bottom: 15px;"></i>
                <p>Belum ada transaksi sama sekali.</p>
            </div>
        <?php else: ?>
            <?php foreach ($riwayat_per_bulan as $bulan => $info_bulan): ?>
                
                <div class="month-header">
                    <div><i class="fa-regular fa-calendar-check"></i> Laporan <?= $bulan ?></div>
                    <span>Total Omzet: Rp <?= number_format($info_bulan['total_bulanan'], 0, ',', '.') ?></span>
                </div>
                
                <div class="table-container">
                    <table>
                        <tr>
                            <th style="width: 15%;">Tanggal & Waktu</th>
                            <th style="width: 25%;">No. Pesanan</th>
                            <th style="width: 30%;">Detail Pesanan</th>
                            <th style="width: 15%;">Total Belanja</th>
                            <th style="width: 15%; text-align: center;">Aksi</th>
                        </tr>
                        
                        <?php foreach($info_bulan['data_transaksi'] as $trx): ?>
                        <tr style="transition: background 0.3s; vertical-align: top;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                            
                            <td style="color: #7f8c8d; font-weight: 500; padding-top: 15px; font-size: 13px;">
                                <div style="color: var(--dark); font-weight: 700; margin-bottom: 3px;">
                                    <?= date('d M Y', strtotime($trx['tanggal'])) ?>
                                </div>
                                <i class="fa-regular fa-clock"></i> <?= date('H:i', strtotime($trx['tanggal'])) ?> WIB
                            </td>
                            
                            <td style="font-weight: 700; color: var(--dark); padding-top: 15px; font-family: monospace; font-size: 14px;">
                                <?= htmlspecialchars($trx['no_struk']) ?>
                            </td>
                            
                            <td>
                                <div class="pesanan-list">
                                    <?= $trx['detail_pesanan'] ? $trx['detail_pesanan'] : '<i>Item terhapus/Tidak diketahui</i>' ?>
                                </div>
                            </td>

                            <td style="color: var(--primary); font-weight: 800; padding-top: 15px; font-size: 15px;">
                                Rp <?= number_format($trx['total'], 0, ',', '.') ?>
                            </td>
                            
                            <td style="text-align: center; padding-top: 15px;">
                                <div style="display: flex; gap: 8px; justify-content: center; flex-wrap: wrap;">
                                    <a href="struk.php?id=<?= $trx['id'] ?>" target="_blank" class="btn-action" style="padding: 6px 10px; font-size: 12px; background: #3498db; color: white;" title="Lihat Struk"><i class="fa-solid fa-receipt"></i></a>
                                    <a href="edit_riwayat.php?id=<?= $trx['id'] ?>" class="btn-action" style="padding: 6px 10px; font-size: 12px; background: #f39c12; color: white;" title="Edit Transaksi"><i class="fa-solid fa-pen"></i></a>
                                    <a href="riwayat.php?delete=<?= $trx['id'] ?>" onclick="return confirm('Yakin ingin menghapus transaksi ini?')" class="btn-action" style="padding: 6px 10px; font-size: 12px; background: #e74c3c; color: white;" title="Hapus"><i class="fa-solid fa-trash-can"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>

            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>