<?php
session_start();
require 'connect.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['user'];
require 'userdash.php';

function saveReceipt($con, $username, $orderId) {
    $orderQuery = mysqli_query($con, "SELECT * FROM orders WHERE id='$orderId' AND username='$username'");
    $order = mysqli_fetch_assoc($orderQuery);

    if ($order) {
        $receipt_content = json_encode($order);
        $saved_at = date('Y-m-d H:i:s');

        // Check if a receipt already exists (avoid duplicates)
        $check = mysqli_query($con, "SELECT id FROM receipts WHERE order_id='$orderId'");
        if (mysqli_num_rows($check) == 0) {
            mysqli_query($con, "INSERT INTO receipts (username, order_id, saved_at, receipt_content) 
                                VALUES ('$username', '$orderId', '$saved_at', '$receipt_content')");
        }
    }
}


// ================== HANDLE ACTIONS ==================

// Save receipt
if (isset($_POST['save_receipt'])) {
    $orderId = $_POST['order_id'];
    $orderQuery = mysqli_query($con, "SELECT * FROM orders WHERE id='$orderId' AND username='$username'");
    $order = mysqli_fetch_assoc($orderQuery);

    if ($order) {
        $receipt_content = json_encode($order);
        $saved_at = date('Y-m-d H:i:s');

        mysqli_query($con, "INSERT INTO receipts (username, order_id, saved_at, receipt_content) 
                            VALUES ('$username', '$orderId', '$saved_at', '$receipt_content')");
        echo "<script>alert('Receipt saved successfully!'); window.location='myorder.php';</script>";
        exit();
    }
}

// Delete order
if (isset($_POST['delete_order'])) {
    $orderId = $_POST['order_id'];
    mysqli_query($con, "DELETE FROM orders WHERE id='$orderId' AND username='$username' AND status='Cancelled'");
    echo "<script>alert('Order deleted successfully!'); window.location='myorder.php';</script>";
    exit();
}

// Cancel order
if (isset($_POST['cancel_order'])) {
    $orderId = $_POST['order_id'];
    mysqli_query($con, "UPDATE orders SET status='Cancelled' 
                        WHERE id='$orderId' AND username='$username' AND status IN ('Pending', 'Processing')");

    // Auto Save Receipt
    saveReceipt($con, $username, $orderId);

    echo "<script>alert('Order #$orderId has been cancelled.'); window.location='myorder.php';</script>";
    exit();
}


// Mark order as received
if (isset($_POST['order_received'])) {
    $orderId = $_POST['order_id'];
    mysqli_query($con, "UPDATE orders SET status='Completed' 
                        WHERE id='$orderId' AND username='$username' AND status IN ('Out for Delivery','Ready for Pickup')");

    // Auto Save Receipt
    saveReceipt($con, $username, $orderId);

    echo "<script>alert('Order #$orderId marked as received!'); window.location='myorder.php';</script>";
    exit();
}

// Fetch orders
$result = mysqli_query($con, "SELECT * FROM orders WHERE username='$username' ORDER BY id DESC");
?>

<div class="main-content">
    <h3>Order Details</h3>
    <p>View and manage your orders.</p>

    <?php if (mysqli_num_rows($result) == 0): ?>
        <p>No orders yet.</p>
        <a href="ordermenu.php" class="shop-btn"><i class="bi bi-cup-hot"></i> Shop Now</a>
    <?php else: ?>
        <div class="order-list">
            <?php while($order = mysqli_fetch_assoc($result)): ?>
                <div class="feature-card order-card">
                    <h4>Order #<?= $order['id'] ?></h4>
                    <p><strong>Name:</strong> <?= htmlspecialchars($order['fullname']) ?></p>
                    <p><strong>Address:</strong> <?= htmlspecialchars($order['address']) ?></p>
                    <p><strong>Payment:</strong> <?= htmlspecialchars($order['payment_method']) ?></p>
                    <p><strong>Delivery:</strong> <?= htmlspecialchars($order['delivery_option']) ?></p>
                    <p><strong>Date:</strong> <?= htmlspecialchars($order['order_date']) ?></p>
                    <p><strong>Total:</strong> ₱<?= number_format($order['total_amount'], 2) ?></p>
                    <p><strong>Status:</strong> <span><?= htmlspecialchars($order['status']) ?></span></p>

                    <hr>

                    <form method="POST" class="d-flex gap-2 flex-wrap">
                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">

                        <button type="submit" name="save_receipt" class="btn btn-save btn-sm">
                            <i class="bi bi-save"></i> Save Receipt
                        </button>

                        <?php if ($order['status'] == 'Cancelled'): ?>
                            <button type="submit" name="delete_order" class="btn btn-delete btn-sm" onclick="return confirm('Delete this order permanently?');">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        <?php endif; ?>

                        <?php if (in_array($order['status'], ['Pending', 'Processing'])): ?>
                            <button type="submit" name="cancel_order" class="btn btn-cancel btn-sm" onclick="return confirm('Cancel this order?');">
                                <i class="bi bi-x-circle"></i> Cancel
                            </button>
                        <?php endif; ?>

                        <?php if (in_array($order['status'], ['Out for Delivery', 'Ready for Pickup'])): ?>
                            <button type="submit" name="order_received" class="btn btn-received btn-sm" onclick="return confirm('Confirm you received this order?');">
                                <i class="bi bi-check-circle"></i> Received
                            </button>
                        <?php endif; ?>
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
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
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
.order-card span { font-weight: 600; }
.order-card hr { border-top: 1px dashed #ccc; margin: 8px 0; }

.order-card .btn { font-size: 0.8rem; }

.btn-save {
    background-color: #a98c6d; /* brown */
    color: #fff;
    border: none;
}
.btn-save:hover {
    background-color: #8b6b4c;
}

.btn-delete {
    background-color: #d9534f; /* red */
    color: #fff;
    border: none;
}
.btn-delete:hover {
    background-color: #c9302c;
}

.btn-cancel {
    background-color: #f0ad4e; /* yellow/orange */
    color: #fff;
    border: none;
}
.btn-cancel:hover {
    background-color: #ec971f;
}

.btn-received {
    background-color: #5cb85c; /* green */
    color: #fff;
    border: none;
}
.btn-received:hover {
    background-color: #449d44;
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

.shop-btn:hover {
    background: #73563d;
    transform: translateY(-2px);
}

.shop-btn i {
    font-size: 1.1rem;
}
</style>
