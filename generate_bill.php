<?php
session_start();
include "db_connect.php";

// Check login
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

// Fetch all unpaid appointments (status = 1)
$appointments = $conn->query("
    SELECT a.id, a.appointment_date, a.status,
           p.name AS patient_name,
           d.name AS doctor_name,
           d.fees
    FROM appointments a
    JOIN patients p ON a.patient_id = p.id
    JOIN doctors d ON a.doctor_id = d.id
    WHERE a.status = 1
    ORDER BY a.appointment_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Generate Bill</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
        a.btn { padding: 5px 10px; background: #007BFF; color: #fff; text-decoration: none; border-radius: 4px; }
        a.btn:hover { background: #0056b3; }
    </style>
</head>
<body>
<div class="container">
    <h2>Generate Bill 💵</h2>

    <?php if($appointments->num_rows > 0){ ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Patient</th>
            <th>Doctor</th>
            <th>Appointment Date</th>
            <th>Fees (₹)</th>
            <th>Action</th>
        </tr>

        <?php while($row = $appointments->fetch_assoc()){ ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['patient_name']); ?></td>
            <td><?php echo htmlspecialchars($row['doctor_name']); ?></td>
            <td><?php echo $row['appointment_date']; ?></td>
            <td><?php echo number_format($row['fees'],2); ?></td>
            <td>
                <a class="btn" href="bill_pay.php?appointment_id=<?php echo $row['id']; ?>">Generate & Pay</a>
            </td>
        </tr>
        <?php } ?>
    </table>
    <?php } else { ?>
        <p>No pending appointments to generate bill.</p>
    <?php } ?>

    <br>
    <a href="dashboard.php">⬅ Back to Dashboard</a>
</div>
</body>
</html>
