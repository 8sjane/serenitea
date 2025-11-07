<?php
session_start();
require 'connect.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['user'];

// Fetch last order for prefill
$lastOrderQuery = "SELECT fullname, address FROM orders WHERE username='$username' ORDER BY id DESC LIMIT 1";
$lastOrderResult = mysqli_query($con, $lastOrderQuery);
$lastOrder = mysqli_fetch_assoc($lastOrderResult);

// ✅ Update cart quantities before processing
if (isset($_POST['quantities'])) {
    foreach ($_POST['quantities'] as $item_id => $new_qty) {
        if (isset($_SESSION['cart'][$item_id])) {
            $_SESSION['cart'][$item_id]['quantity'] = max(1, intval($new_qty));
        }
    }
}

// ✅ Place Order Logic
if (isset($_POST['place_order'])) {

    if (!isset($_POST['selected_items']) || empty($_POST['selected_items'])) {
        echo "<script>alert('Please select at least one item to order.'); history.back();</script>";
        exit();
    }

    $selected_items = $_POST['selected_items'];

    // ✅ Build selected checkout cart
    $checkout_cart = [];
    foreach ($selected_items as $item_id) {
        if (isset($_SESSION['cart'][$item_id])) {
            $checkout_cart[$item_id] = $_SESSION['cart'][$item_id];
        }
    }

    // ✅ Customer details
    $name = $_POST['name'];
    $address = $_POST['address'];
    $payment = $_POST['payment'];
    $delivery = $_POST['delivery'];

    // ✅ Compute total only from selected items
    $total_amount = 0;
    foreach ($checkout_cart as $item) {
        $total_amount += $item['price'] * $item['quantity'];
    }

    // ✅ Insert into orders table
    mysqli_query($con, "INSERT INTO orders (username, fullname, address, payment_method, delivery_option, total_amount, status) 
    VALUES ('$username', '$name', '$address', '$payment', '$delivery', '$total_amount', 'Pending')");

    $order_id = mysqli_insert_id($con);

    // ✅ Insert selected items into order_items table
    foreach ($checkout_cart as $cart_item) {
        $product_name = $cart_item['name'];
        $price = $cart_item['price'];
        $quantity = $cart_item['quantity'];
        $subtotal = $price * $quantity;

        mysqli_query($con, "INSERT INTO order_items (order_id, product_name, price, quantity, subtotal) 
        VALUES ('$order_id', '$product_name', '$price', '$quantity', '$subtotal')");
    }

    // ✅ Remove only purchased items from cart
    foreach ($selected_items as $item_id) {
        unset($_SESSION['cart'][$item_id]);
    }

    echo "<script>alert('Order placed successfully!'); window.location='myorder.php';</script>";
    exit();
}

require 'userdash.php';
?>

<div class="main-content">
    <h3>Checkout</h3>
    <p>Review your cart, select items to order, adjust quantities, and confirm your details.</p>
    <hr>

    <form method="POST" class="checkout-form">
        <h4>Your Cart:</h4>

        <?php foreach ($_SESSION['cart'] as $id => $item): ?>
            <div class="checkout-item">
                <input type="checkbox" name="selected_items[]" value="<?= $id ?>" checked class="item-select">
                <img src="<?= $item['image'] ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                <p><?= htmlspecialchars($item['name']) ?> - ₱<?= number_format($item['price'],2) ?></p>
                <label>Qty:</label>
                <input type="number" name="quantities[<?= $id ?>]" value="<?= $item['quantity'] ?>" min="1" class="qty-input">
            </div>
        <?php endforeach; ?>

        <div class="checkout-total">
            <h4>Total: ₱<span id="total-amount">
                <?php 
                    $total = 0;
                    foreach ($_SESSION['cart'] as $item) $total += $item['price'] * $item['quantity']; 
                    echo number_format($total,2);
                ?>
            </span></h4>
        </div>

        <label>Full Name</label>
        <input type="text" name="name" required value="<?= htmlspecialchars($lastOrder['fullname'] ?? '') ?>">

        <label>Address</label>
        <textarea name="address" required><?= htmlspecialchars($lastOrder['address'] ?? '') ?></textarea>

        <label>Payment Method</label>
        <select name="payment">
            <option value="Cash on Delivery">Cash on Delivery</option>
            <option value="GCash">GCash</option>
        </select>

        <label>Delivery Option</label>
        <select name="delivery">
            <option value="Pickup">Pickup</option>
            <option value="Delivery">Delivery</option>
        </select>

        <button type="submit" name="place_order" class="checkout-btn">
            <i class="bi bi-bag-check"></i> Place Order
        </button>
    </form>
</div>
</div>

<script>
// ✅ Fix JS selector to match selected_items[]
function updateTotal() {
    let total = 0;
    <?php foreach ($_SESSION['cart'] as $id => $item): ?>
        const checkbox = document.querySelector('input[name="selected_items[]"][value="<?= $id ?>"]');
        const qty = document.querySelector('input[name="quantities[<?= $id ?>]"]');
        if (checkbox.checked){
            total += parseFloat(<?= $item['price'] ?>) * parseInt(qty.value);
        }
    <?php endforeach; ?>
    document.getElementById('total-amount').innerText = total.toFixed(2);
}

document.querySelectorAll('.qty-input, .item-select').forEach(elem => {
    elem.addEventListener('input', updateTotal);
    elem.addEventListener('change', updateTotal);
});
</script>

<style>


.checkout-card {
    background-color: #fff;
    border-radius: 15px;
    padding: 25px;
    max-width: 500px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
    margin: 20px auto;
}

.checkout-form label {
    display: block;
    font-weight: 600;
    margin: 10px 0 5px;
    color: #4a3c2a;
}

.checkout-form input,
.checkout-form textarea,
.checkout-form select {
    width: 100%;
    padding: 10px 12px;
    border-radius: 8px;
    border: 1px solid #d4a373;
    font-size: 0.95rem;
    margin-bottom: 10px;
    box-sizing: border-box;
}

.checkout-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px;
    background-color: #fffaf3;
    border-radius: 10px;
    box-shadow: 0 1px 6px rgba(0,0,0,0.05);
    margin-bottom: 12px;
}

.checkout-item img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
}

.item-select {
    transform: scale(1.2);
}

.qty-input {
    width: 60px;
    padding: 5px;
    border-radius: 6px;
    border: 1px solid #d4a373;
    text-align: center;
}

.checkout-total h4 {
    text-align: right;
    color: #4a3c2a;
    font-size: 1.1rem;
    margin-top: 15px;
}

.checkout-btn {
    width: 100%;
    padding: 12px;
    margin-top: 15px;
    background-color: #a98c6d;
    color: #fff;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

.checkout-btn:hover {
    background-color: #8b6b4c;
}

/* Responsive */
@media (max-width: 768px) {
    .checkout-item {
        flex-direction: column;
        align-items: flex-start;
    }
    .qty-input {
        width: 100%;
    }
    .checkout-card {
        padding: 20px;
    }
    .checkout-total h4 {
        text-align: left;
    }
}
</style>

