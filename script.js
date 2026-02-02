let cart = [];

function addToCart() {
    const name = document.getElementById('itemName').value.trim();
    const price = parseFloat(document.getElementById('price').value);
    const qty = parseInt(document.getElementById('quantity').value);

    if (!name || isNaN(price) || isNaN(qty) || qty < 1) {
        alert("Please fill all fields correctly!");
        return;
    }

    const total = price * qty;
    cart.push({ name, price, qty, total });

    updateCartDisplay();
    clearForm();
}

function updateCartDisplay() {
    const tbody = document.getElementById('cartBody');
    tbody.innerHTML = '';
    let grandTotal = 0;

    cart.forEach((item, index) => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${item.name}</td>
            <td>₱${item.price.toFixed(2)}</td>
            <td>${item.qty}</td>
            <td>₱${item.total.toFixed(2)}</td>
            <td><button onclick="removeItem(${index})">Remove</button></td>
        `;
        tbody.appendChild(row);
        grandTotal += item.total;
    });

    document.getElementById('grandTotal').textContent = grandTotal.toFixed(2);
}

function removeItem(index) {
    cart.splice(index, 1);
    updateCartDisplay();
}

function clearForm() {
    document.getElementById('itemName').value = '';
    document.getElementById('price').value = '';
    document.getElementById('quantity').value = '1';
}

async function recordSale() {
    if (cart.length === 0) {
        alert("Cart is empty!");
        return;
    }

    if (!confirm("Record this sale and print receipt?")) return;

    try {
        const response = await fetch('save_sale.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(cart)
        });

        const result = await response.json();

        if (result.success) {
            alert("Sale recorded successfully!");
            
            // Open receipt with the group identifier
            const url = `receipt.php?group=${encodeURIComponent(result.receipt_group)}`;
            window.open(url, '_blank', 'width=450,height=600,scrollbars=yes');
            
            cart = [];
            updateCartDisplay();
        } else {
            alert("Error: " + (result.error || "Unknown error"));
        }
    } catch (err) {
        alert("Connection error: " + err.message);
    }
}