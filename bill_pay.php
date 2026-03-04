<?php
session_start();
include "db_connect.php";

// Check login and appointment_id
if(!isset($_SESSION['user']) || !isset($_GET['appointment_id'])){
    header("Location: generate_bill.php");
    exit;
}

$appointment_id = intval($_GET['appointment_id']);

// Fetch appointment details
$appointment = $conn->query("
    SELECT a.id AS appointment_id, a.patient_id, a.doctor_id, 
           p.name AS patient_name, d.name AS doctor_name, d.fees
    FROM appointments a
    JOIN patients p ON a.patient_id = p.id
    JOIN doctors d ON a.doctor_id = d.id
    WHERE a.id = $appointment_id
")->fetch_assoc();

if(!$appointment){
    echo "Invalid Appointment ID. <a href='generate_bill.php'>Back</a>";
    exit;
}

// Handle payment
if(isset($_POST['pay'])){
    $amount = $appointment['fees'];
    $patient_id = $appointment['patient_id'];
    $doctor_id = $appointment['doctor_id'];

    // Insert into bills table
    $stmt = $conn->prepare("
        INSERT INTO bills (patient_id, doctor_id, appointment_id, total_amount, payment_status)
        VALUES (?, ?, ?, ?, 'Paid')
    ");
    $stmt->bind_param("iiid", $patient_id, $doctor_id, $appointment_id, $amount);
    $stmt->execute();

    // Get the new bill id
    $bill_id = $conn->insert_id;

    // Update appointment status as Paid (status=0)
    $conn->query("UPDATE appointments SET status=0 WHERE id=$appointment_id");

    // Redirect to print bill
    header("Location: print_bill.php?bill_id=$bill_id");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bill Payment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Bill Payment 💵</h2>

    <p><strong>Patient:</strong> <?php echo htmlspecialchars($appointment['patient_name']); ?></p>
    <p><strong>Doctor:</strong> <?php echo htmlspecialchars($appointment['doctor_name']); ?></p>
    <p><strong>Amount:</strong> ₹<?php echo number_format($appointment['fees'],2); ?></p>

    <form method="POST">
        <button type="submit" name="pay">Pay & Generate Bill</button>
    </form>

    <br>
    <a href="generate_bill.php">⬅ Back to Generate Bill</a>
</div>
</body>
</html>
