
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

// Add Customer
if (isset($_POST['add_customer'])) {

    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    $sql = "INSERT INTO customers (name, phone, address)
            VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt, "sss", $name, $phone, $address
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Customer added successfully!";
    } else {
        $message = "Customer could not be added!";
    }
}

// Delete Customer - Admin Only
if (isset($_POST['delete_customer'])) {

    if ($_SESSION["user_role"] !== "Admin") {

        $message = "Access Denied! Only Admin can delete customers.";

    } else {

        $id = (int) $_POST['customer_id'];

        // Check linked parcels first
        $check = mysqli_prepare(
            $conn,
            "SELECT id FROM parcels WHERE customer_id = ? LIMIT 1"
        );

        mysqli_stmt_bind_param($check, "i", $id);
        mysqli_stmt_execute($check);

        $check_result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($check_result) > 0) {

            $message = "Cannot delete! This customer has booked parcels.";

        } else {

            $stmt = mysqli_prepare(
                $conn,
                "DELETE FROM customers WHERE id = ?"
            );

            mysqli_stmt_bind_param($stmt, "i", $id);

            if (mysqli_stmt_execute($stmt)) {
                $message = "Customer deleted successfully!";
            } else {
                $message = "Customer could not be deleted!";
            }
        }
    }
}

$result = mysqli_query(
    $conn,
    "SELECT * FROM customers ORDER BY id DESC"
);

function safe($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Management</title>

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

        .header, .card {
            background: #1e293b;
            padding: 27px;
            border: 1px solid #334155;
            border-radius: 13px;
            margin-bottom: 25px;
        }

        .header {
            border-left: 5px solid #22c1ee;
        }

        h1, h2 {
            color: white;
        }

        .header p {
            color: #94a3b8;
        }

        label {
            display: block;
            margin-bottom: 10px;
        }

        input, textarea {
            width: 50%;
            padding: 14px;
            background: #0f172a;
            color: white;
            border: 1px solid #334155;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .delete-btn {
            background: #dc2626;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #293b53;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #334155;
            color: #e2e8f0;
        }

        .message {
            color: #4ade80;
            font-weight: bold;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 8px;
        }

        @media(max-width:700px) {
            body {
                padding: 12px;
            }

            input, textarea {
                width: 100%;
            }

            .card {
                overflow-x: auto;
            }

            table {
                min-width: 650px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Customer Management</h1>
        <p>Manage registered customers and contact details</p>

        <p>Logged in as:
            <strong><?php echo safe($_SESSION["user_role"]); ?></strong>
        </p>
    </div>

    <div class="card">

        <h2>Add New Customer</h2>

        <p class="message">
            <?php echo safe($message); ?>
        </p>

        <form method="POST">

            <label>Customer Name</label>
            <input type="text" name="name"
                   placeholder="Enter customer name" required>

            <label>Phone Number</label>
            <input type="text" name="phone"
                   placeholder="Enter phone number" required>

            <label>Address</label>
            <textarea name="address"
                      placeholder="Enter customer address"
                      rows="3" required></textarea>

            <button type="submit" name="add_customer">
                Add Customer
            </button>

        </form>

    </div>

    <div class="card">

        <h2>Registered Customers</h2>

        <table>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Action</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

            <tr>

                <td><?php echo safe($row['id']); ?></td>
                <td><?php echo safe($row['name']); ?></td>
                <td><?php echo safe($row['phone']); ?></td>
                <td><?php echo safe($row['address']); ?></td>

                <td>

                    <?php if ($_SESSION["user_role"] === "Admin") { ?>

                        <form method="POST"
                              onsubmit="return confirm('Delete this customer?');">

                            <input type="hidden"
                                   name="customer_id"
                                   value="<?php echo (int)$row['id']; ?>">

                            <button type="submit"
                                    name="delete_customer"
                                    class="delete-btn">
                                Delete
                            </button>

                        </form>

                    <?php } else { ?>

                        View Only

                    <?php } ?>

                </td>

            </tr>

            <?php } ?>

        </table>

        <a href="<?php echo $_SESSION['user_role'] === 'Admin' ? 'index.php' : 'manager_dashboard.php'; ?>"
           class="back">
            Back to Dashboard
        </a>

    </div>

</div>

</body>
</html>
