<?php
$pageTitle = "Payment Receipt";
require_once '../includes/header.php';

// Handle both payment_id and bill_id
$payment_id = intval($_GET['payment_id'] ?? 0);
$bill_id    = intval($_GET['bill_id'] ?? 0);

// If bill_id given, get the latest payment for that bill
if (!$payment_id && $bill_id) {
    $latest = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT id FROM payments WHERE bill_id=$bill_id ORDER BY created_at DESC LIMIT 1"
    ));
    if ($latest) $payment_id = $latest['id'];
}

$payment = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT p.*,
           t.name AS tenant_name, t.phone, t.cnic,
           s.shop_number, s.description AS shop_desc,
           b.bill_month, b.bill_year, b.rent_amount,
           b.previous_dues, b.total_amount,
           b.paid_amount, b.status AS bill_status
    FROM payments p
    JOIN bills b    ON p.bill_id    = b.id
    JOIN tenants t  ON p.tenant_id  = t.id
    JOIN shops s    ON b.shop_id    = s.id
    WHERE p.id = $payment_id
"));

if (!$payment) { 
    echo '<div class="alert alert-warning">Receipt not found — please record a payment first.</div>';
    echo '<a href="/rental_system/bills/index.php" class="btn btn-secondary">Back to Bills</a>';
    require_once '../includes/footer.php';
    exit(); 
}

$months     = ['','January','February','March','April','May','June',
               'July','August','September','October','November','December'];
$balance    = $payment['total_amount'] - $payment['paid_amount'];
$receipt_no = 'RCP-' . str_pad($payment['id'], 5, '0', STR_PAD_LEFT);
?>

<!-- Print button (hidden on print) -->
<div class="mb-3 d-print-none d-flex gap-2">
    <button onclick="window.print()" class="btn btn-primary">
        <i class="bi bi-printer me-1"></i> Print Receipt
    </button>
    <a href="/rental_system/bills/view.php?id=<?= $payment['bill_id'] ?>"
       class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to Bill
    </a>
</div>

<style>
@media print {
    .sidebar, .topbar, .d-print-none { display: none !important; }
    body { background: white !important; }
    .receipt-card { box-shadow: none !important; border: 1px solid #ddd !important; }
}
</style>

<div class="receipt-card card border-0 shadow-sm" style="max-width:600px">
    <div class="card-body p-4">

        <!-- Header -->
        <div class="text-center mb-4">
            <h4 class="fw-bold mb-0"><i class="bi bi-shop"></i> RentalMS</h4>
            <div class="text-muted small">Shop Rental Management System</div>
            <hr>
            <h5 class="fw-bold text-success mt-2">
                <i class="bi bi-check-circle-fill"></i> PAYMENT RECEIPT
            </h5>
        </div>

        <!-- Receipt Meta -->
        <div class="row mb-3">
            <div class="col-6">
                <div class="text-muted small">Receipt No.</div>
                <div class="fw-bold"><?= $receipt_no ?></div>
            </div>
            <div class="col-6 text-end">
                <div class="text-muted small">Payment Date</div>
                <div class="fw-bold"><?= date('d M Y', strtotime($payment['payment_date'])) ?></div>
            </div>
        </div>

        <hr>

        <!-- Tenant + Shop -->
        <div class="row mb-3">
            <div class="col-6">
                <div class="text-muted small">Received From</div>
                <div class="fw-bold"><?= htmlspecialchars($payment['tenant_name']) ?></div>
                <div class="small"><?= htmlspecialchars($payment['phone']) ?></div>
                <div class="small text-muted">CNIC: <?= htmlspecialchars($payment['cnic']) ?></div>
            </div>
            <div class="col-6">
                <div class="text-muted small">Shop</div>
                <div class="fw-bold"><?= htmlspecialchars($payment['shop_number']) ?></div>
                <div class="small"><?= htmlspecialchars($payment['shop_desc']) ?></div>
                <div class="small text-muted">
                    For: <?= $months[$payment['bill_month']] ?> <?= $payment['bill_year'] ?>
                </div>
            </div>
        </div>

        <hr>

        <!-- Amount Details -->
        <table class="table table-borderless mb-0">
            <tr>
                <td>Monthly Rent</td>
                <td class="text-end">Rs. <?= number_format($payment['rent_amount'], 2) ?></td>
            </tr>
            <tr>
                <td>Previous Dues</td>
                <td class="text-end">Rs. <?= number_format($payment['previous_dues'], 2) ?></td>
            </tr>
            <tr class="border-top">
                <td>Total Bill</td>
                <td class="text-end">Rs. <?= number_format($payment['total_amount'], 2) ?></td>
            </tr>
            <tr class="border-top bg-success bg-opacity-10">
                <td><strong>Amount Received</strong></td>
                <td class="text-end text-success fw-bold fs-5">
                    Rs. <?= number_format($payment['amount_paid'], 2) ?>
                </td>
            </tr>
            <tr>
                <td>Payment Method</td>
                <td class="text-end">
                    <?= ucfirst(str_replace('_', ' ', $payment['payment_method'])) ?>
                </td>
            </tr>
            <?php if ($balance > 0): ?>
            <tr class="border-top">
                <td class="text-danger">Remaining Balance</td>
                <td class="text-end text-danger fw-bold">
                    Rs. <?= number_format($balance, 2) ?>
                </td>
            </tr>
            <?php endif; ?>
        </table>

        <?php if ($payment['notes']): ?>
        <div class="mt-3 small text-muted">
            <strong>Note:</strong> <?= htmlspecialchars($payment['notes']) ?>
        </div>
        <?php endif; ?>

        <hr>

        <!-- Footer -->
        <div class="row mt-3">
            <div class="col-6 text-center">
                <div style="border-top:1px solid #333; padding-top:5px; margin-top:30px; font-size:12px;">
                    Received By
                </div>
            </div>
            <div class="col-6 text-center">
                <div style="border-top:1px solid #333; padding-top:5px; margin-top:30px; font-size:12px;">
                    Tenant Signature
                </div>
            </div>
        </div>

        <div class="text-center mt-3 text-muted small">
            This is a computer-generated receipt.
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
