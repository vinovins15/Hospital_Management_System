<?php
session_start();
include "db_connect.php";

// Check login
if(!isset($_SESSION['user']) || !isset($_GET['bill_id'])){
    echo "<p style='color:red;'>Invalid Bill ID. <a href='dashboard.php'>Back to Dashboard</a></p>";
    exit;
}

$bill_id = intval($_GET['bill_id']);

// Fetch bill details
$bill = $conn->query("
    SELECT b.id, b.total_amount, b.payment_status,
           p.name AS patient_name, p.phone AS patient_phone, p.address AS patient_address,
           d.name AS doctor_name, d.specialization AS doctor_specialization, d.fees AS doctor_fees
    FROM bills b
    JOIN patients p ON b.patient_id = p.id
    JOIN doctors d ON b.doctor_id = d.id
    WHERE b.id = $bill_id
")->fetch_assoc();

if(!$bill){
    echo "<p style='color:red;'>Invalid Bill ID. <a href='dashboard.php'>Back to Dashboard</a></p>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Print Bill</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .bill-container {
            width: 700px;
            margin: 20px auto;
            border: 1px solid #000;
            padding: 20px;
            font-family: Arial, sans-serif;
        }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        .total { text-align: right; font-weight: bold; }
        .buttons { margin-top: 20px; text-align: center; }
        .buttons a, .buttons button {
            padding: 10px 20px;
            margin: 5px;
            text-decoration: none;
            background: #007BFF;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .buttons a:hover, .buttons button:hover { background: #0056b3; }
    </style>
</head>
<body>

<div class="bill-container">
    <h2>Hospital Bill 💵</h2>

    <p><strong>Bill ID:</strong> <?php echo $bill['id']; ?></p>
    <p><strong>Patient Name:</strong> <?php echo htmlspecialchars($bill['patient_name']); ?></p>
    <p><strong>Phone:</strong> <?php echo htmlspecialchars($bill['patient_phone']); ?></p>
    <p><strong>Address:</strong> <?php echo htmlspecialchars($bill['patient_address']); ?></p>

    <table>
        <tr>
            <th>Doctor</th>
            <th>Specialization</th>
            <th>Fees (₹)</th>
        </tr>
        <tr>
            <td><?php echo htmlspecialchars($bill['doctor_name']); ?></td>
            <td><?php echo htmlspecialchars($bill['doctor_specialization']); ?></td>
            <td><?php echo number_format($bill['doctor_fees'], 2); ?></td>
        </tr>
        <tr>
            <td colspan="2" class="total">Total Amount:</td>
            <td><?php echo number_format($bill['total_amount'], 2); ?></td>
        </tr>
        <tr>
            <td colspan="2" class="total">Payment Status:</td>
            <td><?php echo htmlspecialchars($bill['payment_status']); ?></td>
        </tr>
    </table>

    <div class="buttons">
        <button onclick="window.print();">🖨 Print Bill</button>
       
        <a href="dashboard.php">🏠 Back to Dashboard</a>
    </div>
</div>

</body>
</html>
