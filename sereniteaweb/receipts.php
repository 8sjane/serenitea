<?php
session_start();
require 'connect.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['user'];

// Handle Delete Receipt
if (isset($_POST['delete_receipt'])) {
    $receiptId = $_POST['receipt_id'];
    mysqli_query($con, "DELETE FROM receipts WHERE id='$receiptId' AND username='$username'");
    echo "<script>alert('Receipt deleted successfully!'); window.location='myreceipts.php';</script>";
    exit();
}

// Fetch user's saved receipts
$result = mysqli_query($con, "SELECT * FROM receipts WHERE username='$username' ORDER BY saved_at DESC");
?>

<?php require 'userdash.php'; ?>

<div class="main-content">
    <h3>Order History</h3>
    <p>View all your order history/saved receipts here.</p>

    <?php if (mysqli_num_rows($result) == 0): ?>
        <p>No saved receipts yet. <a href="ordermenu.php" class="shop-btn"><i class="bi bi-cup-hot"></i> Shop Now</a></p>
    <?php else: ?>
        <div class="order-list">
            <?php while($receipt = mysqli_fetch_assoc($result)):
                $orderData = json_decode($receipt['receipt_content'], true);
            ?>
                <div class="feature-card order-card">
                    <h4>Receipt #<?= $receipt['id'] ?> (Order #<?= $receipt['order_id'] ?>)</h4>
                    <p><strong>Date Saved:</strong> <?= htmlspecialchars($receipt['saved_at']) ?></p>
                    <p><strong>Name:</strong> <?= htmlspecialchars($orderData['fullname'] ?? '-') ?></p>
                    <p><strong>Address:</strong> <?= htmlspecialchars($orderData['address'] ?? '-') ?></p>
                    <p><strong>Payment:</strong> <?= htmlspecialchars($orderData['payment_method'] ?? '-') ?></p>
                    <p><strong>Delivery:</strong> <?= htmlspecialchars($orderData['delivery_option'] ?? '-') ?></p>
                    <p><strong>Total:</strong> ₱<?= number_format($orderData['total_amount'] ?? 0, 2) ?></p>
                    <p><strong>Status:</strong> <?= htmlspecialchars($orderData['status'] ?? '-') ?></p>

                    <hr>

                    <form method="POST" class="d-flex gap-2">
                        <input type="hidden" name="receipt_id" value="<?= $receipt['id'] ?>">

                        <!-- Delete Receipt -->
                        <button type="submit" name="delete_receipt" class="btn btn-danger btn-sm" onclick="return confirm('Delete this receipt?');">
                            <i class="bi bi-trash"></i> Delete
                        </button>

                    </form>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>
</div>

<?php require 'footer.php'; ?>

<style>
.order-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: 10px;
    align-items: flex-start;
}

.order-card {
    background-color: #fff;
    border-radius: 12px;
    padding: 15px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    width: 280px;
    max-width: 100%;
}

.order-card h4 { color: #4a3c2a; font-size: 1.1rem; margin-bottom: 8px; }
.order-card p { color: #6c584c; margin: 3px 0; font-size: 0.9rem; }
.order-card hr { border-top: 1px dashed #ccc; margin: 8px 0; }

.order-card .btn { font-size: 0.8rem; }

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

.shop-btn:hover {
    background: #73563d;
    transform: translateY(-2px);
}

.shop-btn i {
    font-size: 1.1rem;
}
</style>
