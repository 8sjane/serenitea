<?php
session_start();
require 'connect.php';

// ✅ Ensure admin session
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// ✅ ADD PRODUCT
if (isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($con, $_POST['product_name']);
    $price = mysqli_real_escape_string($con, $_POST['price']);
    $status = mysqli_real_escape_string($con, $_POST['status']);
    
    // Image upload
    if (!empty($_FILES['product']['name'])) {
    $target_dir = "products/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

    $product = time() . "_" . basename($_FILES["product"]["name"]);
    $target_file = $target_dir . $product;
    if (move_uploaded_file($_FILES["product"]["tmp_name"], $target_file)) {
        // success
    } else {
        echo "<script>alert('Image upload failed!');</script>";
    }
}


    $sql = "INSERT INTO menu (product_name, price, product, status) 
            VALUES ('$name', '$price', '$product', '$status')";
    mysqli_query($con, $sql);
    header("Location: managemenu.php");
    exit;
}

// ✅ DELETE PRODUCT
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($con, "DELETE FROM menu WHERE id=$id");
    header("Location: managemenu.php");
    exit;
}

// ✅ UPDATE PRODUCT
if (isset($_POST['update_product'])) {
    $id = intval($_POST['id']);
    $name = mysqli_real_escape_string($con, $_POST['product_name']);
    $price = mysqli_real_escape_string($con, $_POST['price']);
    $status = mysqli_real_escape_string($con, $_POST['status']);
    
    // Image update
    $image_sql = "";
    if (!empty($_FILES['product']['name'])) {
        $target_dir = "products/";
        $product = time() . "_" . basename($_FILES["product"]["name"]);
        $target_file = $target_dir . $product;
        move_uploaded_file($_FILES["product"]["tmp_name"], $target_file);
        $image_sql = ", product='$product'";
    }

    $sql = "UPDATE menu SET product_name='$name', price='$price', status='$status' $image_sql WHERE id=$id";
    mysqli_query($con, $sql);
    header("Location: managemenu.php");
    exit;
}

$result = mysqli_query($con, "SELECT * FROM menu ORDER BY id DESC");

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Menu | SereniTea Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css
" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css
" rel="stylesheet">
<style>
  /* === MATCH EXACT SIZE WITH DASHBOARD PAGE === */
.dashboard-container {
  display: flex;
  gap: 30px;
  padding: 40px;
  background-color: #fefaf5;
  min-height: calc(100vh - 100px); /* match dashboard height */
}

/* === MAIN CONTENT WHITE PANEL (same as dashboard) === */
.main-content {
  flex: 1;
  background-color: #fff;
  border-radius: 15px;
  padding: 40px;
  box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
  width: 100%; /* fixed */
}



/* Page Title Style (matching User Dashboard) */
.main-content h2 {
  color: #4a3c2a;
  font-size: 1.8rem;
  margin-bottom: 25px;
  font-weight: 700;
  text-align: center;
}


/* === TABLE STYLING === */
.table {
  border-radius: 10px;
  overflow: hidden;
  background: #fffdf8;
}

.table thead {
  background-color: #a98c6d;
  color: white;
  font-weight: 600;
}

.table td, .table th {
  vertical-align: middle;
}

/* === BUTTONS === */
.btn {
  border-radius: 6px;
  font-size: 0.9rem;
}

/* === STATUS COLORS === */
.status-Available { color: green; font-weight: 600; }
.status-Promo { color: magenta; font-weight: 600; }
.status-Limited { color: orange; font-weight: 600; }
.status-Unavailable { color: red; font-weight: 600; }

img {
  border-radius: 10px;
  object-fit: cover;
}

.table {
  width: 100%;
}



</style>
<?php 
require 'admindash.php'; 
?>
    <div class="container">



    <h2><i class="bi bi-cup-hot"></i> Manage Menu</h2>

    <!-- Add Product Form -->
    <div class="card mb-4">
      <div class="card-header bg-light"><strong>Add New Product</strong></div>
      <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
          <div class="row g-3">
            <div class="col-md-5">
              <input type="text" name="product_name" class="form-control" placeholder="Product Name" required>
            </div>
            <div class="col-md-2">
              <input type="number" name="price" class="form-control" step="0.01" placeholder="Price" required>
            </div>
            <div class="col-md-3">
              <select name="status" class="form-select">
                <option value="Available">Available</option>
                <option value="Promo">Promo</option>
                <option value="Limited">Limited</option>
                <option value="Unavailable">Unavailable</option>
              </select>
            </div>
            <div class="col-md-2">
              <input type="file" name="product" class="form-control" accept="product/*">
            </div>
          </div>
          <div class="mt-3 text-end">
            <button type="submit" name="add_product" class="btn btn-success">
              <i class="bi bi-plus-circle"></i> Add Product
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Product Table -->
    <table class="table table-bordered align-middle text-center">
      <thead>
        <tr>
          <th>#</th>
          <th>Image</th>
          <th>Product Name</th>
          <th>Price</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php if (mysqli_num_rows($result) > 0): ?>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><img src="products/<?= htmlspecialchars($row['product']) ?>" width="60" height="60"></td>
          <td><?= htmlspecialchars($row['product_name']) ?></td>
          <td>₱<?= number_format($row['price'], 2) ?></td>
          <td><span class="status-<?= htmlspecialchars($row['status']) ?>"><?= htmlspecialchars($row['status']) ?></span></td>
          <td>
            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#edit<?= $row['id'] ?>">
              <i class="bi bi-pencil-square"></i>
            </button>
            <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this product?');">
              <i class="bi bi-trash"></i>
            </a>
          </td>
        </tr>
       <!-- Edit Modal -->
        <div class="modal fade" id="edit<?= $row['id'] ?>" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                  <h5 class="modal-title">Edit Product</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  <input type="hidden" name="id" value="<?= $row['id'] ?>">
                  <div class="mb-3">
                    <label>Product Name</label>
                    <input type="text" name="product_name" class="form-control" value="<?= htmlspecialchars($row['product_name']) ?>" required>
                  </div>
                  <div class="mb-3">
                    <label>Price</label>
                    <input type="number" name="price" step="0.01" class="form-control" value="<?= $row['price'] ?>" required>
                  </div>
                  <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-select">
                      <option value="Available" <?= $row['status'] == 'Available' ? 'selected' : '' ?>>Available</option>
                      <option value="Limited" <?= $row['status'] == 'Limited' ? 'selected' : '' ?>>Limited</option>
                      <option value="Unavailable" <?= $row['status'] == 'Unavailable' ? 'selected' : '' ?>>Unavailable</option>
                    </select>
                  </div>
                  <div class="mb-3">
                    <label>Update Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" name="update_product" class="btn btn-primary">Save Changes</button>
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="6" class="text-muted">No products found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js
"></script>
<?php require 'footer.php'; ?>