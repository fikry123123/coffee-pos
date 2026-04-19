let cart = [];

function addToCart(id, name, price) {
    // Cek apakah item sudah ada di keranjang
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
    let total = 0;

    cart.forEach((item, index) => {
        let subtotal = item.price * item.qty;
        total += subtotal;

        cartContainer.innerHTML += `
            <div class="cart-item">
                <div class="cart-item-header">
                    <span>${item.name}</span>
                    <span>Rp ${subtotal.toLocaleString('id-ID')}</span>
                </div>
                <div class="cart-controls">
                    <button class="btn-remove" onclick="updateQty(${index}, 0)">X</button>
                    <input type="number" value="${item.qty}" min="1" onchange="updateQty(${index}, this.value)">
                    <span>x Rp ${item.price.toLocaleString('id-ID')}</span>
                </div>
                <input type="text" class="cart-note" placeholder="Catatan (mis: Less sugar)" value="${item.note}" onkeyup="updateNote(${index}, this.value)">
            </div>
        `;
    });

    document.getElementById('total-price').innerText = `Rp ${total.toLocaleString('id-ID')}`;
    document.getElementById('total_amount').value = total;
}

function processCheckout() {
    if (cart.length === 0) {
        alert("Keranjang kosong!");
        return false;
    }
    
    let cash = parseInt(document.getElementById('cash_amount').value);
    let total = parseInt(document.getElementById('total_amount').value);
    
    if (isNaN(cash) || cash < total) {
        alert("Uang tunai kurang!");
        return false;
    }

    // Masukkan data array JS ke dalam input hidden berbentuk JSON
    document.getElementById('cart_data').value = JSON.stringify(cart);
    return true;
}