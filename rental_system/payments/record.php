<?php
$pageTitle = "Record Payment";
require_once '../includes/header.php';

// If bill_id passed from bills page, preselect it
$preselected_bill = intval($_GET['bill_id'] ?? 0);

// Get all unpaid/partial bills for dropdown
$unpaid_bills = mysqli_query($conn, "
    SELECT b.*, t.name AS tenant_name, s.shop_number
    FROM bills b
    JOIN tenants t ON b.tenant_id = t.id
    JOIN shops s ON b.shop_id = s.id
    WHERE b.status != 'paid'
    ORDER BY b.bill_year DESC, b.bill_month DESC
");

$months = ['','Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bill_id       = intval($_POST['bill_id']);
    $amount_paid   = floatval($_POST['amount_paid']);
    $payment_date  = $_POST['payment_date'];
    $payment_method = $_POST['payment_method'];
    $notes         = trim($_POST['notes']);

    // Get bill details
    $bill = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT * FROM bills WHERE id=$bill_id"
    ));

    if (!$bill) {
        $error = "Bill not found.";
    } elseif ($amount_paid <= 0) {
        $error = "Amount must be greater than 0.";
    } else {
        $balance = $bill['total_amount'] - $bill['paid_amount'];

        if ($amount_paid > $balance) {
            $error = "Amount paid (Rs. " . number_format($amount_paid, 0) . 
                     ") cannot exceed balance due (Rs. " . number_format($balance, 0) . ").";
        } else {
            // Insert payment
            $stmt = mysqli_prepare($conn,
                "INSERT INTO payments (bill_id, tenant_id, amount_paid, payment_date, payment_method, notes)
                 VALUES (?,?,?,?,?,?)"
            );
            mysqli_stmt_bind_param($stmt, "iidsss",
                $bill_id, $bill['tenant_id'], $amount_paid, $payment_date, $payment_method, $notes
            );
            mysqli_stmt_execute($stmt);
            $payment_id = mysqli_insert_id($conn);

            // Update bill paid_amount and status
            $new_paid  = $bill['paid_amount'] + $amount_paid;
            $new_status = ($new_paid >= $bill['total_amount']) ? 'paid' : 'partial';

            mysqli_query($conn,
                "UPDATE bills SET paid_amount=$new_paid, status='$new_status' WHERE id=$bill_id"
            );

            header("Location: receipt.php?payment_id=$payment_id");
            exit();
        }
    }
}
?>

<div class="card border-0 shadow-sm" style="max-width:520px">
    <div class="card-header bg-white fw-bold">Record Payment</div>
    <div class="card-body">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Select Bill *</label>
                <select name="bill_id" id="bill_id" class="form-select" required
                        onchange="updateBalance(this)">
                    <option value="">-- Select Unpaid Bill --</option>
                    <?php while ($b = mysqli_fetch_assoc($unpaid_bills)): 
                        $bal = $b['total_amount'] - $b['paid_amount'];
                    ?>
                        <option value="<?= $b['id'] ?>"
                            data-balance="<?= $bal ?>"
                            <?= $b['id'] == $preselected_bill ? 'selected' : '' ?>>
                            <?= htmlspecialchars($b['tenant_name']) ?> —
                            Shop <?= htmlspecialchars($b['shop_number']) ?> —
                            <?= $months[$b['bill_month']] ?> <?= $b['bill_year'] ?> —
                            Due: Rs. <?= number_format($bal, 0) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Balance info box -->
            <div class="alert alert-warning py-2 small" id="balance-box" style="display:none">
                <i class="bi bi-info-circle"></i>
                Balance due: <strong id="balance-display">Rs. 0</strong>
            </div>

            <div class="mb-3">
                <label class="form-label">Amount Paid (Rs.) *</label>
                <input type="number" name="amount_paid" id="amount_paid"
                       class="form-control" step="0.01" min="1" required
                       placeholder="Enter amount">
            </div>
            <div class="mb-3">
                <label class="form-label">Payment Date *</label>
                <input type="date" name="payment_date" class="form-control"
                       value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Payment Method</label>
                <select name="payment_method" class="form-select">
                    <option value="cash">Cash</option>
                    <option value="bank_transfer">Bank Transfer</option>
                    <option value="cheque">Cheque</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Notes</label>
                <input type="text" name="notes" class="form-control"
                       placeholder="Optional note">
            </div>
            <button type="submit" class="btn btn-success">
                <i class="bi bi-cash-coin me-1"></i> Record Payment
            </button>
            <a href="/rental_system/bills/index.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<script>
// Auto-fill balance when bill selected
function updateBalance(sel) {
    const opt = sel.options[sel.selectedIndex];
    const bal = opt.getAttribute('data-balance');
    if (bal) {
        document.getElementById('balance-box').style.display = 'block';
        document.getElementById('balance-display').textContent = 'Rs. ' + parseFloat(bal).toLocaleString();
        document.getElementById('amount_paid').max = bal;
        document.getElementById('amount_paid').value = bal; // prefill full amount
    } else {
        document.getElementById('balance-box').style.display = 'none';
    }
}

// Trigger on page load if preselected
window.onload = function() {
    const sel = document.getElementById('bill_id');
    if (sel.value) updateBalance(sel);
}
</script>

<?php require_once '../includes/footer.php'; ?>