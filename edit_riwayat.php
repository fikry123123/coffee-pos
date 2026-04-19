<?php
require 'config.php';

// Proses Update Data
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_trx'])) {
    $id = $_POST['id'];
    $tanggal = $_POST['tanggal'];
    $total = $_POST['total']; // Total belanja biasanya tidak diubah agar cocok dengan barang
    $bayar = $_POST['bayar'];
    
    // Hitung ulang kembalian
    $kembalian = $bayar - $total;

    if ($bayar < $total) {
        $error = "Uang tunai (bayar) tidak boleh kurang dari total belanja!";
    } else {
        $stmt = $pdo->prepare("UPDATE transactions SET tanggal = ?, total = ?, bayar = ?, kembalian = ? WHERE id = ?");
        $stmt->execute([$tanggal, $total, $bayar, $kembalian, $id]);
        
        header("Location: riwayat.php");
        exit();
    }
}

// Ambil Data Transaksi Saat Ini
if (!isset($_GET['id'])) { header("Location: riwayat.php"); exit(); }
$id_trx = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = ?");
$stmt->execute([$id_trx]);
$trx = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$trx) { die("Transaksi tidak ditemukan!"); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Transaksi - KopiKuy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <h2><i class="fa-solid fa-mug-hot"></i> KopiKuy Admin</h2>
        <div>
            <a href="riwayat.php"><i class="fa-solid fa-arrow-left"></i> Kembali ke Riwayat</a>
        </div>
    </div>

    <div class="container" style="max-width: 600px;">
        <h3 style="margin-bottom: 25px; font-size: 24px; color: var(--dark); border-bottom: 2px solid #edf2f7; padding-bottom: 10px;">
            <i class="fa-solid fa-pen-to-square" style="color: #f39c12;"></i> Edit Transaksi: <?= $trx['no_struk'] ?>
        </h3>

        <?php if(isset($error)): ?>
            <div style="background: #fee2e2; color: #e74c3c; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: bold;">
                <i class="fa-solid fa-triangle-exclamation"></i> <?= $error ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" style="background: white; padding: 20px; border-radius: 12px; box-shadow: var(--shadow-soft);">
            <input type="hidden" name="id" value="<?= $trx['id'] ?>">

            <div class="form-group">
                <label>No. Struk (Tidak bisa diubah)</label>
                <input type="text" value="<?= $trx['no_struk'] ?>" readonly style="background: #f8fafc; color: #7f8c8d;">
            </div>

            <div class="form-group">
                <label>Tanggal & Waktu Transaksi</label>
                <input type="datetime-local" name="tanggal" required value="<?= date('Y-m-d\TH:i', strtotime($trx['tanggal'])) ?>">
            </div>

            <div class="form-group">
                <label>Total Belanja (Rp)</label>
                <input type="number" name="total" value="<?= $trx['total'] ?>" readonly style="background: #f8fafc; color: var(--primary); font-weight: bold;">
                <small style="color: #7f8c8d; font-size: 12px;">*Total tidak bisa diubah karena terikat dengan item menu di struk.</small>
            </div>

            <div class="form-group">
                <label>Nominal Uang Tunai / Bayar (Rp)</label>
                <input type="number" name="bayar" required value="<?= $trx['bayar'] ?>" style="border-color: #27ae60; font-weight: bold; color: #27ae60;">
            </div>

            <div style="margin-top: 30px; display: flex; gap: 15px;">
                <button type="submit" name="update_trx" class="btn-action" style="background: #f39c12; color: white; padding: 15px; width: 100%; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-floppy-disk"></i> Update Data Transaksi
                </button>
            </div>
        </form>
    </div>
</body>
</html>