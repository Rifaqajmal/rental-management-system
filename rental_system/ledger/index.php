<?php
$pageTitle = "Tenant Ledger";
require_once '../includes/header.php';

$tenants = mysqli_query($conn, "
    SELECT t.*, s.shop_number 
    FROM tenants t 
    JOIN shops s ON t.shop_id = s.id 
    ORDER BY t.name
");

$selected_tenant = intval($_GET['tenant_id'] ?? 0);
$ledger_data     = [];
$tenant_info     = null;
$total_billed    = 0;
$total_paid      = 0;

if ($selected_tenant) {
    $tenant_info = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT t.*, s.shop_number, s.monthly_rent 
        FROM tenants t 
        JOIN shops s ON t.shop_id = s.id 
        WHERE t.id = $selected_tenant
    "));

    // Get all bills for this tenant
    $bills = mysqli_query($conn, "
        SELECT * FROM bills 
        WHERE tenant_id = $selected_tenant 
        ORDER BY bill_year ASC, bill_month ASC
    ");

    $months = ['','Jan','Feb','Mar','Apr','May','Jun',
               'Jul','Aug','Sep','Oct','Nov','Dec'];

    while ($bill = mysqli_fetch_assoc($bills)) {
        $total_billed += $bill['total_amount'];

        // Get payments for this bill
        $pmts = mysqli_query($conn, "
            SELECT * FROM payments 
            WHERE bill_id = {$bill['id']} 
            ORDER BY payment_date ASC
        ");

        $bill_payments = [];
        while ($p = mysqli_fetch_assoc($pmts)) {
            $bill_payments[] = $p;
            $total_paid     += $p['amount_paid'];
        }

        $ledger_data[] = [
            'bill'     => $bill,
            'payments' => $bill_payments,
            'period'   => $months[$bill['bill_month']] . ' ' . $bill['bill_year'],
            'balance'  => $bill['total_amount'] - $bill['paid_amount']
        ];
    }
}
?>

<!-- Tenant Selector -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="d-flex gap-3 align-items-end">
            <div class="flex-grow-1">
                <label class="form-label fw-bold">Select Tenant to View Ledger</label>
                <select name="tenant_id" class="form-select">
                    <option value="">-- Select Tenant --</option>
                    <?php while ($t = mysqli_fetch_assoc($tenants)): ?>
                        <option value="<?= $t['id'] ?>"
                            <?= $t['id'] == $selected_tenant ? 'selected' : '' ?>>
                            <?= htmlspecialchars($t['name']) ?> — 
                            Shop <?= htmlspecialchars($t['shop_number']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search me-1"></i> View Ledger
            </button>
        </form>
    </div>
</div>

<?php if ($tenant_info): ?>

<!-- Tenant Summary -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="text-muted small">Tenant</div>
            <div class="fw-bold"><?= htmlspecialchars($tenant_info['name']) ?></div>
            <div class="small text-muted">Shop <?= htmlspecialchars($tenant_info['shop_number']) ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="text-muted small">Total Billed</div>
            <div class="fw-bold text-dark">Rs. <?= number_format($total_billed, 0) ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="text-muted small">Total Paid</div>
            <div class="fw-bold text-success">Rs. <?= number_format($total_paid, 0) ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="text-muted small">Outstanding Balance</div>
            <div class="fw-bold text-danger">
                Rs. <?= number_format($total_billed - $total_paid, 0) ?>
            </div>
        </div>
    </div>
</div>

<!-- Ledger Table -->
<?php if (empty($ledger_data)): ?>
    <div class="alert alert-info">No bills found for this tenant.</div>
<?php else: ?>

<div class="d-print-none mb-2 text-end">
    <button onclick="window.print()" class="btn btn-sm btn-outline-primary">
        <i class="bi bi-printer me-1"></i> Print Ledger
    </button>
</div>

<style>
@media print {
    .sidebar, .topbar, .d-print-none { display:none !important; }
    body { background: white !important; }
}
</style>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold">
        Full Ledger — <?= htmlspecialchars($tenant_info['name']) ?>
    </div>
    <div class="card-body p-0">
        <table class="table table-bordered mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Period</th>
                    <th>Type</th>
                    <th>Description</th>
                    <th class="text-end">Debit (Rs.)</th>
                    <th class="text-end">Credit (Rs.)</th>
                    <th class="text-end">Balance (Rs.)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $running_balance = 0;
            foreach ($ledger_data as $entry):
                $bill = $entry['bill'];
                $running_balance += $bill['total_amount'];
                $badge = ['unpaid'=>'danger','partial'=>'warning','paid'=>'success'];
            ?>
                <!-- Bill Row -->
                <tr class="table-light">
                    <td><strong><?= $entry['period'] ?></strong></td>
                    <td><span class="badge bg-dark">BILL</span></td>
                    <td>
                        Rent: Rs.<?= number_format($bill['rent_amount'],0) ?>
                        <?php if ($bill['previous_dues'] > 0): ?>
                            + Prev.Dues: Rs.<?= number_format($bill['previous_dues'],0) ?>
                        <?php endif; ?>
                    </td>
                    <td class="text-end text-danger fw-bold">
                        <?= number_format($bill['total_amount'], 0) ?>
                    </td>
                    <td class="text-end">—</td>
                    <td class="text-end fw-bold text-danger">
                        <?= number_format($running_balance, 0) ?>
                    </td>
                    <td>
                        <span class="badge bg-<?= $badge[$bill['status']] ?>">
                            <?= ucfirst($bill['status']) ?>
                        </span>
                    </td>
                </tr>

                <!-- Payment Rows -->
                <?php foreach ($entry['payments'] as $p):
                    $running_balance -= $p['amount_paid'];
                ?>
                <tr>
                    <td class="text-muted small ps-4">
                        <?= date('d M Y', strtotime($p['payment_date'])) ?>
                    </td>
                    <td><span class="badge bg-success">PAYMENT</span></td>
                    <td class="small">
                        <?= ucfirst(str_replace('_',' ',$p['payment_method'])) ?>
                        <?= $p['notes'] ? '— ' . htmlspecialchars($p['notes']) : '' ?>
                        <a href="/rental_system/payments/receipt.php?payment_id=<?= $p['id'] ?>"
                           class="ms-2 small text-decoration-none">
                            <i class="bi bi-receipt"></i> Receipt
                        </a>
                    </td>
                    <td class="text-end">—</td>
                    <td class="text-end text-success fw-bold">
                        <?= number_format($p['amount_paid'], 0) ?>
                    </td>
                    <td class="text-end fw-bold <?= $running_balance > 0 ? 'text-danger':'text-success' ?>">
                        <?= number_format($running_balance, 0) ?>
                    </td>
                    <td>—</td>
                </tr>
                <?php endforeach; ?>

            <?php endforeach; ?>
            </tbody>

            <!-- Summary Footer -->
            <tfoot class="table-dark">
                <tr>
                    <td colspan="3"><strong>TOTALS</strong></td>
                    <td class="text-end text-danger fw-bold">
                        Rs. <?= number_format($total_billed, 0) ?>
                    </td>
                    <td class="text-end text-success fw-bold">
                        Rs. <?= number_format($total_paid, 0) ?>
                    </td>
                    <td class="text-end fw-bold">
                        Rs. <?= number_format($total_billed - $total_paid, 0) ?>
                    </td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
<?php endif; ?>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>