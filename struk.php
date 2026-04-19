<?php
require 'config.php';

if (!isset($_GET['id'])) { die("Akses ditolak."); }
$id = $_GET['id'];

// Ambil data transaksi utama
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = ?");
$stmt->execute([$id]);
$trx = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$trx) { die("Transaksi tidak ditemukan."); }

// Karena kita baru menambahkan grand_total, jika nilainya 0 atau null, samakan dengan subtotal
$grand_total = (!empty($trx['grand_total']) && $trx['grand_total'] > 0) ? $trx['grand_total'] : $trx['total'];
$pajak = $trx['pajak'] ?? 0;
$diskon = $trx['diskon'] ?? 0;

// Ambil detail menu yang dibeli
$stmt_detail = $pdo->prepare("
    SELECT td.*, m.nama_menu 
    FROM transaction_details td 
    JOIN menus m ON td.menu_id = m.id 
    WHERE td.transaction_id = ?
");
$stmt_detail->execute([$id]);
$details = $stmt_detail->fetchAll(PDO::FETCH_ASSOC);

// Fungsi pembantu untuk format Rupiah
function rupiah($angka){
    return number_format($angka, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk <?= $trx['no_struk'] ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Courier+Prime:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { background: #e0e0e0; display: flex; justify-content: center; padding: 20px; font-family: 'Courier Prime', monospace; color: #000; }
        .receipt { width: 320px; background: white; padding: 20px; font-size: 14px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .dashed-line { border-top: 1px dashed #000; margin: 10px 0; }
        .solid-line { border-top: 1px solid #000; margin: 10px 0; }
        .item-row { display: flex; justify-content: space-between; margin-bottom: 5px; }
        .item-name { font-weight: bold; margin-bottom: 2px; }
        .note { font-size: 12px; color: #555; margin-left: 10px; font-style: italic; }
        
        .calc-row { display: flex; justify-content: space-between; margin-bottom: 4px; }
        .grand-total-row { display: flex; justify-content: space-between; font-weight: bold; font-size: 16px; margin: 8px 0; }
        
        .btn-print { background: #27ae60; color: white; border: none; padding: 12px; width: 100%; cursor: pointer; font-size: 16px; font-weight: bold; margin-top: 15px; border-radius: 5px; font-family: Arial, sans-serif;}
        .btn-back { background: #34495e; color: white; border: none; padding: 12px; width: 100%; cursor: pointer; font-size: 16px; font-weight: bold; margin-top: 10px; border-radius: 5px; font-family: Arial, sans-serif;}
        
        @media print {
            body { background: white; padding: 0; }
            .receipt { width: 100%; box-shadow: none; margin: 0; padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="text-center">
            <h2 style="margin: 0; font-size: 24px;">☕ KOPIKUY</h2>
            <p style="margin: 5px 0;">Jl. Contoh Kopi No.123, Bandung</p>
            <p style="margin: 0;">Telp: 0812-XXXX-XXXX</p>
        </div>
        
        <div class="dashed-line"></div>
        
        <div class="calc-row">
            <span>Tgl: <?= date('d/m/Y H:i', strtotime($trx['tanggal'])) ?></span>
        </div>
        <div class="calc-row">
            <span>No : <?= $trx['no_struk'] ?></span>
            <span>Kasir: Admin</span>
        </div>
        
        <div class="dashed-line"></div>

        <?php foreach($details as $d): ?>
            <div class="item-name"><?= htmlspecialchars($d['nama_menu']) ?></div>
            <div class="item-row">
                <span><?= $d['qty'] ?> x <?= rupiah($d['subtotal']/$d['qty']) ?></span>
                <span><?= rupiah($d['subtotal']) ?></span>
            </div>
            <?php if(!empty($d['catatan'])): ?>
                <div class="note">* <?= htmlspecialchars($d['catatan']) ?></div>
            <?php endif; ?>
        <?php endforeach; ?>

        <div class="solid-line"></div>

        <div class="calc-row">
            <span>Subtotal</span>
            <span><?= rupiah($trx['total']) ?></span>
        </div>
        
        <?php if($diskon > 0): ?>
        <div class="calc-row" style="color: #c0392b;">
            <span>Diskon</span>
            <span>-<?= rupiah($diskon) ?></span>
        </div>
        <?php endif; ?>
        
        <?php if($pajak > 0): ?>
        <div class="calc-row">
            <span>Pajak (10%)</span>
            <span><?= rupiah($pajak) ?></span>
        </div>
        <?php endif; ?>

        <div class="dashed-line"></div>

        <div class="grand-total-row">
            <span>TOTAL</span>
            <span>Rp <?= rupiah($grand_total) ?></span>
        </div>
        
        <div class="calc-row">
            <span>Tunai</span>
            <span><?= rupiah($trx['bayar']) ?></span>
        </div>
        
        <div class="calc-row">
            <span>Kembali</span>
            <span><?= rupiah($trx['kembalian']) ?></span>
        </div>

        <div class="dashed-line"></div>

        <div class="text-center" style="margin-top: 15px;">
            <p style="margin: 0; font-weight: bold;">Terima Kasih!</p>
            <p style="margin: 5px 0; font-size: 12px;">Silakan berkunjung kembali<br>Kritik & Saran: @kopikuy.id</p>
        </div>

        <div class="no-print">
            <button class="btn-print" onclick="window.print()">Cetak Struk (Print)</button>
            <button class="btn-back" onclick="window.location.href='index.php'">Kembali ke Kasir</button>
        </div>
    </div>
</body>
</html>