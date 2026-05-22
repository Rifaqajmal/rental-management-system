<?php
if (!isset($conn)) {
    require_once $_SERVER['DOCUMENT_ROOT'] . '/rental_system/config/db.php';
}
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar {
            min-height: 100vh;
            background: #1a1a2e;
            padding-top: 20px;
        }
        .sidebar a {
            color: #ccc;
            display: block;
            padding: 10px 20px;
            text-decoration: none;
            font-size: 15px;
            border-radius: 4px;
            margin: 2px 8px;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #16213e;
            color: #fff;
        }
        .sidebar .brand {
            color: #fff;
            font-size: 20px;
            font-weight: bold;
            padding: 10px 20px 20px;
            border-bottom: 1px solid #333;
            margin-bottom: 10px;
        }
        .main-content { padding: 25px; }
        .topbar {
            background: #fff;
            padding: 12px 25px;
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar" style="width:240px; min-width:240px;">
        <div class="brand"><i class="bi bi-shop"></i> RentalMS</div>
        <a href="/rental_system/dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
        <a href="/rental_system/shops/index.php"><i class="bi bi-building me-2"></i>Shops</a>
        <a href="/rental_system/tenants/index.php"><i class="bi bi-people me-2"></i>Tenants</a>
        <a href="/rental_system/bills/index.php"><i class="bi bi-receipt me-2"></i>Bills</a>
        <a href="/rental_system/payments/record.php"><i class="bi bi-cash-coin me-2"></i>Payments</a>
        <a href="/rental_system/ledger/index.php"><i class="bi bi-journal-text me-2"></i>Ledger</a>
        <a href="/rental_system/reports/index.php"><i class="bi bi-bar-chart me-2"></i>Reports</a>
        <hr style="border-color:#333;">
        <a href="/rental_system/auth/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
    </div>

    <!-- Page Content -->
    <div class="flex-grow-1">
        <div class="topbar">
            <strong><?= $pageTitle ?? 'Dashboard' ?></strong>
            <span class="text-muted">Welcome, <b><?= htmlspecialchars($_SESSION['username']) ?></b></span>
        </div>
        <div class="main-content">