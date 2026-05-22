<?php
$pageTitle = "Shops";
require_once '../includes/header.php';

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM shops WHERE id=$id");
    header("Location: index.php?msg=deleted"); exit();
}

$shops = mysqli_query($conn, "SELECT * FROM shops ORDER BY shop_number");
?>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">Action completed successfully.</div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">All Shops</h5>
    <a href="add.php" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> Add Shop</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th><th>Shop No.</th><th>Description</th>
                    <th>Monthly Rent</th><th>Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($s = mysqli_fetch_assoc($shops)): ?>
                <tr>
                    <td><?= $s['id'] ?></td>
                    <td><strong><?= htmlspecialchars($s['shop_number']) ?></strong></td>
                    <td><?= htmlspecialchars($s['description']) ?></td>
                    <td>Rs. <?= number_format($s['monthly_rent'], 0) ?></td>
                    <td>
                        <span class="badge bg-<?= $s['status'] === 'occupied' ? 'success' : 'secondary' ?>">
                            <?= ucfirst($s['status']) ?>
                        </span>
                    </td>
                    <td>
                        <a href="edit.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        <a href="index.php?delete=<?= $s['id'] ?>" class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Delete this shop?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>