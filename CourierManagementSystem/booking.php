
<?php
session_start();
include 'database.php';

if (!isset($_SESSION["user_id"]) ||
    !in_array($_SESSION["user_role"], ["Admin", "Manager"])) {
    header("Location: login.php");
    exit;
}
$message = "";

if (isset($_POST['book_parcel'])) {

    $tracking = "CR" . rand(100000, 999999);
    $customer_id = $_POST['customer_id'];
    $receiver = $_POST['receiver_name'];
    $phone = $_POST['receiver_phone'];
    $destination = $_POST['destination'];
    $weight = $_POST['weight'];
    $charges = $_POST['charges'];

    $sql = "INSERT INTO parcels
    (tracking_number, customer_id, receiver_name, receiver_phone,
    destination, weight, delivery_charges)
    VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sisssdd",
        $tracking,
        $customer_id,
        $receiver,
        $phone,
        $destination,
        $weight,
        $charges
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Parcel booked successfully! Tracking Number: " . $tracking;
    } else {
        $message = "Booking failed: " . mysqli_error($conn);
    }
}

$result = mysqli_query($conn, "
    SELECT parcels.*, customers.name AS sender_name
    FROM parcels
    JOIN customers ON parcels.customer_id = customers.id
    ORDER BY parcels.id DESC
");

$customers = mysqli_query($conn, "SELECT * FROM customers");
?>

<!DOCTYPE html>
<html>
<head>

    <title>Parcel Booking</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #0f172a;
            color: #f8fafc;
        }

        .container {
            max-width: 1320px;
            margin: auto;
        }

        .header {
            background: #1e293b;
            padding: 30px;
            border-left: 5px solid #22c1ee;
            border-radius: 12px;
            margin-bottom: 28px;
        }

        .header h1 {
            margin: 0;
            font-size: 32px;
            color: white;
        }

        .header p {
            color: #94a3b8;
            margin-bottom: 0;
            font-size: 16px;
        }

        .card {
            background: #1e293b;
            padding: 27px;
            border: 1px solid #334155;
            border-radius: 13px;
            margin-bottom: 28px;
        }

        h2 {
            color: white;
            margin-top: 5px;
            margin-bottom: 25px;
        }

        label {
            display: block;
            color: #e2e8f0;
            margin-bottom: 10px;
        }

        input, textarea, select {
            width: 50%;
            padding: 14px;
            background: #0f172a;
            color: white;
            border: 1px solid #334155;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 15px;
        }

        select option {
            background: #1e293b;
            color: white;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #22c1ee;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 14px 25px;
            border-radius: 9px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
        }

        button:hover {
            background: #1d4ed8;
        }

        .message {
            color: #4ade80;
            font-weight: bold;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #1e293b;
        }

        th {
            background: #293b53;
            color: white;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 14px;
            color: #e2e8f0;
            border-bottom: 1px solid #334155;
        }

        tr:hover td {
            background: #293b53;
        }

        .back {
            display: inline-block;
            margin-top: 25px;
            background: #2563eb;
            color: white;
            padding: 13px 22px;
            text-decoration: none;
            border-radius: 8px;
        }

        .back:hover {
            background: #1d4ed8;
        }

        @media (max-width: 700px) {
            body {
                padding: 12px;
            }

            input, textarea, select {
                width: 100%;
            }

            .card {
                overflow-x: auto;
            }

            table {
                min-width: 750px;
            }
        }

    </style>

</head>

<body>

<div class="container">

    <div class="header">

        <h1>Parcel Booking</h1>

        <p>Book parcels and manage delivery information</p>

    </div>

    <div class="card">

        <h2>Book New Parcel</h2>

        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>

        <form method="POST">

    <label>Select Sender (Customer)</label>

    <select name="customer_id" id="customer_id" required
            onchange="showCustomerDetails()">

        <option value="">Select Customer</option>

        <?php while ($row = mysqli_fetch_assoc($customers)) { ?>

            <option
                value="<?php echo $row['id']; ?>"
                data-phone="<?php echo htmlspecialchars($row['phone']); ?>"
                data-address="<?php echo htmlspecialchars($row['address']); ?>">

                <?php echo htmlspecialchars($row['name']); ?>

            </option>

        <?php } ?>

    </select>

    <label>Sender Phone</label>
    <input type="text" id="sender_phone" readonly
           placeholder="Customer phone will appear here">

    <label>Sender Address</label>
    <textarea id="sender_address" readonly
              placeholder="Customer address will appear here"></textarea>

    <label>Receiver Name</label>
    <input type="text" name="receiver_name"
           placeholder="Enter receiver name" required>

    <label>Receiver Phone</label>
    <input type="text" name="receiver_phone"
           placeholder="Enter receiver phone" required>

    <label>Destination Address</label>
    <textarea name="destination"
              placeholder="Enter destination address"
              rows="3" required></textarea>

    <label>Parcel Weight (kg)</label>
<input type="number" name="weight" id="weight"
       step="0.01" min="0.01"
       placeholder="Enter parcel weight"
       oninput="calculateCharges()" required>

    <label>Delivery Charges (Rs.)</label>
<input type="number" name="charges" id="charges"
       placeholder="Auto calculated" readonly required>

    <button type="submit" name="book_parcel">
        Book Parcel
    </button>

</form>

<script>
function showCustomerDetails() {

    const select = document.getElementById("customer_id");
    const option = select.options[select.selectedIndex];

    document.getElementById("sender_phone").value =
        option.dataset.phone || "";

    document.getElementById("sender_address").value =
        option.dataset.address || "";
}

function calculateCharges() {

    let weight = parseFloat(
        document.getElementById("weight").value
    ) || 0;

    let rate = 200;

    let charges = weight * rate;

    document.getElementById("charges").value =
        weight > 0 ? charges.toFixed(2) : "";
}
</script>

    </div>

    <div class="card">

        <h2>Booked Parcels</h2>

        <table>

            <tr>
                <th>Tracking Number</th>
                <th>Sender</th>
                <th>Receiver</th>
                <th>Phone</th>
                <th>Destination</th>
                <th>Weight</th>
                <th>Charges</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

            <tr>

                <td><?php echo htmlspecialchars($row['tracking_number']); ?></td>

                <td><?php echo htmlspecialchars($row['sender_name']); ?></td>

                <td><?php echo htmlspecialchars($row['receiver_name']); ?></td>

                <td><?php echo htmlspecialchars($row['receiver_phone']); ?></td>

                <td><?php echo htmlspecialchars($row['destination']); ?></td>

                <td><?php echo htmlspecialchars($row['weight']); ?> kg</td>

                <td><?php echo htmlspecialchars($row['delivery_charges']); ?></td>

            </tr>

            <?php } ?>

        </table>

        <a href="customers.php" class="back">
            Customer Management
        </a>

        <a href="dashboard.php" class="back">
            Back to Dashboard
        </a>

    </div>

</div>

</body>
</html>
