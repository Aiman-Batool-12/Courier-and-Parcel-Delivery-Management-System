
<?php
session_start();
include 'database.php';

if (!isset($_SESSION['user_id']) ||
    $_SESSION['user_role'] !== 'Manager') {
    header("Location: login.php");
    exit;
}

$total = mysqli_fetch_assoc(mysqli_query(
    $conn, "SELECT COUNT(*) AS total FROM parcels"
))['total'];

$pending = mysqli_fetch_assoc(mysqli_query(
    $conn, "SELECT COUNT(*) AS total FROM parcels WHERE status='Pending'"
))['total'];

$delivered = mysqli_fetch_assoc(mysqli_query(
    $conn, "SELECT COUNT(*) AS total FROM parcels WHERE status='Delivered'"
))['total'];

$riders = mysqli_fetch_assoc(mysqli_query(
    $conn, "SELECT COUNT(*) AS total FROM riders"
))['total'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Manager Dashboard</title>
<style>
* {box-sizing:border-box;font-family:Arial}
body {margin:0;background:#0f172a;color:white}
.sidebar {
    width:250px;height:100vh;position:fixed;
    background:#172554;padding:25px;
}
.sidebar h2 {margin-bottom:35px}
.sidebar a {
    display:block;color:white;text-decoration:none;
    padding:14px;margin:8px 0;border-radius:7px;
}
.sidebar a:hover {background:#334155}
.main {margin-left:250px;padding:35px}
h1 {margin-bottom:10px}
.cards {
    display:grid;grid-template-columns:repeat(4,1fr);
    gap:20px;margin-top:35px
}
.card {
    background:#1e293b;padding:25px;
    border-radius:12px;border:1px solid #334155
}
.card h3 {color:#94a3b8;font-size:16px}
.card p {font-size:32px;font-weight:bold;color:#38bdf8}
.welcome {color:#94a3b8}
@media(max-width:800px) {
    .sidebar {position:relative;width:100%;height:auto}
    .main {margin-left:0}
    .cards {grid-template-columns:repeat(2,1fr)}
}
</style>
</head>
<body>

<div class="sidebar">
    <h2>📦 Manager Panel</h2>
    <a href="manager_dashboard.php">Dashboard</a>
    <a href="booking.php">Parcel Booking</a>
    <a href="customers.php">Customers</a>
    <a href="tracking.php">Tracking</a>
    <a href="assign.php">Rider Assignment</a>
    <a href="riders.php">Riders</a>
    <a href="status_update.php">Update Status</a>
    <a href="payments.php">Payments</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <h1>Manager Dashboard</h1>
    <p class="welcome">
        Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
    </p>

    <div class="cards">
        <div class="card">
            <h3>Total Parcels</h3>
            <p><?php echo $total; ?></p>
        </div>
        <div class="card">
            <h3>Pending Parcels</h3>
            <p><?php echo $pending; ?></p>
        </div>
        <div class="card">
            <h3>Delivered Parcels</h3>
            <p><?php echo $delivered; ?></p>
        </div>
        <div class="card">
            <h3>Total Riders</h3>
            <p><?php echo $riders; ?></p>
        </div>
    </div>
</div>

</body>
</html>
