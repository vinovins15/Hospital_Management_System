<?php
session_start();
include "db_connect.php";

// Check login
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

// Handle search
$search = '';
if(isset($_GET['search'])){
    $search = $conn->real_escape_string($_GET['search']);
}

// Fetch appointments
$query = "
    SELECT a.id, a.appointment_date, a.status,
           p.name AS patient_name,
           d.name AS doctor_name,
           d.fees
    FROM appointments a
    JOIN patients p ON a.patient_id = p.id
    JOIN doctors d ON a.doctor_id = d.id
";

if($search != ''){
    $query .= " WHERE p.name LIKE '%$search%' OR d.name LIKE '%$search%' OR a.appointment_date LIKE '%$search%'";
}

$query .= " ORDER BY a.appointment_date DESC";

$appointments = $conn->query($query);
?>


<!DOCTYPE html>
<html>
<head>
    <title>View Appointments</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; }
        th { background-color: #7c70ff; }
        .paid { color: green; font-weight: bold; }
        .not-paid { color: red; font-weight: bold; }
        a.btn { padding: 5px 10px; background: #007BFF; color: #fff; text-decoration: none; border-radius: 4px; }
        a.btn:hover { background: #0056b3; }
        
    </style>
</head>
<body>
<div class="container">
    <h2>Appointments 📅</h2>

    <!-- Search form -->
    <form method="GET">
        <input type="text" name="search" placeholder="Search by Patient, Doctor, Date" value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit" class="search-btn">Search</button>
        <a href="view_appointments.php" class="btn" style="background:#6c757d;">Reset</a>
    </form>
    <table>
        <tr>
            <th>ID</th>
            <th>Patient</th>
            <th>Doctor</th>
            <th>Date</th>
            <th>Fees (₹)</th>
            <th>Status</th>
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
                <?php 
                    if($row['status'] == 0){
                        echo "<span class='paid'>Paid</span>";
                    } else {
                        echo "<span class='not-paid'>Not Paid</span>";
                    }
                ?>
            </td>
            <td>
                <?php if($row['status'] != 0){ ?>
                    <a class="btn" href="bill_pay.php?appointment_id=<?php echo $row['id']; ?>">Generate & Pay</a>
                <?php } else { ?>
                    <a class="btn" href="print_bill.php?bill_id=<?php echo $row['id']; ?>">Print Bill</a>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <a href="dashboard.php">⬅ Back to Dashboard</a>
</div>
</body>
</html>
