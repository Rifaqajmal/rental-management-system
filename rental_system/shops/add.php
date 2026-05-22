<?php
$pageTitle = "Add Shop";
require_once '../includes/header.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shop_number  = trim($_POST['shop_number']);
    $description  = trim($_POST['description']);
    $monthly_rent = floatval($_POST['monthly_rent']);

    if (empty($shop_number) || $monthly_rent <= 0) {
        $error = "Shop number and rent are required.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO shops (shop_number, description, monthly_rent) VALUES (?,?,?)");
        mysqli_stmt_bind_param($stmt, "ssd", $shop_number, $description, $monthly_rent);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php?msg=added"); exit();
        } else {
            $error = "Shop number already exists.";
        }
    }
}
?>

<div class="card border-0 shadow-sm" style="max-width:500px">
    <div class="card-header bg-white fw-bold">Add New Shop</div>
    <div class="card-body">
        <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Shop Number *</label>
                <input type="text" name="shop_number" class="form-control" placeholder="e.g. A-101" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <input type="text" name="description" class="form-control" placeholder="e.g. Ground floor corner shop">
            </div>
            <div class="mb-3">
                <label class="form-label">Monthly Rent (Rs.) *</label>
                <input type="number" name="monthly_rent" class="form-control" placeholder="5000" required>
            </div>
            <button type="submit" class="btn btn-primary">Save Shop</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>