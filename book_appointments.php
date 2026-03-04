<?php
session_start();
include "db_connect.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

// Fetch doctors
$doctors = $conn->query("SELECT * FROM doctors");

// Fetch patients
$patients = $conn->query("SELECT * FROM patients");

if(isset($_POST['book'])){
    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $date = $_POST['appointment_date'];

    $stmt = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, appointment_date) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $patient_id, $doctor_id, $date);
    $stmt->execute();

    $success = "Appointment booked successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Appointment</title>
</head>
<body>

<h2>Book Appointment 📅</h2>

<form method="POST">

    <label>Select Patient:</label><br>
    <select name="patient_id" required>
        <option value="">-- Select Patient --</option>
        <?php while($row = $patients->fetch_assoc()){ ?>
            <option value="<?php echo $row['id']; ?>">
                <?php echo $row['name']; ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    <label>Select Doctor:</label><br>
    <select name="doctor_id" required>
        <option value="">-- Select Doctor --</option>
        <?php while($row = $doctors->fetch_assoc()){ ?>
            <option value="<?php echo $row['id']; ?>">
                <?php echo $row['name']; ?> (<?php echo $row['specialization']; ?>)
            </option>
        <?php } ?>
    </select>
    <br><br>

    <label>Select Date:</label><br>
    <input type="date" name="appointment_date" required><br><br>

    <button type="submit" name="book">Book Appointment</button>
</form>

<?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>

<br>
<a href="dashboard.php">⬅ Back to Dashboard</a>

</body>
</html>
