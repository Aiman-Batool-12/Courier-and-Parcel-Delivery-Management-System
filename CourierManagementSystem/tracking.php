<?php
session_start();
include 'database.php';

if (!isset($_SESSION["user_id"]) ||
    !in_array($_SESSION["user_role"], ["Admin", "Manager"])) {
    header("Location: login.php");
    exit;
}
$parcel = null;
$history = null;
$message = "";

if (isset($_POST['track_parcel'])) {

    $tracking = trim($_POST['tracking_number']);

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM parcels WHERE tracking_number = ?");

    mysqli_stmt_bind_param($stmt, "s", $tracking);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $parcel = mysqli_fetch_assoc($result);

    if ($parcel) {

        $history_stmt = mysqli_prepare($conn,
            "SELECT status, remarks, updated_at
             FROM status_history
             WHERE parcel_id = ?
             ORDER BY id DESC");

        mysqli_stmt_bind_param($history_stmt, "i", $parcel['id']);
        mysqli_stmt_execute($history_stmt);

        $history = mysqli_stmt_get_result($history_stmt);

    } else {
        $message = "Parcel not found! Please check your tracking number.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Parcel Tracking</title>
    <link rel="stylesheet" href="tracking.css">
</head>
<body>

<div class="tracking-container">

    <div class="header">
        <h1>Parcel Tracking</h1>
        <p>Track your shipment and view its delivery progress</p>
    </div>

    <div class="search-card">

        <h2>Track Your Parcel</h2>

        <form method="POST">

            <label>Tracking Number</label>

            <input type="text"
                   name="tracking_number"
                   placeholder="Enter tracking number"
                   required>

            <button type="submit" name="track_parcel">
                Track Parcel
            </button>

        </form>

        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>

    </div>

    <?php if ($parcel) { ?>

    <div class="details-card">

        <h2>Parcel Details</h2>

        <div class="details-grid">

            <div class="detail">
                <span>Tracking Number</span>
                <strong><?php echo htmlspecialchars($parcel['tracking_number']); ?></strong>
            </div>

            <div class="detail">
                <span>Receiver Name</span>
                <strong><?php echo htmlspecialchars($parcel['receiver_name']); ?></strong>
            </div>

            <div class="detail">
                <span>Receiver Phone</span>
                <strong><?php echo htmlspecialchars($parcel['receiver_phone']); ?></strong>
            </div>

            <div class="detail">
                <span>Destination</span>
                <strong><?php echo htmlspecialchars($parcel['destination']); ?></strong>
            </div>

            <div class="detail">
                <span>Weight</span>
                <strong><?php echo htmlspecialchars($parcel['weight']); ?> kg</strong>
            </div>

            <div class="detail">
                <span>Delivery Charges</span>
                <strong>Rs. <?php echo htmlspecialchars($parcel['delivery_charges']); ?></strong>
            </div>

            <div class="detail">
                <span>Booking Date</span>
                <strong><?php echo htmlspecialchars($parcel['booking_date']); ?></strong>
            </div>

            <div class="detail">
                <span>Current Status</span>
                <strong class="status">

                <?php
                $latest_status = mysqli_query($conn,
                    "SELECT status FROM status_history
                     WHERE parcel_id = " . (int)$parcel['id'] . "
                     ORDER BY id DESC LIMIT 1");

                $latest = mysqli_fetch_assoc($latest_status);

                echo htmlspecialchars(
                    $latest ? $latest['status'] : $parcel['status']
                );
                ?>

                </strong>
            </div>

        </div>

    </div>

    <div class="history-card">

        <h2>Status History</h2>

        <div class="table-container">

            <table>

                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Remarks</th>
                        <th>Update Time</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($history && mysqli_num_rows($history) > 0) { ?>

                    <?php while ($h = mysqli_fetch_assoc($history)) { ?>

                        <tr>
                            <td><?php echo htmlspecialchars($h['status']); ?></td>
                            <td><?php echo htmlspecialchars($h['remarks'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($h['updated_at']); ?></td>
                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="3">No status updates available.</td>
                    </tr>

                <?php } ?>

                </tbody>
            </table>

        </div>

    </div>

    <?php } ?>

</div>

</body>
</html>