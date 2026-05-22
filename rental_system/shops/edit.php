<?php
$pageTitle = "Edit Shop";
require_once '../includes/header.php';

$id   = intval($_GET['id'] ?? 0);
$shop = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM shops WHERE id=$id"));
if (!$shop) { echo "Shop not found."; exit(); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shop_number  = trim($_POST['shop_number']);
    $description  = trim($_POST['description']);
    $monthly_rent = floatval($_POST['monthly_rent']);
    $status       = $_POST['status'];

    $stmt = mysqli_prepare($conn, "UPDATE shops SET shop_number=?, description=?, monthly_rent=?, status=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "ssdsi", $shop_number, $description, $monthly_rent, $status, $id);
    mysqli_stmt_execute($stmt);
    header("Location: index.php?msg=updated"); exit();
}
?>

<div class="card border-0 shadow-sm" style="max-width:500px">
    <div class="card-header bg-white fw-bold">Edit Shop</div>
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Shop Number *</label>
                <input type="text" name="shop_number" class="form-control" value="<?= htmlspecialchars($shop['shop_number']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <input type="text" name="description" class="form-control" value="<?= htmlspecialchars($shop['description']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Monthly Rent (Rs.) *</label>
                <input type="number" name="monthly_rent" class="form-control" value="<?= $shop['monthly_rent'] ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="vacant"   <?= $shop['status']==='vacant'   ? 'selected':'' ?>>Vacant</option>
                    <option value="occupied" <?= $shop['status']==='occupied' ? 'selected':'' ?>>Occupied</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update Shop</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>