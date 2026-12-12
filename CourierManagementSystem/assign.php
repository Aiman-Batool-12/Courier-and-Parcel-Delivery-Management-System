
<?php
session_start();
include 'database.php';

if (!isset($_SESSION["user_id"]) ||
    !in_array($_SESSION["user_role"], ["Admin", "Manager"])) {
    header("Location: login.php");
    exit;
}

$message = "";

// Assign Parcel
if (isset($_POST['assign_parcel'])) {

    $parcel_id = (int) $_POST['parcel_id'];
    $rider_id = (int) $_POST['rider_id'];

    $check = mysqli_prepare($conn,
        "SELECT id FROM assignments WHERE parcel_id = ?");

    mysqli_stmt_bind_param($check, "i", $parcel_id);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);

    if (mysqli_stmt_num_rows($check) > 0) {
        $message = "This parcel is already assigned!";
    } else {

        $sql = "INSERT INTO assignments (parcel_id, rider_id)
                VALUES (?, ?)";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $parcel_id, $rider_id);

        if (mysqli_stmt_execute($stmt)) {

            $update = mysqli_prepare($conn,
                "UPDATE riders SET status = 'Busy' WHERE id = ?");

            mysqli_stmt_bind_param($update, "i", $rider_id);
            mysqli_stmt_execute($update);

            $message = "Rider assigned successfully!";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}

// Delete Assignment - Admin Only
if (isset($_POST['delete_assignment'])) {

    if ($_SESSION["user_role"] !== "Admin") {
        die("Access Denied! Only Admin can delete assignments.");
    }

    $assignment_id = (int) $_POST['assignment_id'];

    // Get rider ID before deleting assignment
    $get = mysqli_prepare($conn,
        "SELECT rider_id FROM assignments WHERE id = ?");

    mysqli_stmt_bind_param($get, "i", $assignment_id);
    mysqli_stmt_execute($get);
    $data = mysqli_stmt_get_result($get);
    $assignment = mysqli_fetch_assoc($data);

    if ($assignment) {

        $rider_id = (int) $assignment['rider_id'];

        $delete = mysqli_prepare($conn,
            "DELETE FROM assignments WHERE id = ?");

        mysqli_stmt_bind_param($delete, "i", $assignment_id);

        if (mysqli_stmt_execute($delete)) {

            // Check whether rider has another assignment
            $checkRider = mysqli_prepare($conn,
                "SELECT id FROM assignments WHERE rider_id = ?");

            mysqli_stmt_bind_param($checkRider, "i", $rider_id);
            mysqli_stmt_execute($checkRider);
            mysqli_stmt_store_result($checkRider);

            if (mysqli_stmt_num_rows($checkRider) == 0) {
                $update = mysqli_prepare($conn,
                    "UPDATE riders SET status = 'Available' WHERE id = ?");
                mysqli_stmt_bind_param($update, "i", $rider_id);
                mysqli_stmt_execute($update);
            }

            $message = "Assignment deleted successfully!";
        } else {
            $message = "Delete failed!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Rider Assignment</title>
    <link rel="stylesheet" href="assign.css">
</head>
<body>

<div class="assignment-container">

    <div class="page-header">
        <h1>Rider Assignment</h1>
        <p>Assign parcels to available delivery riders</p>
        <p>Logged in as:
            <strong><?php echo htmlspecialchars($_SESSION["user_role"]); ?></strong>
        </p>
    </div>

    <div class="form-card">
        <h2>Assign New Parcel</h2>

        <?php if ($message != "") { ?>
            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php } ?>

        <form method="POST">

            <div class="form-group">
                <label>Select Parcel</label>
                <select name="parcel_id" required>
                    <option value="">Select Parcel</option>

                    <?php
                    $parcels = mysqli_query($conn, "SELECT * FROM parcels");
                    while ($p = mysqli_fetch_assoc($parcels)) {
                    ?>
                        <option value="<?php echo (int)$p['id']; ?>">
                            <?php echo htmlspecialchars($p['tracking_number']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Select Available Rider</label>
                <select name="rider_id" required>
                    <option value="">Select Rider</option>

                    <?php
                    $riders = mysqli_query($conn,
                        "SELECT * FROM riders WHERE status = 'Available'");
                    while ($r = mysqli_fetch_assoc($riders)) {
                    ?>
                        <option value="<?php echo (int)$r['id']; ?>">
                            <?php echo htmlspecialchars($r['name']); ?>
                            - <?php echo htmlspecialchars($r['vehicle']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <button type="submit" name="assign_parcel">
                Assign Rider
            </button>
        </form>
    </div>

    <div class="records-card">
        <h2>Assigned Parcels</h2>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Tracking Number</th>
                        <th>Receiver</th>
                        <th>Rider</th>
                        <th>Phone</th>
                        <th>Assigned Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $result = mysqli_query($conn, "
                    SELECT assignments.id AS assignment_id,
                           parcels.tracking_number,
                           parcels.receiver_name,
                           riders.name AS rider_name,
                           riders.phone,
                           assignments.assigned_date
                    FROM assignments
                    JOIN parcels ON assignments.parcel_id = parcels.id
                    JOIN riders ON assignments.rider_id = riders.id
                    ORDER BY assignments.id DESC
                ");

                while ($row = mysqli_fetch_assoc($result)) {
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['tracking_number']); ?></td>
                        <td><?php echo htmlspecialchars($row['receiver_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['rider_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['assigned_date']); ?></td>

                        <td>
                            <?php if ($_SESSION["user_role"] === "Admin") { ?>
                                <form method="POST"
                                      onsubmit="return confirm('Delete this assignment?');">
                                    <input type="hidden" name="assignment_id"
                                           value="<?php echo (int)$row['assignment_id']; ?>">
                                    <button type="submit"
                                            name="delete_assignment"
                                            style="background:#dc2626;color:white;">
                                        Delete
                                    </button>
                                </form>
                            <?php } else { ?>
                                View Only
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <a href="<?php echo $_SESSION['user_role'] === 'Admin' ? 'index.php' : 'manager_dashboard.php'; ?>"
       class="back-link">Back to Dashboard</a>

</div>
</body>
</html>
