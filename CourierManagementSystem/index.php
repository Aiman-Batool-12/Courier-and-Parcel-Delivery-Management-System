
<?php
session_start();
include 'database.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
if ($_SESSION["user_role"] !== "Admin") {
    header("Location: manager_dashboard.php");
    exit;
}

// Total parcels
$totalQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM parcels");
$totalParcels = mysqli_fetch_assoc($totalQuery)['total'];

// Pending parcels
$pendingQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM parcels WHERE status = 'Pending'");
$pendingParcels = mysqli_fetch_assoc($pendingQuery)['total'];

// Delivered parcels
$deliveredQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM parcels WHERE status = 'Delivered'");
$deliveredParcels = mysqli_fetch_assoc($deliveredQuery)['total'];

// Total riders
$ridersQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM riders");
$activeRiders = mysqli_fetch_assoc($ridersQuery)['total'];

// Recent 5 parcels
$recentQuery = mysqli_query($conn, "
    SELECT parcels.tracking_number,
           customers.name,
           parcels.destination,
           parcels.status
    FROM parcels
    JOIN customers ON parcels.customer_id = customers.id
    ORDER BY parcels.id DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Courier Management Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fa;
        }

        .sidebar {
            width: 258px;
            height: 100vh;
            background: #172554;
            color: white;
            position: fixed;
            padding: 25px;
        }

        .sidebar h2 {
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 14px;
            margin-bottom: 10px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: #334155;
            padding-left: 20px;
        }

        .main {
            margin-left: 258px;
            padding: 30px;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            color: #172554;
            margin-bottom: 8px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px #ddd;
        }

        .card h3 {
            color: #64748b;
            font-size: 16px;
            margin-bottom: 15px;
        }

        .card p {
            font-size: 30px;
            font-weight: bold;
            color: #172554;
        }

        .table-box {
            margin-top: 30px;
            background: white;
            padding: 25px;
            border-radius: 12px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #f1f5f9;
        }

        .status {
            color: #2563eb;
            font-weight: bold;
        }

        @media(max-width: 900px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">

    <h2>📦 Courier System</h2>

    <a href="index.php">Dashboard</a>
    <a href="booking.php">Parcel Booking</a>
    <a href="tracking.php">All Parcels / Tracking</a>
    <a href="customers.php">Customers</a>
    <a href="riders.php">Riders</a>
    <a href="assign.php">Assignments</a>
    <a href="payments.php">Payments</a>
    <a href="reports.php">Reports</a>
    <a href="logout.php">Logout</a>

</div>

<div class="main">

    <div class="header">
        <h1>Dashboard</h1>
        <p>Welcome to Courier and Parcel Delivery Management System</p>
    </div>

    <div class="cards">

        <div class="card">
            <h3>Total Parcels</h3>
            <p><?php echo $totalParcels; ?></p>
        </div>

        <div class="card">
            <h3>Pending Parcels</h3>
            <p><?php echo $pendingParcels; ?></p>
        </div>

        <div class="card">
            <h3>Delivered Parcels</h3>
            <p><?php echo $deliveredParcels; ?></p>
        </div>

        <div class="card">
            <h3>Active Riders</h3>
            <p><?php echo $activeRiders; ?></p>
        </div>

    </div>

    <div class="table-box">

        <h2>Recent Parcel Bookings</h2>

        <table>
            <tr>
                <th>Tracking ID</th>
                <th>Customer</th>
                <th>Destination</th>
                <th>Status</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($recentQuery)) { ?>

            <tr>
                <td><?php echo htmlspecialchars($row['tracking_number']); ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['destination']); ?></td>
                <td class="status"><?php echo htmlspecialchars($row['status']); ?></td>
            </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>

