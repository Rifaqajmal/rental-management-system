<?php
$pageTitle = "Reports";
require_once '../includes/header.php';

$months_list = ['1'=>'January','2'=>'February','3'=>'March','4'=>'April',
                '5'=>'May','6'=>'June','7'=>'July','8'=>'August',
                '9'=>'September','10'=>'October','11'=>'November','12'=>'December'];

$sel_month = intval($_GET['month'] ?? date('n'));
$sel_year  = intval($_GET['year']  ?? date('Y'));

// ── Report 1: Monthly Collection Summary ──
$monthly_summary = mysqli_query($conn, "
    SELECT t.name AS tenant_name, s.shop_number,
           b.rent_amount, b.previous_dues, b.total_amount,
           b.paid_amount, (b.total_amount - b.paid_amount) AS balance,
           b.status
    FROM bills b
    JOIN tenants t ON b.tenant_id = t.id
    JOIN shops s   ON b.shop_id   = s.id
    WHERE b.bill_month = $sel_month AND b.bill_year = $sel_year
    ORDER BY s.shop_number
");

$summary_totals = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT 
        SUM(total_amount)              AS total_billed,
        SUM(paid_amount)               AS total_collected,
        SUM(total_amount - paid_amount) AS total_outstanding,
        COUNT(*)                        AS total_bills,
        SUM(status='paid')              AS paid_count,
        SUM(status='partial')           AS partial_count,
        SUM(status='unpaid')            AS unpaid_count
    FROM bills
    WHERE bill_month=$sel_month AND bill_year=$sel_year
"));

// ── Report 2: Overall Outstanding Dues ──
$outstanding = mysqli_query($conn, "
    SELECT t.name AS tenant_name, s.shop_number,
           SUM(b.total_amount - b.paid_amount) AS total_due,
           COUNT(b.id) AS unpaid_bills
    FROM bills b
    JOIN tenants t ON b.tenant_id = t.id
    JOIN shops s   ON b.shop_id   = s.id
    WHERE b.status != 'paid'
    GROUP BY t.id
    ORDER BY total_due DESC
");

$grand_due = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT SUM(total_amount - paid_amount) AS total 
     FROM bills WHERE status != 'paid'"
));
?>

<style>
@media print {
    .sidebar, .topbar, .d-print-none { display:none !important; }
    body { background:white !important; }
}
</style>

<!-- Filter Bar -->
<div class="card border-0 shadow-sm mb-4 d-print-none">
    <div class="card-body">
        <form method="GET" class="d-flex gap-3 align-items-end">
            <div>
                <label class="form-label fw-bold">Month</label>
                <select name="month" class="form-select">
                    <?php foreach ($months_list as $n => $name): ?>
                        <option value="<?= $n ?>" <?= $n==$sel_month?'selected':'' ?>>
                            <?= $name ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="form-label fw-bold">Year</label>
                <select name="year" class="form-select">
                    <?php for ($y=date('Y'); $y>=date('Y')-3; $y--): ?>
                        <option value="<?= $y ?>" <?= $y==$sel_year?'selected':'' ?>>
                            <?= $y ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-filter me-1"></i> Filter
            </button>
            <button type="button" onclick="window.print()" class="btn btn-outline-secondary">
                <i class="bi bi-printer me-1"></i> Print
            </button>
        </form>
    </div>
</div>

<!-- ── Report 1: Monthly Summary ── -->
<h5 class="fw-bold mb-3">
    <i class="bi bi-bar-chart me-2"></i>
    Monthly Collection — <?= $months_list[$sel_month] ?> <?= $sel_year ?>
</h5>

<!-- KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="text-muted small">Total Billed</div>
            <div class="fw-bold fs-5">Rs. <?= number_format($summary_totals['total_billed'] ?? 0, 0) ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="text-muted small">Collected</div>
            <div class="fw-bold fs-5 text-success">
                Rs. <?= number_format($summary_totals['total_collected'] ?? 0, 0) ?>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="text-muted small">Outstanding</div>
            <div class="fw-bold fs-5 text-danger">
                Rs. <?= number_format($summary_totals['total_outstanding'] ?? 0, 0) ?>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="text-muted small">Bills: Paid / Partial / Unpaid</div>
            <div class="fw-bold">
                <span class="text-success"><?= $summary_totals['paid_count'] ?? 0 ?></span> /
                <span class="text-warning"><?= $summary_totals['partial_count'] ?? 0 ?></span> /
                <span class="text-danger"><?= $summary_totals['unpaid_count'] ?? 0 ?></span>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-5">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Tenant</th><th>Shop</th><th>Rent</th>
                    <th>Prev Dues</th><th>Total</th>
                    <th>Paid</th><th>Balance</th><th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $has_rows = false;
            while ($r = mysqli_fetch_assoc($monthly_summary)):
                $has_rows = true;
                $badge = ['unpaid'=>'danger','partial'=>'warning','paid'=>'success'];
            ?>
                <tr>
                    <td><?= htmlspecialchars($r['tenant_name']) ?></td>
                    <td><?= htmlspecialchars($r['shop_number']) ?></td>
                    <td>Rs. <?= number_format($r['rent_amount'],0) ?></td>
                    <td class="text-danger">Rs. <?= number_format($r['previous_dues'],0) ?></td>
                    <td><strong>Rs. <?= number_format($r['total_amount'],0) ?></strong></td>
                    <td class="text-success">Rs. <?= number_format($r['paid_amount'],0) ?></td>
                    <td class="text-danger">Rs. <?= number_format($r['balance'],0) ?></td>
                    <td>
                        <span class="badge bg-<?= $badge[$r['status']] ?>">
                            <?= ucfirst($r['status']) ?>
                        </span>
                    </td>
                </tr>
            <?php endwhile; ?>
            <?php if (!$has_rows): ?>
                <tr><td colspan="8" class="text-center text-muted py-3">
                    No bills generated for this period.
                </td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ── Report 2: Outstanding Dues ── -->
<h5 class="fw-bold mb-3">
    <i class="bi bi-exclamation-triangle me-2 text-danger"></i>
    Overall Outstanding Dues
    <span class="text-danger ms-2">
        (Rs. <?= number_format($grand_due['total'] ?? 0, 0) ?>)
    </span>
</h5>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Tenant</th>
                    <th>Shop</th>
                    <th>Unpaid Bills</th>
                    <th>Total Outstanding</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $has_out = false;
            while ($o = mysqli_fetch_assoc($outstanding)):
                $has_out = true;
            ?>
                <tr>
                    <td><?= htmlspecialchars($o['tenant_name']) ?></td>
                    <td><?= htmlspecialchars($o['shop_number']) ?></td>
                    <td>
                        <span class="badge bg-warning text-dark"><?= $o['unpaid_bills'] ?></span>
                    </td>
                    <td class="text-danger fw-bold">
                        Rs. <?= number_format($o['total_due'], 0) ?>
                    </td>
                    <td>
                        <a href="/rental_system/ledger/index.php?tenant_id=<?php
                            // Get tenant id
                            $tid = mysqli_fetch_assoc(mysqli_query($conn,
                                "SELECT t.id FROM tenants t 
                                 JOIN shops s ON t.shop_id=s.id 
                                 WHERE t.name='" . mysqli_real_escape_string($conn, $o['tenant_name']) . "' LIMIT 1"
                            ));
                            echo $tid['id'];
                        ?>" class="btn btn-sm btn-outline-primary">
                            View Ledger
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
            <?php if (!$has_out): ?>
                <tr><td colspan="5" class="text-center text-success py-3">
                    <i class="bi bi-check-circle"></i> No outstanding dues!
                </td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>