
<?php
session_start();
include 'database.php';

if (
    !isset($_SESSION["user_id"]) ||
    !in_array($_SESSION["user_role"], ["Admin", "Manager"])
) {
    header("Location: login.php");
    exit;
}

$message = "";

$allowed_statuses = [
    "Pending",
    "In Transit",
    "Out for Delivery",
    "Delivered"
];

if (isset($_POST['update_status'])) {

    $parcel_id = (int) $_POST['parcel_id'];
    $status = $_POST['status'];
    $remarks = trim($_POST['remarks']);

    if ($parcel_id <= 0 || !in_array($status, $allowed_statuses)) {
        $message = "Invalid parcel or status selected!";
    } else {

        // Check parcel exists
        $check = mysqli_prepare(
            $conn,
            "SELECT id FROM parcels WHERE id = ?"
        );

        mysqli_stmt_bind_param($check, "i", $parcel_id);
        mysqli_stmt_execute($check);
        $check_result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($check_result) == 0) {
            $message = "Parcel not found!";
        } else {

            $sql = "INSERT INTO status_history
                    (parcel_id, status, remarks)
                    VALUES (?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "iss",
                $parcel_id,
                $status,
                $remarks
            );

            if (mysqli_stmt_execute($stmt)) {
                $message = "Parcel status updated successfully!";
            } else {
                $message = "Error updating status!";
            }
        }
    }
}

$parcels = mysqli_query(
    $conn,
    "SELECT id, tracking_number FROM parcels ORDER BY id DESC"
);

$result = mysqli_query($conn, "
    SELECT parcels.tracking_number,
           status_history.status,
           status_history.remarks,
           status_history.updated_at
    FROM status_history
    JOIN parcels ON status_history.parcel_id = parcels.id
    ORDER BY status_history.id DESC
");

function safe($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Parcel Status Update</title>
</head>
<body>

<h1>Parcel Status Update</h1>

<p><?php echo safe($message); ?></p>

<form method="POST">

    <label>Select Parcel:</label><br>

    <select name="parcel_id" required>
        <option value="">Select Tracking Number</option>

        <?php while ($p = mysqli_fetch_assoc($parcels)) { ?>
            <option value="<?php echo (int)$p['id']; ?>">
                <?php echo safe($p['tracking_number']); ?>
            </option>
        <?php } ?>

    </select>

    <br><br>

    <label>New Status:</label><br>

    <select name="status" required>
        <option value="">Select Status</option>
        <option value="Pending">Pending</option>
        <option value="In Transit">In Transit</option>
        <option value="Out for Delivery">Out for Delivery</option>
        <option value="Delivered">Delivered</option>
    </select>

    <br><br>

    <label>Remarks:</label><br>

    <textarea name="remarks"
              placeholder="Enter parcel update"></textarea>

    <br><br>

    <button type="submit" name="update_status">
        Update Status
    </button>

</form>

<hr>

<h2>Parcel Status History</h2>

<table border="1" cellpadding="10">

<tr>
    <th>Tracking Number</th>
    <th>Status</th>
    <th>Remarks</th>
    <th>Updated At</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?php echo safe($row['tracking_number']); ?></td>
    <td><?php echo safe($row['status']); ?></td>
    <td><?php echo safe($row['remarks']); ?></td>
    <td><?php echo safe($row['updated_at']); ?></td>
</tr>

<?php } ?>

</table>

<br>

<?php
if ($_SESSION["user_role"] === "Admin") {
    $back = "index.php";
} else {
    $back = "manager_dashboard.php";
}
?>

<a href="<?php echo $back; ?>">Back to Dashboard</a>

</body>
</html>
