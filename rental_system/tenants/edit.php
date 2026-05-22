<?php
$pageTitle = "Edit Tenant";
require_once '../includes/header.php';

$id     = intval($_GET['id'] ?? 0);
$tenant = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tenants WHERE id=$id"));
if (!$tenant) { echo "Tenant not found."; exit(); }

$shops = mysqli_query($conn, "SELECT * FROM shops ORDER BY shop_number");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shop_id      = intval($_POST['shop_id']);
    $name         = trim($_POST['name']);
    $phone        = trim($_POST['phone']);
    $email        = trim($_POST['email']);
    $cnic         = trim($_POST['cnic']);
    $joining_date = $_POST['joining_date'];
    $status       = $_POST['status'];

    // If shop changed, update old shop to vacant, new to occupied
    if ($shop_id != $tenant['shop_id']) {
        mysqli_query($conn, "UPDATE shops SET status='vacant' WHERE id={$tenant['shop_id']}");
        mysqli_query($conn, "UPDATE shops SET status='occupied' WHERE id=$shop_id");
    }

    $stmt = mysqli_prepare($conn, "UPDATE tenants SET shop_id=?,name=?,phone=?,email=?,cnic=?,joining_date=?,status=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "issssssi", $shop_id, $name, $phone, $email, $cnic, $joining_date, $status, $id);
    mysqli_stmt_execute($stmt);
    header("Location: index.php?msg=updated"); exit();
}
?>

<div class="card border-0 shadow-sm" style="max-width:550px">
    <div class="card-header bg-white fw-bold">Edit Tenant</div>
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Shop</label>
                <select name="shop_id" class="form-select">
                    <?php while ($s = mysqli_fetch_assoc($shops)): ?>
                        <option value="<?= $s['id'] ?>" <?= $s['id']==$tenant['shop_id']?'selected':'' ?>>
                            <?= htmlspecialchars($s['shop_number']) ?> (<?= $s['status'] ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Full Name *</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($tenant['name']) ?>" required>
            </div>
            <div class="row">
                <div class="col mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($tenant['phone']) ?>">
                </div>
                <div class="col mb-3">
                    <label class="form-label">CNIC</label>
                    <input type="text" name="cnic" class="form-control" value="<?= htmlspecialchars($tenant['cnic']) ?>">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($tenant['email']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Joining Date</label>
                <input type="date" name="joining_date" class="form-control" value="<?= $tenant['joining_date'] ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="active"   <?= $tenant['status']==='active'  ?'selected':'' ?>>Active</option>
                    <option value="inactive" <?= $tenant['status']==='inactive'?'selected':'' ?>>Inactive</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update Tenant</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>