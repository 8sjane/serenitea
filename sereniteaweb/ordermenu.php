<?php
session_start();
require 'connect.php';

// --- CART FUNCTIONALITY ---
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

function add_to_cart($name, $image, $price, $quantity = 1) {
    $id = md5($name . rand());
    $_SESSION['cart'][$id] = [
        'name' => $name,
        'image' => $image,
        'price' => $price,
        'quantity' => $quantity
    ];
}

if (isset($_POST['add_to_cart']) || isset($_POST['order_now'])) {
    $name = $_POST['product_name'];
    $image = $_POST['product'];
    $price = $_POST['price'] ?? 0;
    $quantity = max(1, intval($_POST['quantity'] ?? 1));

    add_to_cart($name, $image, $price, $quantity);

    if (isset($_POST['order_now'])) {
        header("Location: checkout.php");
        exit();
    } else {
        echo "<script>alert('Added $quantity x $name to cart!'); window.location='ordermenu.php';</script>";
        exit();
    }
}

if (isset($_SESSION['admin'])) {
    require 'admindash.php';
} else {
    require 'userdash.php';
}

// --- FETCH MENU FROM DATABASE ---
$result = mysqli_query($con, "SELECT * FROM menu WHERE status != 'Unavailable' ORDER BY id DESC");

?>

<div class="main-content">
    <h3>Our Menu</h3>
    <p>Select your drink and enjoy!</p>

    <div class="products-grid">
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="product-card">
                <img src="products/<?= htmlspecialchars($row['product']); ?>" alt="<?= htmlspecialchars($row['product_name']); ?>">
                <h4><?= htmlspecialchars($row['product_name']); ?></h4>
                <p><strong>₱<?= number_format($row['price'], 2); ?></strong></p>

                <form method="post" class="order-form">
                    <input type="number" name="quantity" value="1" min="1" class="quantity-input">
                    <input type="hidden" name="product_name" value="<?= htmlspecialchars($row['product_name']); ?>">
                    <input type="hidden" name="product" value="products/<?= htmlspecialchars($row['product']); ?>">
                    <input type="hidden" name="price" value="<?= htmlspecialchars($row['price']); ?>">

                    <div class="btn-group">
                        <button type="submit" name="add_to_cart" class="btn-add"><i class="bi bi-cart"></i> Add to Cart</button>
                        <button type="submit" name="order_now" class="btn-order"><i class="bi bi-bag-heart"></i> Order Now</button>
                    </div>
                </form>
            </div>
        <?php endwhile; ?>
    </div>
</div>
</div>
<?php require 'footer.php'; ?>
 <style>
   /* === PRODUCT GRID CONTAINER === */
.products-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); /* smaller cards */
  gap: 20px;
  margin: 20px auto;
  width: 100%;
  max-width: 800px; /* container won’t stretch too wide */

}

/* === PRODUCT CARD === */
.product-card {
  background: #fff;  
  padding: 12px;
  box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
  text-align: center;
  width: 100%;
  max-width: 200px; /* smaller width for each card */
  border-radius: 12px;
  transition: transform 0.3s ease;
}

.product-card img {
  width: 100%;
  height: 150px; /* slightly smaller image */
  object-fit: cover;
  border-radius: 8px;
}

.product-card h4 {
  margin: 8px 0;
  font-size: 0.95rem;
  color: #4a3729;
}

.btn-group {
  display: flex;
  justify-content: center;
  gap: 6px;
  margin-top: 5px;
}

.btn-add,
.btn-order {
  background: #a98c6d;
  color: #fff;
  border: none;
  border-radius: 6px;
  padding: 6px 10px;
  font-size: 0.85rem;
  cursor: pointer;
  transition: 0.3s;
}

.btn-add:hover,
.btn-order:hover {
  background: #8b6b4c;
}

.quantity-input {
  width: 50px;
  padding: 4px;
  margin-bottom: 5px;
  text-align: center;
  border: 1px solid #d4a373;
  border-radius: 5px;
}
/* === PRODUCT GRID CONTAINER === */
.products-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); /* smaller cards */
  gap: 20px;
  margin: 25px auto;
  width: 100%;
  max-width: 960px; /* container won’t stretch too wide */
  justify-items: center;
}

/* === PRODUCT CARD === */
.product-card {
  background: #fff;  
  padding: 12px;
  box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
  text-align: center;
  width: 100%;
  max-width: 200px; /* smaller width for each card */
  border-radius: 12px;
  transition: transform 0.3s ease;
}

.product-card img {
  width: 100%;
  height: 150px; /* slightly smaller image */
  object-fit: cover;
  border-radius: 8px;
}

.product-card h4 {
  margin: 8px 0;
  font-size: 0.95rem;
  color: #4a3729;
}

.btn-group {
  display: flex;
  justify-content: center;
  gap: 6px;
  margin-top: 5px;
}

.btn-add,
.btn-order {
  background: #a98c6d;
  color: #fff;
  border: none;
  border-radius: 6px;
  padding: 6px 10px;
  font-size: 0.85rem;
  cursor: pointer;
  transition: 0.3s;
}

.btn-add:hover,
.btn-order:hover {
  background: #8b6b4c;
}

.quantity-input {
  width: 50px;
  padding: 4px;
  margin-bottom: 5px;
  text-align: center;
  border: 1px solid #d4a373;
  border-radius: 5px;
}
    
/* Responsive */
@media (max-width: 768px) {
    .products-grid {
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 15px;
    }
    .quantity-input {
        width: 100%;
    }
}

 </style>