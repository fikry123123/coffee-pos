<?php
require 'config.php';
$stmt = $pdo->query("SELECT * FROM menus ORDER BY kategori, nama_menu");
$menus = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>POS KopiKuy - Kasir</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="pos-container">
        <div class="menu-section">
            
            <div class="category-filter">
                <button class="filter-btn active" onclick="filterCategory('Semua', this)">
                    <i class="fa-solid fa-border-all"></i> Semua Menu
                </button>
                <button class="filter-btn" onclick="filterCategory('Kopi', this)">
                    <i class="fa-solid fa-mug-saucer"></i> Kopi
                </button>
                <button class="filter-btn" onclick="filterCategory('Non-Kopi', this)">
                    <i class="fa-solid fa-glass-water"></i> Non-Kopi
                </button>
                <button class="filter-btn" onclick="filterCategory('Snack', this)">
                    <i class="fa-solid fa-cookie-bite"></i> Snack
                </button>
            </div>

            <div class="menu-grid" id="menu-grid">
                <?php foreach($menus as $menu): ?>
                <?php 
                    $img_src = (!empty($menu['gambar']) && file_exists('uploads/'.$menu['gambar'])) 
                               ? 'uploads/'.$menu['gambar'] 
                               : 'https://images.unsplash.com/photo-1559525839-b184a4d698c7?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80'; 
                ?>
                <div class="menu-card" data-kategori="<?= htmlspecialchars($menu['kategori']) ?>" onclick="addToCart(<?= $menu['id'] ?>, '<?= addslashes($menu['nama_menu']) ?>', <?= $menu['harga'] ?>)">
                    <div class="menu-img-container">
                        <img src="<?= $img_src ?>" alt="<?= htmlspecialchars($menu['nama_menu']) ?>">
                    </div>
                    <div class="menu-info">
                        <h4><?= htmlspecialchars($menu['nama_menu']) ?></h4>
                        <p>Rp <?= number_format($menu['harga'], 0, ',', '.') ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="cart-section">
            <div class="cart-header">
                <i class="fa-solid fa-basket-shopping"></i>
                <h3>Pesanan Saat Ini</h3>
            </div>
            <div class="cart-items" id="cart-items">
                </div>
            
            <form action="proses_transaksi.php" method="POST" id="checkout-form" class="payment-section">
                
                <div class="calculation-box" style="font-size: 14px; color: #7f8c8d; margin-bottom: 15px; border-bottom: 1px dashed #ddd; padding-bottom: 10px;">
                    <div style="display: flex; justify-content: space-between;">
                        <span>Subtotal:</span>
                        <span id="display-subtotal" style="font-weight: 600;">Rp 0</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-top: 5px;">
                        <span>Pajak (10%):</span>
                        <span id="display-pajak" style="font-weight: 600;">Rp 0</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-top: 5px; color: #e74c3c;">
                        <span>Potongan Diskon:</span>
                        <div style="display: flex; align-items: center;">
                            - Rp <input type="number" name="diskon_input" id="diskon_input" value="0" onkeyup="renderCart()" onchange="renderCart()" style="width: 80px; border: none; border-bottom: 1px solid #ccc; outline: none; text-align: right; color: #e74c3c; font-weight: bold; background: transparent; font-family: inherit;">
                        </div>
                    </div>
                </div>

                <div class="total-row">
                    <span>Total Akhir:</span>
                    <span id="total-price">Rp 0</span>
                </div>
                
                <input type="hidden" name="cart_data" id="cart_data">
                <input type="hidden" name="total_amount" id="subtotal_val"> <input type="hidden" name="pajak" id="pajak_val">
                <input type="hidden" name="diskon" id="diskon_val">
                <input type="hidden" name="grand_total" id="grand_total_val">
                
                <input type="number" name="cash_amount" id="cash_amount" class="payment-input" placeholder="Rp Nominal Tunai" required min="0">
                <button type="submit" class="btn-pay" onclick="return processCheckout()">
                    <i class="fa-solid fa-print"></i> Proses & Cetak Struk
                </button>
            </form>
        </div>
    </div>
    
    <script>
        // --- LOGIKA FILTER KATEGORI ---
        function filterCategory(category, element) {
            let buttons = document.querySelectorAll('.filter-btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            element.classList.add('active');

            let cards = document.querySelectorAll('.menu-card');
            cards.forEach(card => {
                let cardCategory = card.getAttribute('data-kategori');
                if (category === 'Semua' || cardCategory === category) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // --- LOGIKA KERANJANG & KALKULASI PAJAK ---
        let cart = [];

        function addToCart(id, name, price) {
            let existingItem = cart.find(item => item.id === id);
            if (existingItem) {
                existingItem.qty += 1;
            } else {
                cart.push({ id: id, name: name, price: price, qty: 1, note: '' });
            }
            renderCart();
        }

        function updateQty(index, qty) {
            qty = parseInt(qty);
            if (qty <= 0) {
                cart.splice(index, 1);
            } else {
                cart[index].qty = qty;
            }
            renderCart();
        }

        function updateNote(index, note) {
            cart[index].note = note;
        }

        function renderCart() {
            let cartContainer = document.getElementById('cart-items');
            cartContainer.innerHTML = '';
            let subtotal = 0;

            cart.forEach((item, index) => {
                let itemSubtotal = item.price * item.qty;
                subtotal += itemSubtotal;

                cartContainer.innerHTML += `
                    <div class="cart-item">
                        <div class="cart-item-header">
                            <span>${item.name}</span>
                            <span style="color: #d35400;">Rp ${itemSubtotal.toLocaleString('id-ID')}</span>
                        </div>
                        <div class="cart-controls">
                            <button type="button" class="btn-remove" onclick="updateQty(${index}, 0)"><i class="fa-solid fa-trash-can"></i></button>
                            <input type="number" value="${item.qty}" min="1" onchange="updateQty(${index}, this.value)">
                            <span style="font-size: 13px; color:#7f8c8d;">x Rp ${item.price.toLocaleString('id-ID')}</span>
                        </div>
                        <input type="text" class="cart-note" placeholder="Catatan (mis: Less ice, extra shot...)" value="${item.note}" onkeyup="updateNote(${index}, this.value)">
                    </div>
                `;
            });

            // Perhitungan Pajak & Diskon
            let pajak = subtotal * 0.10; // Pajak 10%
            let diskonInputVal = document.getElementById('diskon_input').value;
            let diskon = diskonInputVal === '' ? 0 : parseInt(diskonInputVal);
            
            // Cegah error NaN
            if (isNaN(diskon)) diskon = 0;
            
            let grandTotal = subtotal + pajak - diskon;
            
            // Mencegah Grand Total Minus
            if (grandTotal < 0) grandTotal = 0;

            // Update UI Tampilan Angka
            document.getElementById('display-subtotal').innerText = `Rp ${subtotal.toLocaleString('id-ID')}`;
            document.getElementById('display-pajak').innerText = `Rp ${pajak.toLocaleString('id-ID')}`;
            document.getElementById('total-price').innerText = `Rp ${grandTotal.toLocaleString('id-ID')}`;
            
            // Update Input Hidden untuk PHP
            document.getElementById('subtotal_val').value = subtotal;
            document.getElementById('pajak_val').value = pajak;
            document.getElementById('diskon_val').value = diskon;
            document.getElementById('grand_total_val').value = grandTotal;
        }

        function processCheckout() {
            if (cart.length === 0) {
                alert("Keranjang masih kosong, pilih menu dulu ya!");
                return false;
            }
            let cash = parseInt(document.getElementById('cash_amount').value);
            let grandTotal = parseInt(document.getElementById('grand_total_val').value);
            
            if (isNaN(cash) || cash < grandTotal) {
                alert("Uang tunai kurang dari total akhir tagihan (Rp " + grandTotal.toLocaleString('id-ID') + ")!");
                return false;
            }
            document.getElementById('cart_data').value = JSON.stringify(cart);
            return true;
        }
    </script>
</body>
</html>