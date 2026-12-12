
<?php
session_start();
include 'database.php';

if (!isset($_SESSION["user_id"]) ||
    !in_array($_SESSION["user_role"], ["Admin", "Manager"])) {
    header("Location: login.php");
    exit;
}

$message = "";

// Add Rider
if (isset($_POST['add_rider'])) {

    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $vehicle = trim($_POST['vehicle']);

    $sql = "INSERT INTO riders (name, phone, vehicle, status)
            VALUES (?, ?, ?, 'Available')";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $name, $phone, $vehicle);

    if (mysqli_stmt_execute($stmt)) {
        $message = "Rider added successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}

// Delete Rider - Admin Only
if (isset($_POST['delete_rider'])) {

    if ($_SESSION["user_role"] !== "Admin") {
        die("Access Denied! Only Admin can delete riders.");
    }

    $id = (int) $_POST['rider_id'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM riders WHERE id = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        $message = "Rider deleted successfully!";
    } else {
        $message = "Delete failed. This rider may have assigned parcels.";
    }
}

$result = mysqli_query($conn,
    "SELECT * FROM riders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Rider Management</title>
    <link rel="stylesheet" href="riders.css">
</head>
<body>

<div class="rider-container">

    <div class="page-header">
        <h1>Rider Management</h1>
        <p>Manage registered riders and their vehicle details</p>
        <p>Logged in as:
            <strong><?php echo htmlspecialchars($_SESSION["user_role"]); ?></strong>
        </p>
    </div>

    <div class="form-card">
        <h2>Add New Rider</h2>

        <?php if ($message != "") { ?>
            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php } ?>

        <form method="POST">

            <div class="form-group">
                <label>Rider Name</label>
                <input type="text" name="name"
                       placeholder="Enter rider name" required>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone"
                       placeholder="Enter phone number" required>
            </div>

            <div class="form-group">
                <label>Vehicle</label>
                <input type="text" name="vehicle"
                       placeholder="Bike / Motorcycle" required>
            </div>

            <button type="submit" name="add_rider">
                Add Rider
            </button>
        </form>
    </div>

    <div class="records-card">
        <h2>Registered Riders</h2>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Vehicle</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['id']); ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['vehicle']); ?></td>
                        <td>
                            <span class="status">
                                <?php echo htmlspecialchars($row['status']); ?>
                            </span>
                        </td>

                        <td>
                            <?php if ($_SESSION["user_role"] === "Admin") { ?>
                                <form method="POST"
                                      onsubmit="return confirm('Delete this rider?');">
                                    <input type="hidden" name="rider_id"
                                           value="<?php echo (int)$row['id']; ?>">
                                    <button type="submit"
                                            name="delete_rider"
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
