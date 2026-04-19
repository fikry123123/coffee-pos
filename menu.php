<?php
require 'config.php';

// Proses Tambah/Edit Menu
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_menu'])) {
    $nama = $_POST['nama_menu'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];
    $id = $_POST['id'] ?? '';
    
    $gambar = '';
    
    // Proses Upload Gambar
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['gambar']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $gambar = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['gambar']['tmp_name'], 'uploads/' . $gambar);
        }
    }

    if (!empty($id)) {
        // Logika Update
        if ($gambar != '') {
            // Hapus gambar lama jika ada gambar baru
            $stmt = $pdo->prepare("SELECT gambar FROM menus WHERE id=?");
            $stmt->execute([$id]);
            $old_img = $stmt->fetchColumn();
            if ($old_img && file_exists('uploads/'.$old_img)) {
                unlink('uploads/'.$old_img);
            }
            $stmt = $pdo->prepare("UPDATE menus SET nama_menu=?, harga=?, kategori=?, gambar=? WHERE id=?");
            $stmt->execute([$nama, $harga, $kategori, $gambar, $id]);
        } else {
            // Update tanpa ganti gambar
            $stmt = $pdo->prepare("UPDATE menus SET nama_menu=?, harga=?, kategori=? WHERE id=?");
            $stmt->execute([$nama, $harga, $kategori, $id]);
        }
    } else {
        // Logika Insert
        $stmt = $pdo->prepare("INSERT INTO menus (nama_menu, harga, kategori, gambar) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nama, $harga, $kategori, $gambar]);
    }
    header("Location: menu.php");
    exit();
}

// Proses Hapus
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    // Hapus file fisik gambar dulu
    $stmt = $pdo->prepare("SELECT gambar FROM menus WHERE id=?");
    $stmt->execute([$id]);
    $img = $stmt->fetchColumn();
    if ($img && file_exists('uploads/'.$img)) {
        unlink('uploads/'.$img);
    }
    
    $stmt = $pdo->prepare("DELETE FROM menus WHERE id=?");
    $stmt->execute([$id]);
    header("Location: menu.php");
    exit();
}

$stmt = $pdo->query("SELECT * FROM menus ORDER BY id DESC");
$menus = $stmt->fetchAll(PDO::FETCH_ASSOC);

$edit_data = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM menus WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Menu - KopiKuy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container">
        <h3 style="margin-bottom: 25px; font-size: 24px; color: var(--dark); border-bottom: 2px solid #edf2f7; padding-bottom: 10px;">
            <i class="fa-solid <?= $edit_data ? 'fa-pen-to-square' : 'fa-circle-plus' ?>" style="color: var(--primary);"></i> 
            <?= $edit_data ? 'Edit Menu' : 'Tambah Menu Baru' ?>
        </h3>
        
        <form action="menu.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $edit_data['id'] ?? '' ?>">
            
            <div class="form-group">
                <label>Nama Menu</label>
                <input type="text" name="nama_menu" placeholder="Contoh: Caramel Macchiato" required value="<?= $edit_data['nama_menu'] ?? '' ?>">
            </div>
            
            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" placeholder="Contoh: 25000" required value="<?= $edit_data['harga'] ?? '' ?>">
            </div>
            
            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori">
                    <option value="Kopi" <?= (isset($edit_data['kategori']) && $edit_data['kategori'] == 'Kopi') ? 'selected' : '' ?>>Kopi</option>
                    <option value="Non-Kopi" <?= (isset($edit_data['kategori']) && $edit_data['kategori'] == 'Non-Kopi') ? 'selected' : '' ?>>Non-Kopi</option>
                    <option value="Snack" <?= (isset($edit_data['kategori']) && $edit_data['kategori'] == 'Snack') ? 'selected' : '' ?>>Snack</option>
                </select>
            </div>

            <div class="form-group">
                <label>Foto Menu <?= $edit_data ? '<span style="color: #e74c3c; font-size: 13px;">(Biarkan kosong jika tidak ganti foto)</span>' : '' ?></label>
                <input type="file" name="gambar" accept="image/*" <?= $edit_data ? '' : 'required' ?> style="padding: 10px;">
            </div>

            <div style="margin-top: 25px; display: flex; gap: 15px;">
                <button type="submit" name="save_menu" class="btn-action" style="background: linear-gradient(135deg, #27ae60, #2ecc71); color: white; padding: 12px 25px; border: none;">
                    <i class="fa-solid fa-floppy-disk"></i> <?= $edit_data ? 'Update Menu' : 'Simpan Menu' ?>
                </button>
                <?php if($edit_data): ?> 
                    <a href="menu.php" class="btn-action" style="background: #e74c3c; color: white; padding: 12px 25px;">
                        <i class="fa-solid fa-xmark"></i> Batal
                    </a> 
                <?php endif; ?>
            </div>
        </form>

        <h3 style="margin-top: 50px; font-size: 20px; margin-bottom: 20px; color: var(--dark); border-bottom: 2px solid #edf2f7; padding-bottom: 10px;">
            <i class="fa-solid fa-list-ul" style="color: var(--primary);"></i> Daftar Menu Tersedia
        </h3>
        <table>
            <tr>
                <th>Foto</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
            <?php foreach($menus as $m): ?>
            <tr style="transition: background 0.3s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                <td>
                    <?php if(!empty($m['gambar']) && file_exists('uploads/'.$m['gambar'])): ?>
                        <img src="uploads/<?= $m['gambar'] ?>" class="table-img" style="border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                    <?php else: ?>
                        <img src="https://images.unsplash.com/photo-1559525839-b184a4d698c7?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80" class="table-img" style="border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                    <?php endif; ?>
                </td>
                <td style="font-weight: 700; font-size: 16px;"><?= htmlspecialchars($m['nama_menu']) ?></td>
                <td>
                    <span style="background: rgba(211,84,0,0.1); color: var(--primary); font-weight: 600; padding: 6px 12px; border-radius: 20px; font-size: 13px;">
                        <?= htmlspecialchars($m['kategori']) ?>
                    </span>
                </td>
                <td style="color: var(--dark); font-weight: 800; font-size: 16px;">Rp <?= number_format($m['harga'], 0, ',', '.') ?></td>
                <td style="text-align: center;">
                    <a href="menu.php?edit=<?= $m['id'] ?>" class="btn-action" style="padding: 8px 15px; font-size: 13px; background: #f39c12; color: white;">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>
                    <a href="menu.php?delete=<?= $m['id'] ?>" class="btn-action" style="padding: 8px 15px; font-size: 13px; background: #e74c3c; color: white; margin-left: 5px;" onclick="return confirm('Yakin ingin menghapus menu ini beserta fotonya?')">
                        <i class="fa-solid fa-trash-can"></i> Hapus
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>