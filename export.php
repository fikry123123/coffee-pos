<?php
require 'config.php';

// Set header agar browser mengunduh file sebagai Excel (.xls)
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Keuangan_KopiKuy_".date('d-M-Y').".xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        table { border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; }
        th { background-color: #d35400; color: #ffffff; font-weight: bold; border: 1px solid #000000; padding: 8px; text-align: center; }
        td { border: 1px solid #000000; padding: 5px; vertical-align: middle; }
        
        /* KODE RAHASIA EXCEL: Memaksa angka memiliki pemisah ribuan (contoh: 10.000) tanpa merusak rumus SUM */
        .angka { text-align: right; mso-number-format:"\#\,\#\#0"; } 
        
        .tengah { text-align: center; }
        .judul { font-size: 20px; font-weight: bold; text-align: center; background-color: #ffffff; color: #000000; border: none; }
        .subjudul { text-align: center; color: #555555; background-color: #ffffff; border: none; }
    </style>
</head>
<body>
    
    <table>
        <tr>
            <td colspan="9" class="judul">LAPORAN KEUANGAN KOPIKUY</td>
        </tr>
        <tr>
            <td colspan="9" class="subjudul">Tanggal Unduh: <?= date('d F Y - H:i') ?> WIB</td>
        </tr>
        <tr>
            <th>ID</th>
            <th>Tanggal & Waktu</th>
            <th>No. Pesanan</th>
            <th>Subtotal (Rp)</th>
            <th>Diskon (Rp)</th>
            <th>Pajak 10% (Rp)</th>
            <th style="background-color: #27ae60;">Total Omzet (Rp)</th>
            <th>Tunai (Rp)</th>
            <th>Kembali (Rp)</th>
        </tr>
        
        <?php
        $query = "SELECT 
                    id, tanggal, no_struk, total, 
                    IFNULL(diskon, 0) as diskon, 
                    IFNULL(pajak, 0) as pajak, 
                    bayar
                  FROM transactions 
                  ORDER BY tanggal ASC";
                  
        $stmt = $pdo->query($query);
        $row_index = 4; 

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $subtotal = (int)$row['total'];
            $diskon = (int)$row['diskon'];
            $pajak = (int)$row['pajak'];
            $bayar = (int)$row['bayar'];
            ?>
            <tr>
                <td class="tengah"><?= $row['id'] ?></td>
                <td class="tengah"><?= date('d/m/Y H:i', strtotime($row['tanggal'])) ?></td>
                <td class="tengah"><?= $row['no_struk'] ?></td>
                <td class="angka"><?= $subtotal ?></td>
                <td class="angka"><?= $diskon ?></td>
                <td class="angka"><?= $pajak ?></td>
                <td class="angka" style="font-weight: bold;">=D<?= $row_index ?>-E<?= $row_index ?>+F<?= $row_index ?></td>
                <td class="angka"><?= $bayar ?></td>
                <td class="angka">=H<?= $row_index ?>-G<?= $row_index ?></td>
            </tr>
            <?php
            $row_index++;
        }
        
        $last_data_row = $row_index - 1;
        if($last_data_row < 4) { $last_data_row = 4; }
        ?>
        
        <tr>
            <th colspan="3" style="text-align: right; background-color: #2c3e50; color: white;">TOTAL KESELURUHAN :</th>
            <td class="angka" style="background-color: #2c3e50; color: white; font-weight: bold;">=SUM(D4:D<?= $last_data_row ?>)</td>
            <td class="angka" style="background-color: #2c3e50; color: white; font-weight: bold;">=SUM(E4:E<?= $last_data_row ?>)</td>
            <td class="angka" style="background-color: #2c3e50; color: white; font-weight: bold;">=SUM(F4:F<?= $last_data_row ?>)</td>
            <td class="angka" style="background-color: #27ae60; color: white; font-weight: bold;">=SUM(G4:G<?= $last_data_row ?>)</td>
            <td class="angka" style="background-color: #2c3e50; color: white; font-weight: bold;">=SUM(H4:H<?= $last_data_row ?>)</td>
            <td class="angka" style="background-color: #2c3e50; color: white; font-weight: bold;">=SUM(I4:I<?= $last_data_row ?>)</td>
        </tr>
    </table>

</body>
</html>