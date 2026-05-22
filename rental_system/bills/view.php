<?php
$pageTitle = "View Bill";
require_once '../includes/header.php';

$id   = intval($_GET['id'] ?? 0);
$bill = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT b.*, t.name AS tenant_name, t.phone, t.cnic,
           s.shop_number, s.description AS shop_desc
    FROM bills b
    JOIN tenants t ON b.tenant_id = t.id
    JOIN shops s ON b.shop_id = s.id
    WHERE b.id = $id
"));

if (!$bill) { echo "Bill not found."; exit(); }

$months = ['','January','February','March','April','May','June',
           'July','August','September','October','November','December'];

$balance = $bill['total_amount'] - $bill['paid_amount'];

// Payment history for this bill
$payments = mysqli_query($conn, "
    SELECT * FROM payments WHERE bill_id=$id ORDER BY payment_date DESC
");
?>

<?php if (isset($_GET['new'])): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle"></i> Bill generated successfully!</div>
<?php endif; ?>

<div class="row">
    <div class="col-md-8">
        <!-- Bill Card -->
        <div class="card border-0 shadow-sm mb-4" id="bill-print">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <h4 class="fw-bold mb-1"><i class="bi bi-shop"></i> RentalMS</h4>
                        <div class="text-muted small">Shop Rental Management System</div>
                    </div>
                    <div class="text-end">
                        <div class="fs-5 fw-bold">Bill #<?= str_pad($bill['id'], 4, '0', STR_PAD_LEFT) ?></div>
                        <div class="text-muted small">Generated: <?= date('d M Y', strtotime($bill['generated_at'])) ?></div>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-6">
                        <div class="text-muted small">Tenant</div>
                        <div class="fw-bold"><?= htmlspecialchars($bill['tenant_name']) ?></div>
                        <div class="small"><?= htmlspecialchars($bill['phone']) ?></div>
                        <div class="small text-muted"><?= htmlspecialchars($bill['cnic']) ?></div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small">Shop</div>
                        <div class="fw-bold"><?= htmlspecialchars($bill['shop_number']) ?></div>
                        <div class="small"><?= htmlspecialchars($bill['shop_desc']) ?></div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-6">
                        <div class="text-muted small">Billing Period</div>
                        <div class="fw-bold"><?= $months[$bill['bill_month']] ?> <?= $bill['bill_year'] ?></div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small">Status</div>
                        <?php $badge = ['unpaid'=>'danger','partial'=>'warning','paid'=>'success']; ?>
                        <span class="badge bg-<?= $badge[$bill['status']] ?> fs-6">
                            <?= ucfirst($bill['status']) ?>
                        </span>
                    </div>
                </div>

                <hr>

                <table class="table table-borderless mb-0">
                    <tr>
                        <td>Monthly Rent</td>
                        <td class="text-end">Rs. <?= number_format($bill['rent_amount'], 2) ?></td>
                    </tr>
                    <tr>
                        <td>Previous Outstanding Dues</td>
                        <td class="text-end text-danger">Rs. <?= number_format($bill['previous_dues'], 2) ?></td>
                    </tr>
                    <tr class="border-top">
                        <td><strong>Total Amount</strong></td>
                        <td class="text-end"><strong>Rs. <?= number_format($bill['total_amount'], 2) ?></strong></td>
                    </tr>
                    <tr>
                        <td class="text-success">Amount Paid</td>
                        <td class="text-end text-success">Rs. <?= number_format($bill['paid_amount'], 2) ?></td>
                    </tr>
                    <tr class="border-top">
                        <td><strong class="text-danger">Balance Due</strong></td>
                        <td class="text-end text-danger fw-bold fs-5">Rs. <?= number_format($balance, 2) ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Payment History -->
        <?php if (mysqli_num_rows($payments) > 0): ?>
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Payment History</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr><th>Date</th><th>Amount</th><th>Method</th><th>Notes</th></tr>
                    </thead>
                    <tbody>
                    <?php while ($p = mysqli_fetch_assoc($payments)): ?>
                        <tr>
                            <td><?= date('d M Y', strtotime($p['payment_date'])) ?></td>
                            <td class="text-success fw-bold">Rs. <?= number_format($p['amount_paid'], 0) ?></td>
                            <td><?= ucfirst(str_replace('_',' ',$p['payment_method'])) ?></td>
                            <td><?= htmlspecialchars($p['notes']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Action Panel -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">Actions</div>
            <div class="card-body d-grid gap-2">
                <?php if ($bill['status'] !== 'paid'): ?>
                <a href="/rental_system/payments/record.php?bill_id=<?= $bill['id'] ?>" 
                   class="btn btn-success">
                    <i class="bi bi-cash-coin me-1"></i> Record Payment
                </a>
                <?php endif; ?>
                <a href="/rental_system/payments/receipt.php?bill_id=<?= $bill['id'] ?>" 
                   class="btn btn-outline-primary">
                    <i class="bi bi-printer me-1"></i> Print Receipt
                </a>
                <a href="index.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Back to Bills
                </a>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body text-center">
                <div class="text-muted small mb-1">Balance Due</div>
                <div class="fs-2 fw-bold text-<?= $balance > 0 ? 'danger' : 'success' ?>">
                    Rs. <?= number_format($balance, 0) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>