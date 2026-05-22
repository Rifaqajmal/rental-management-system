<?php
$pageTitle = "Generate Bill";
require_once '../includes/header.php';

$tenants = mysqli_query($conn, "
    SELECT t.*, s.shop_number, s.monthly_rent 
    FROM tenants t 
    JOIN shops s ON t.shop_id = s.id 
    WHERE t.status = 'active'
    ORDER BY t.name
");

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tenant_id  = intval($_POST['tenant_id']);
    $bill_month = intval($_POST['bill_month']);
    $bill_year  = intval($_POST['bill_year']);

    // Get tenant + shop info
    $tdata = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT t.*, s.monthly_rent, s.id AS sid 
         FROM tenants t JOIN shops s ON t.shop_id=s.id 
         WHERE t.id=$tenant_id"
    ));

    if (!$tdata) {
        $error = "Tenant not found.";
    } else {
        // Check bill not already generated
        $exists = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT id FROM bills 
             WHERE tenant_id=$tenant_id AND bill_month=$bill_month AND bill_year=$bill_year"
        ));

        if ($exists) {
            $error = "Bill for this period already exists for this tenant.";
        } else {
            $rent = $tdata['monthly_rent'];

            // Calculate previous outstanding dues
            $dues_result = mysqli_fetch_assoc(mysqli_query($conn,
                "SELECT SUM(total_amount - paid_amount) AS dues 
                 FROM bills 
                 WHERE tenant_id=$tenant_id AND status != 'paid'"
            ));
            $previous_dues = floatval($dues_result['dues'] ?? 0);
            $total = $rent + $previous_dues;

            $stmt = mysqli_prepare($conn,
                "INSERT INTO bills 
                 (tenant_id, shop_id, bill_month, bill_year, rent_amount, previous_dues, total_amount) 
                 VALUES (?,?,?,?,?,?,?)"
            );
            mysqli_stmt_bind_param($stmt, "iiidddd",
                $tenant_id, $tdata['sid'], $bill_month, $bill_year, $rent, $previous_dues, $total
            );

            if (mysqli_stmt_execute($stmt)) {
                $new_bill_id = mysqli_insert_id($conn);
                header("Location: view.php?id=$new_bill_id&new=1"); exit();
            } else {
                $error = "Failed to generate bill.";
            }
        }
    }
}

$months = ['1'=>'January','2'=>'February','3'=>'March','4'=>'April',
           '5'=>'May','6'=>'June','7'=>'July','8'=>'August',
           '9'=>'September','10'=>'October','11'=>'November','12'=>'December'];
?>

<div class="card border-0 shadow-sm" style="max-width:500px">
    <div class="card-header bg-white fw-bold">Generate Monthly Bill</div>
    <div class="card-body">
        <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Select Tenant *</label>
                <select name="tenant_id" class="form-select" required>
                    <option value="">-- Select Tenant --</option>
                    <?php 
                    // Reset pointer
                    mysqli_data_seek($tenants, 0);
                    while ($t = mysqli_fetch_assoc($tenants)): ?>
                        <option value="<?= $t['id'] ?>">
                            <?= htmlspecialchars($t['name']) ?> — Shop <?= htmlspecialchars($t['shop_number']) ?>
                            (Rs. <?= number_format($t['monthly_rent'], 0) ?>/mo)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="row">
                <div class="col mb-3">
                    <label class="form-label">Month *</label>
                    <select name="bill_month" class="form-select" required>
                        <?php foreach ($months as $num => $name): ?>
                            <option value="<?= $num ?>" <?= $num == date('n') ? 'selected' : '' ?>>
                                <?= $name ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col mb-3">
                    <label class="form-label">Year *</label>
                    <select name="bill_year" class="form-select" required>
                        <?php for ($y = date('Y'); $y >= date('Y')-3; $y--): ?>
                            <option value="<?= $y ?>"><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
            <div class="alert alert-info small mb-3">
                <i class="bi bi-info-circle"></i> 
                Previous outstanding dues will be <strong>automatically added</strong> to the bill total.
            </div>
            <button type="submit" class="btn btn-primary">Generate Bill</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>