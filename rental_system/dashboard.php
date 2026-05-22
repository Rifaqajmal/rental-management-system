<?php
$pageTitle = "Dashboard";
require_once 'includes/header.php';

$total_shops     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM shops"))['c'];
$occupied_shops  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM shops WHERE status='occupied'"))['c'];
$total_tenants   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM tenants WHERE status='active'"))['c'];
$total_due       = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_amount - paid_amount) AS c FROM bills WHERE status != 'paid'"))['c'];
$month_collected = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount_paid) AS c FROM payments WHERE MONTH(payment_date)=MONTH(NOW()) AND YEAR(payment_date)=YEAR(NOW())"))['c'];
?>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 p-3 rounded"><i class="bi bi-building text-primary fs-4"></i></div>
                <div>
                    <div class="text-muted small">Total Shops</div>
                    <div class="fs-4 fw-bold"><?= $total_shops ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-success bg-opacity-10 p-3 rounded"><i class="bi bi-shop text-success fs-4"></i></div>
                <div>
                    <div class="text-muted small">Occupied</div>
                    <div class="fs-4 fw-bold"><?= $occupied_shops ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-warning bg-opacity-10 p-3 rounded"><i class="bi bi-people text-warning fs-4"></i></div>
                <div>
                    <div class="text-muted small">Active Tenants</div>
                    <div class="fs-4 fw-bold"><?= $total_tenants ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-danger bg-opacity-10 p-3 rounded"><i class="bi bi-exclamation-circle text-danger fs-4"></i></div>
                <div>
                    <div class="text-muted small">Total Dues</div>
                    <div class="fs-4 fw-bold">Rs. <?= number_format($total_due ?? 0, 0) ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">This Month's Collection</div>
            <div class="card-body">
                <h3 class="text-success">Rs. <?= number_format($month_collected ?? 0, 0) ?></h3>
                <p class="text-muted mb-0">Total payments received this month</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Quick Actions</div>
            <div class="card-body d-flex flex-wrap gap-2">
                <a href="/rental_system/shops/add.php" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus"></i> Add Shop</a>
                <a href="/rental_system/tenants/add.php" class="btn btn-sm btn-outline-success"><i class="bi bi-plus"></i> Add Tenant</a>
                <a href="/rental_system/bills/generate.php" class="btn btn-sm btn-outline-warning"><i class="bi bi-receipt"></i> Generate Bill</a>
                <a href="/rental_system/payments/record.php" class="btn btn-sm btn-outline-info"><i class="bi bi-cash"></i> Record Payment</a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>