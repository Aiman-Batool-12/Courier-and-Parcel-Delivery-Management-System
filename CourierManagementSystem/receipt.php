<?php
include 'database.php';

$payment_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = mysqli_prepare($conn, "
    SELECT payments.*, parcels.tracking_number,
           parcels.receiver_name, parcels.receiver_phone,
           parcels.destination
    FROM payments
    JOIN parcels ON payments.parcel_id = parcels.id
    WHERE payments.id = ?
");

mysqli_stmt_bind_param($stmt, "i", $payment_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$receipt = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Receipt</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 30px;
        }

        .receipt {
            background: white;
            max-width: 600px;
            margin: auto;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 12px;
        }

        h1, h2 {
            text-align: center;
            color: #1e3a8a;
        }

        .details {
            line-height: 2;
        }

        .amount {
            background: #e0f2fe;
            padding: 15px;
            font-size: 22px;
            text-align: center;
            font-weight: bold;
        }

        button {
            background: #1e3a8a;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .receipt {
                border: none;
                box-shadow: none;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>

<?php if ($receipt) { ?>

<div class="receipt">

    <h1>Courier Management System</h1>
    <h2>Payment Receipt</h2>

    <hr>

    <div class="details">

        <p><b>Receipt ID:</b> <?php echo $receipt['id']; ?></p>

        <p><b>Tracking Number:</b>
        <?php echo htmlspecialchars($receipt['tracking_number']); ?></p>

        <p><b>Receiver Name:</b>
        <?php echo htmlspecialchars($receipt['receiver_name']); ?></p>

        <p><b>Phone:</b>
        <?php echo htmlspecialchars($receipt['receiver_phone']); ?></p>

        <p><b>Destination:</b>
        <?php echo htmlspecialchars($receipt['destination']); ?></p>

        <p><b>Payment Method:</b>
        <?php echo htmlspecialchars($receipt['payment_method'] ?? ''); ?></p>

        <p><b>Payment Status:</b>
        <?php echo htmlspecialchars($receipt['payment_status']); ?></p>

        <p><b>Payment Date:</b>
        <?php echo htmlspecialchars($receipt['payment_date']); ?></p>

    </div>

    <div class="amount">
        Amount: Rs. <?php echo number_format($receipt['amount'], 2); ?>
    </div>

    <br>

    <p style="text-align:center;">
        Thank you for using our courier service!
    </p>

    <div class="no-print" style="text-align:center;">
        <button onclick="window.print()">Print Receipt</button>
        <br><br>
        <a href="payments.php">Back to Payments</a>
    </div>

</div>

<?php } else { ?>

    <h2>Receipt not found!</h2>
    <p>Invalid payment record.</p>
    <a href="payments.php">Back to Payments</a>

<?php } ?>

</body>
</html>