<?php
session_start();
include "db_connect.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

// Fetch doctors and patients for dropdown
$doctors = $conn->query("SELECT * FROM doctors");
$patients = $conn->query("SELECT * FROM patients");

// Handle form submission
if(isset($_POST['book'])){
    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $date = $_POST['appointment_date'];

    $stmt = $conn->prepare("
        INSERT INTO appointments (patient_id, doctor_id, appointment_date)
        VALUES (?, ?, ?)
    ");
    $stmt->bind_param("iis", $patient_id, $doctor_id, $date);

    if($stmt->execute()){
        $success = "Appointment booked successfully! ✅";
    } else {
        $error = "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Appointment 📅</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Book Appointment 📅</h2>

<?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">

    <label>Select Patient:</label><br>
    <select name="patient_id" required>
        <option value="">-- Select Patient --</option>
        <?php while($row = $patients->fetch_assoc()){ ?>
            <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
        <?php } ?>
    </select>
    <br><br>

    <label>Select Doctor:</label><br>
    <select name="doctor_id" required>
        <option value="">-- Select Doctor --</option>
        <?php while($row = $doctors->fetch_assoc()){ ?>
            <option value="<?php echo $row['id']; ?>">
                <?php echo $row['name']; ?> (₹<?php echo $row['fees']; ?>)
            </option>
        <?php } ?>
    </select>
    <br><br>

    <label>Select Date:</label><br>
    <input type="date" name="appointment_date" required min="<?php echo date('Y-m-d'); ?>"><br><br>

    <button type="submit" name="book">Book Appointment</button>
</form>

<br>
<a href="dashboard.php">⬅ Back to Dashboard</a>
</div>
</body>
</html>
