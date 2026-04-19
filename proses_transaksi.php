<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cart_data = json_decode($_POST['cart_data'], true);
    
    // Ambil semua data dari Form Kasir
    $total_amount = $_POST['total_amount']; // Ini subtotal (harga murni)
    $pajak = $_POST['pajak'] ?? 0;
    $diskon = $_POST['diskon'] ?? 0;
    $grand_total = $_POST['grand_total']; // Total setelah pajak & diskon
    $cash_amount = $_POST['cash_amount'];
    
    // Hitung kembalian dari Grand Total
    $change_amount = $cash_amount - $grand_total;
    
    // Generate No Struk unik
    $no_struk = 'TRX-' . date('Ymd-His');

    try {
        $pdo->beginTransaction();

        // 1. Insert ke tabel transactions
        // PASTIKAN ANDA SUDAH MENJALANKAN QUERY ALTER TABLE DI PHPMYADMIN SEBELUMNYA!
        $stmt = $pdo->prepare("INSERT INTO transactions (no_struk, total, diskon, pajak, grand_total, bayar, kembalian) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$no_struk, $total_amount, $diskon, $pajak, $grand_total, $cash_amount, $change_amount]);
        $transaction_id = $pdo->lastInsertId();

        // 2. Insert ke tabel transaction_details
        $stmt_detail = $pdo->prepare("INSERT INTO transaction_details (transaction_id, menu_id, qty, catatan, subtotal) VALUES (?, ?, ?, ?, ?)");
        
        foreach ($cart_data as $item) {
            $subtotal_item = $item['price'] * $item['qty'];
            $stmt_detail->execute([
                $transaction_id, 
                $item['id'], 
                $item['qty'], 
                $item['note'], 
                $subtotal_item
            ]);
        }

        $pdo->commit();
        
        // Redirect ke halaman cetak struk
        header("Location: struk.php?id=" . $transaction_id);
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Gagal memproses transaksi: " . $e->getMessage());
    }
} else {
    header("Location: index.php");
    exit();
}
?>