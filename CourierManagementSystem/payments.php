
<?php
session_start();
include 'database.php';

if (!isset($_SESSION["user_id"]) ||
    !in_array($_SESSION["user_role"], ["Admin", "Manager"])) {
    header("Location: login.php");
    exit;
}

$message = "";

// Save Payment
if (isset($_POST['save_payment'])) {

    $parcel_id = (int) $_POST['parcel_id'];
    $amount = (float) $_POST['amount'];
    $method = $_POST['payment_method'];
    $payment_status = $_POST['payment_status'];

    if ($amount <= 0) {
        $message = "Amount must be greater than zero!";
    } else {

        $sql = "INSERT INTO payments
                (parcel_id, amount, payment_method, payment_status)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt, "idss",
            $parcel_id, $amount, $method, $payment_status
        );

        if (mysqli_stmt_execute($stmt)) {
            $message = "Payment saved successfully!";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}

// Delete Payment - Admin Only
if (isset($_POST['delete_payment'])) {

    if ($_SESSION["user_role"] !== "Admin") {
        die("Access Denied! Only Admin can delete payments.");
    }

    $id = (int) $_POST['payment_id'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM payments WHERE id = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        $message = "Payment deleted successfully!";
    } else {
        $message = "Payment deletion failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payments Management</title>
    <link rel="stylesheet" href="payments.css">
</head>
<body>

<div class="payment-container">

    <div class="page-header">
        <h1>Payments Management</h1>
        <p>Manage parcel payments and payment records</p>
        <p>Logged in as:
            <strong><?php echo htmlspecialchars($_SESSION["user_role"]); ?></strong>
        </p>
    </div>

    <div class="form-card">
        <h2>Add New Payment</h2>

        <?php if ($message != "") { ?>
            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php } ?>

        <form method="POST">

            <div class="form-group">
                <label>Select Parcel</label>
                <select name="parcel_id" required>
                    <option value="">Select Tracking Number</option>

                    <?php
                    $parcels = mysqli_query($conn, "SELECT * FROM parcels");
                    while ($p = mysqli_fetch_assoc($parcels)) {
                    ?>
                        <option value="<?php echo (int)$p['id']; ?>">
                            <?php echo htmlspecialchars($p['tracking_number']); ?>
                            - <?php echo htmlspecialchars($p['receiver_name']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Payment Amount</label>
                <input type="number" name="amount"
                       step="0.01" min="0.01" required
                       placeholder="Enter payment amount">
            </div>

            <div class="form-group">
                <label>Payment Method</label>
                <select name="payment_method" required>
                    <option value="">Select Method</option>
                    <option value="Cash">Cash</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                    <option value="EasyPaisa">EasyPaisa</option>
                    <option value="JazzCash">JazzCash</option>
                </select>
            </div>

            <div class="form-group">
                <label>Payment Status</label>
                <select name="payment_status" required>
                    <option value="Unpaid">Unpaid</option>
                    <option value="Paid">Paid</option>
                </select>
            </div>

            <button type="submit" name="save_payment">
                Save Payment
            </button>
        </form>
    </div>

    <div class="records-card">
        <h2>Payment Records</h2>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Tracking Number</th>
                        <th>Receiver</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Receipt</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $result = mysqli_query($conn, "
                    SELECT payments.*, parcels.tracking_number,
                           parcels.receiver_name
                    FROM payments
                    JOIN parcels ON payments.parcel_id = parcels.id
                    ORDER BY payments.id DESC
                ");

                while ($row = mysqli_fetch_assoc($result)) {
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['tracking_number']); ?></td>
                        <td><?php echo htmlspecialchars($row['receiver_name']); ?></td>
                        <td>Rs. <?php echo htmlspecialchars($row['amount']); ?></td>
                        <td><?php echo htmlspecialchars($row['payment_method'] ?? ''); ?></td>
                        <td>
                            <span class="status">
                                <?php echo htmlspecialchars($row['payment_status']); ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($row['payment_date']); ?></td>

                        <td>
                            <a class="receipt-link"
                               href="receipt.php?id=<?php echo (int)$row['id']; ?>">
                                View Receipt
                            </a>
                        </td>

                        <td>
                            <?php if ($_SESSION["user_role"] === "Admin") { ?>
                                <form method="POST"
                                      onsubmit="return confirm('Delete this payment?');">
                                    <input type="hidden" name="payment_id"
                                           value="<?php echo (int)$row['id']; ?>">
                                    <button type="submit"
                                            name="delete_payment"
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

    <a class="back-link"
       href="<?php echo $_SESSION['user_role'] === 'Admin' ? 'index.php' : 'manager_dashboard.php'; ?>">
        Back to Dashboard
    </a>

</div>
</body>
</html>
