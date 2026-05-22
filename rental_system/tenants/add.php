<?php
$pageTitle = "Add Tenant";
require_once '../includes/header.php';

// Only vacant shops available
$vacant_shops = mysqli_query($conn, "SELECT * FROM shops WHERE status='vacant' ORDER BY shop_number");

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shop_id      = intval($_POST['shop_id']);
    $name         = trim($_POST['name']);
    $phone        = trim($_POST['phone']);
    $email        = trim($_POST['email']);
    $cnic         = trim($_POST['cnic']);
    $joining_date = $_POST['joining_date'];

    if (!$shop_id || empty($name) || empty($joining_date)) {
        $error = "Shop, name and joining date are required.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO tenants (shop_id, name, phone, email, cnic, joining_date) VALUES (?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "isssss", $shop_id, $name, $phone, $email, $cnic, $joining_date);
        mysqli_stmt_execute($stmt);
        // Mark shop as occupied
        mysqli_query($conn, "UPDATE shops SET status='occupied' WHERE id=$shop_id");
        header("Location: index.php?msg=added"); exit();
    }
}
?>

<div class="card border-0 shadow-sm" style="max-width:550px">
    <div class="card-header bg-white fw-bold">Add New Tenant</div>
    <div class="card-body">
        <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Assign Shop *</label>
                <select name="shop_id" class="form-select" required>
                    <option value="">-- Select Vacant Shop --</option>
                    <?php while ($s = mysqli_fetch_assoc($vacant_shops)): ?>
                        <option value="<?= $s['id'] ?>">
                            <?= htmlspecialchars($s['shop_number']) ?> — Rs. <?= number_format($s['monthly_rent'], 0) ?>/mo
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Full Name *</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="row">
                <div class="col mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control">
                </div>
                <div class="col mb-3">
                    <label class="form-label">CNIC</label>
                    <input type="text" name="cnic" class="form-control" placeholder="xxxxx-xxxxxxx-x">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Joining Date *</label>
                <input type="date" name="joining_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Save Tenant</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>