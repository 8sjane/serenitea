<?php
session_start();
require 'connect.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

require 'admindash.php';

// Update order status
// UPDATE ORDER STATUS
if (isset($_POST['update_order'])) {
    $order_id = intval($_POST['order_id']);
    $status = mysqli_real_escape_string($con, $_POST['status']);

    mysqli_query($con, "UPDATE orders SET status='$status' WHERE id='$order_id'");

    echo "<script>alert('Order status updated successfully!'); window.location='manageorders.php';</script>";
    exit();
}


// DELETE ORDER IF COMPLETED OR CANCELLED
if (isset($_POST['delete_order'])) {
    $order_id = intval($_POST['delete_order_id']);

    // Delete order items first (foreign key constraint)
    mysqli_query($con, "DELETE FROM order_items WHERE order_id='$order_id'");
    mysqli_query($con, "DELETE FROM orders WHERE id='$order_id'");

    echo "<script>alert('Order deleted successfully!'); window.location='manageorders.php';</script>";
    exit();
}


$query = mysqli_query($con, "
    SELECT 
        orders.id AS order_id,
        order_items.id AS item_id,
        orders.fullname, 
        order_items.product_name, 
        order_items.quantity, 
        order_items.price, 
        orders.total_amount, 
        orders.status
    FROM orders
    INNER JOIN order_items ON orders.id = order_items.order_id
    ORDER BY orders.id DESC
");


?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Orders | SereniTea Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
  background-color: #fdfaf6;
  font-family: 'Poppins', sans-serif;
}
h2 {
  color: #5a4732;
  font-weight: 700;
  text-align: center;
}
.table thead {
  background-color: #a98c6d;
  color: white;
}
.status-Pending { color: gray; font-weight: 600; }
.status-Out-for-Delivery { color: blue; font-weight: 600; }
.status-Ready-for-Pick-Up { color: orange; font-weight: 600; }
.status-Completed { color: green; font-weight: 600; }
.status-Cancelled { color: red; font-weight: 600; }
</style>
<div class="main-content">
<h3>Manage Orders</h3>

<table class="table table-bordered">
<tr>
    <th>ID</th>
    <th>User</th>
    <th>Order</th>
    <th>Qty</th>
    <th>Price</th>
    <th>Total</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php if (mysqli_num_rows($query) > 0): ?>
    <?php while($row = mysqli_fetch_assoc($query)): ?>
<tr>
    <td><?= $row['order_id'] ?></td>
    <td><?= htmlspecialchars($row['fullname']) ?></td>
    <td><?= htmlspecialchars($row['product_name']) ?></td>
    <td><?= number_format($row['quantity']) ?></td>
    <td>₱<?= number_format($row['price'], 2) ?></td>
    <td>₱<?= number_format($row['total_amount'], 2) ?></td>
    <td><?= htmlspecialchars($row['status']) ?></td>

    <td>
        <!-- Update Status -->
        <form method="POST" style="display:inline-block;">
            <input type="hidden" name="order_id" value="<?= $row['order_id'] ?>">
            <select name="status" required class="form-select form-select-sm d-inline-block" style="width:auto;">
                <option>Pending</option>
                <option <?= $row['status']=='Processing'?'selected':'' ?>>Processing</option>
                <option <?= $row['status']=='Out for Delivery'?'selected':'' ?>>Out for Delivery</option>
                <option <?= $row['status']=='Ready for Pickup'?'selected':'' ?>>Ready for Pickup</option>
                <option <?= $row['status']=='Completed'?'selected':'' ?>>Completed</option>
                <option <?= $row['status']=='Cancelled'?'selected':'' ?>>Cancelled</option>
            </select>
            <button type="submit" name="update_order" class="btn btn-primary btn-sm">Update</button>
        </form>

        <!-- Delete Button Only If Completed/Cancelled -->
        <?php if ($row['status'] == 'Completed' || $row['status'] == 'Cancelled'): ?>
        <form method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this order? This cannot be undone.');">
            <input type="hidden" name="delete_order_id" value="<?= $row['order_id'] ?>">
            <button type="submit" name="delete_order" class="btn btn-danger btn-sm">Delete</button>
        </form>
        <?php endif; ?>
    </td>
</tr>
    <?php endwhile; ?>
<?php else: ?>
<tr><td colspan="8" class="text-center text-muted">No orders yet.</td></tr>
<?php endif; ?>
</table>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php require 'footer.php'; ?>
