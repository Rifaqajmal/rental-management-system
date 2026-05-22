<?php
$pageTitle = "Bills";
require_once '../includes/header.php';

$bills = mysqli_query($conn, "
    SELECT b.*, t.name AS tenant_name, s.shop_number
    FROM bills b
    JOIN tenants t ON b.tenant_id = t.id
    JOIN shops s ON b.shop_id = s.id
    ORDER BY b.bill_year DESC, b.bill_month DESC
");

$months = ['','Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">All Bills</h5>
    <a href="generate.php" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> Generate Bill</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th><th>Tenant</th><th>Shop</th><th>Period</th>
                    <th>Rent</th><th>Prev Dues</th><th>Total</th><th>Paid</th><th>Balance</th><th>Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($b = mysqli_fetch_assoc($bills)): 
                $balance = $b['total_amount'] - $b['paid_amount'];
            ?>
                <tr>
                    <td><?= $b['id'] ?></td>
                    <td><?= htmlspecialchars($b['tenant_name']) ?></td>
                    <td><?= htmlspecialchars($b['shop_number']) ?></td>
                    <td><?= $months[$b['bill_month']] ?> <?= $b['bill_year'] ?></td>
                    <td>Rs. <?= number_format($b['rent_amount'], 0) ?></td>
                    <td>Rs. <?= number_format($b['previous_dues'], 0) ?></td>
                    <td><strong>Rs. <?= number_format($b['total_amount'], 0) ?></strong></td>
                    <td class="text-success">Rs. <?= number_format($b['paid_amount'], 0) ?></td>
                    <td class="text-danger">Rs. <?= number_format($balance, 0) ?></td>
                    <td>
                        <?php
                        $badge = ['unpaid'=>'danger','partial'=>'warning','paid'=>'success'];
                        ?>
                        <span class="badge bg-<?= $badge[$b['status']] ?>">
                            <?= ucfirst($b['status']) ?>
                        </span>
                    </td>
                    <td>
                        <a href="view.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-secondary">View</a>
                        <?php if ($b['status'] !== 'paid'): ?>
                        <a href="/rental_system/payments/record.php?bill_id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-success">Pay</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>