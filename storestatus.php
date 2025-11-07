<?php
session_start();
require 'connect.php'; // your database connection file

if (!isset($_SESSION['admin'])) {
}

// --- Get Current Store Status ---
$query = "SELECT status FROM store_status WHERE id = 1";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$currentStatus = $row['status'] ?? "Open"; // default if empty

// --- Update Store Status ---
if (isset($_POST['update'])) {
    $newStatus = $_POST['status'];

    $updateQuery = "UPDATE store_status SET status = ?, updated_at = NOW() WHERE id = 1";
    $stmt = $con->prepare($updateQuery); // ✅ fixed $conn → $con
    $stmt->bind_param("s", $newStatus);

    if ($stmt->execute()) {
        $message = "✅ Store status updated successfully!";
        $currentStatus = $newStatus; // update current displayed value
    } else {
        $message = "❌ Error updating status.";
    }
}

require 'admindash.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Store Status</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow-sm p-4 mx-auto" style="max-width: 400px;">
            <h4 class="text-center mb-4">🛍️ Store Status</h4>

            <form method="POST">
    <div class="mb-3">
        <label class="form-label">Select Store Status:</label>

        <?php if (isset($_SESSION['admin'])): ?>
            <!-- ADMIN CAN EDIT -->
            <select name="status" class="form-select" required>
                <option value="Open" <?= ($currentStatus == 'Open') ? 'selected' : ''; ?>>Open</option>
                <option value="On Vacation" <?= ($currentStatus == 'On Vacation') ? 'selected' : ''; ?>>On Vacation</option>
                <option value="Closed" <?= ($currentStatus == 'Closed') ? 'selected' : ''; ?>>Closed</option>
            </select>
        <?php else: ?>
            <!-- USER CAN ONLY VIEW -->
            <input type="text" class="form-control" value="<?= htmlspecialchars($currentStatus) ?>" readonly>
        <?php endif; ?>
    </div>

    <?php if (isset($_SESSION['admin'])): ?>
        <button type="submit" name="update" class="btn btn-primary w-100" 
            onclick="return confirm('Are you sure you want to change status?');">
            Update Status
        </button>
    <?php endif; ?>
</form>


            <div class="text-center mt-4">
                <h5>Current Status:</h5>
                <p class="fw-bold 
                    <?php 
                        if ($currentStatus == 'Open') echo 'text-success';
                        elseif ($currentStatus == 'On Vacation') echo 'text-warning';
                        else echo 'text-danger';
                    ?>">
                    <?= htmlspecialchars($currentStatus) ?>
                </p>
            </div>
        </div>
    </div>
</div>
<?php require 'footer.php'; ?>