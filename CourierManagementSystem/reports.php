<?php
session_start();
include 'database.php';

if (!isset($_SESSION["user_id"]) ||
    $_SESSION["user_role"] !== "Admin") {
    header("Location: manager_dashboard.php");
    exit;
}

$customers = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM customers"));

$parcels = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM parcels"));

$riders = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM riders"));

$delivered = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(DISTINCT parcel_id) AS total
     FROM status_history
     WHERE status = 'Delivered'"));

$payments = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT SUM(amount) AS total FROM payments
     WHERE payment_status = 'Paid'"));

$unpaid = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM payments
     WHERE payment_status = 'Unpaid'"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Courier Reports</title>
    <link rel="stylesheet" href="reports.css">
</head>

<body>

<div class="dashboard">

    <h1>📊 Courier Management Reports</h1>

    <p class="subtitle">Overview of your courier business</p>

    <div class="report-grid">

        <div class="report-card customers">
            <div class="icon">👥</div>
            <h2>Customers</h2>
            <p class="number"><?php echo $customers['total']; ?></p>
            <p class="description">Total Registered Customers</p>
        </div>

        <div class="report-card parcels">
            <div class="icon">📦</div>
            <h2>Parcels</h2>
            <p class="number"><?php echo $parcels['total']; ?></p>
            <p class="description">Total Parcels</p>
        </div>

        <div class="report-card riders">
            <div class="icon">🛵</div>
            <h2>Riders</h2>
            <p class="number"><?php echo $riders['total']; ?></p>
            <p class="description">Total Riders</p>
        </div>

        <div class="report-card delivery">
            <div class="icon">✅</div>
            <h2>Delivered</h2>
            <p class="number"><?php echo $delivered['total']; ?></p>
            <p class="description">Delivered Parcels</p>
        </div>

        <div class="report-card payments">
            <div class="icon">💰</div>
            <h2>Payments</h2>
            <p class="number">
                Rs. <?php echo number_format($payments['total'] ?? 0, 2); ?>
            </p>
            <p class="description">Total Paid Amount</p>
        </div>

        <div class="report-card unpaid">
            <div class="icon">⏳</div>
            <h2>Unpaid</h2>
            <p class="number"><?php echo $unpaid['total']; ?></p>
            <p class="description">Unpaid Payments</p>
        </div>

    </div>

    <h2 class="section-title">Management Navigation</h2>

    <div class="navigation">

        <a href="tracking.php">📦 Parcel Tracking</a>

        <a href="payments.php">💰 Payments</a>

        <a href="assign.php">🛵 Rider Assignment</a>

        <a href="riders.php">👥 Rider Management</a>

        <a href="customers.php">👤 Customer Management</a>

        <a href="booking.php">📋 Parcel Booking</a>

    </div>

</div>

</body>
</html>