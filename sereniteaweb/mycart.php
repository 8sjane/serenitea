<?php
session_start();

// Check login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
$username = $_SESSION['user'];
require 'userdash.php';

// Initialize cart session
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle removing items
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    unset($_SESSION['cart'][$remove_id]);
    echo "<script>alert('Item removed from cart!'); window.location='mycart.php';</script>";
    exit();
}
?>

<div class="main-content">
    <h3>My Cart</h3>
    <p>Review the drinks you’ve added to your shopping cart. You can remove items or proceed to checkout anytime.</p>

    <?php if (empty($_SESSION['cart'])): ?>
        <p>Your cart is currently empty.<a href="ordermenu.php" class="shop-btn"><i class="bi bi-cup-hot"></i> Shop Now</a></p>
    <?php else: ?>
        <div class="cart-list">
            <?php 
            $total = 0;
            foreach ($_SESSION['cart'] as $id => $item):
                $subtotal = $item['price'] * $item['quantity'];
                $total += $subtotal;
            ?>
            <div class="cart-item">
                <img src="<?= htmlspecialchars($item['image']); ?>" alt="<?= htmlspecialchars($item['name']); ?>">
                <div class="cart-details">
                    <h4><?= htmlspecialchars($item['name']); ?></h4>
                    <p>Price: ₱<?= number_format($item['price'],2); ?></p>
                    <p>Quantity: <?= $item['quantity']; ?></p>
                    <p>Subtotal: ₱<?= number_format($subtotal,2); ?></p>
                    <a href="mycart.php?remove=<?= $id; ?>" class="remove-btn"><i class="bi bi-trash"></i> Remove</a>
                    <a href="checkout.php" class="checkout-btn"><i class="bi bi-check"></i> Checkout</a>
                </div>
            </div>
            <?php endforeach; ?>
            
            <div class="cart-total">
                <h4>Total: ₱<?= number_format($total,2); ?></h4>
                <a href="checkout.php" class="checkoutall-btn"><i class="bi bi-bag-check"></i> Checkout all</a>
            </div>
        </div>
    <?php endif; ?>
</div>
</div>

<?php require 'footer.php'; ?>

<style>
.cart-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
    margin-top: 20px;
}

.cart-item {
    display: flex;
    background-color: #fffaf3;
    border-radius: 12px;
    padding: 15px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.03);
    align-items: center;
}

.cart-item img {
    width: 80px;
    height: 80px;
    border-radius: 10px;
    object-fit: cover;
    margin-right: 15px;
}

.cart-details h4 {
    margin: 0 0 5px 0;
    color: #4a3c2a;
}

.cart-details p {
    margin: 3px 0;
    color: #6c584c;
    font-size: 0.9rem;
}

.remove-btn {
    background-color: #c74e3a;
    color: #fff;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 0.85rem;
    text-decoration: none;
    transition: 0.3s;
    display: inline-block;
    margin-top: 8px;
}

.remove-btn:hover {
    background-color: #a83a2d;
}

.shop-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #8e6d50;
    color: #fff;
    padding: 10px 18px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.95rem;
    text-decoration: none;
    box-shadow: 0 2px 1px rgba(0,0,0,0.1);
    transition: 0.25s ease;
}

.checkout-btn {
    background-color: green;
    color: #fff;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 0.85rem;
    text-decoration: none;
    transition: 0.3s;
    display: inline-block;
    margin-top: 8px;
}

.checkout-btn:hover {
    background-color: green;
}

.cart-total {
    margin-top: 20px;
    text-align: right;
    font-weight: 600;
    color: #4a3c2a;
}

.checkoutall-btn {
    background-color: #a98c6d;
    color: #fff;
    border: none;
    padding: 12px 25px;
    border-radius: 8px;
    font-weight: 600;
    transition: 0.3s;
    display: inline-block;
    margin-top: 10px;
}

.checkoutall-btn:hover {
    background-color: #8b6b4c;
}
</style> unselected during checckout will remain in mycart