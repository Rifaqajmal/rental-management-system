<?php
$pageTitle = "Tenants";
require_once '../includes/header.php';

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Free up the shop
    $t = mysqli_fetch_assoc(mysqli_query($conn, "SELECT shop_id FROM tenants WHERE id=$id"));
    mysqli_query($conn, "UPDATE shops SET status='vacant' WHERE id={$t['shop_id']}");
    mysqli_query($conn, "DELETE FROM tenants WHERE id=$id");
    header("Location: index.php?msg=deleted"); exit();
}

$tenants = mysqli_query($conn, "
    SELECT t.*, s.shop_number, s.monthly_rent 
    FROM tenants t 
    JOIN shops s ON t.shop_id = s.id 
    ORDER BY t.name
");
?>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">Action completed successfully.</div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">All Tenants</h5>
    <a href="add.php" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> Add Tenant</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th><th>Name</th><th>Shop</th><th>Rent</th>
                    <th>Phone</th><th>Joining Date</th><th>Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($t = mysqli_fetch_assoc($tenants)): ?>
                <tr>
                    <td><?= $t['id'] ?></td>
                    <td><strong><?= htmlspecialchars($t['name']) ?></strong></td>
                    <td><?= htmlspecialchars($t['shop_number']) ?></td>
                    <td>Rs. <?= number_format($t['monthly_rent'], 0) ?></td>
                    <td><?= htmlspecialchars($t['phone']) ?></td>
                    <td><?= $t['joining_date'] ?></td>
                    <td>
                        <span class="badge bg-<?= $t['status']==='active' ? 'success':'secondary' ?>">
                            <?= ucfirst($t['status']) ?>
                        </span>
                    </td>
                    <td>
                        <a href="edit.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        <a href="index.php?delete=<?= $t['id'] ?>" class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Delete this tenant?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>