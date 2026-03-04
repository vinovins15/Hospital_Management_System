<?php
session_start();
include "db_connect.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

// Fetch all bills with patient and doctor info
$query = "
SELECT b.id, p.name AS patient_name, d.name AS doctor_name, b.total_amount, b.payment_status, b.bill_date
FROM bills b
JOIN patients p ON b.patient_id = p.id
JOIN doctors d ON b.doctor_id = d.id
ORDER BY b.bill_date DESC
";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Bills</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>All Bills 💵</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>Bill ID</th>
            <th>Patient</th>
            <th>Doctor</th>
            <th>Amount (₹)</th>
            <th>Status</th>
            <th>Date</th>
        </tr>

        <?php while($row = $result->fetch_assoc()){ ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['patient_name']; ?></td>
            <td><?php echo $row['doctor_name']; ?></td>
            <td><?php echo $row['total_amount']; ?></td>
            <td><?php echo $row['payment_status']; ?></td>
            <td><?php echo $row['bill_date']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <a href="dashboard.php">⬅ Back to Dashboard</a>
</div>
</body>
</html>
