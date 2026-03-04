<?php
session_start();
include "db_connect.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $phone = $_POST['phone'];
    
    $address = $_POST['address'];
    $problem = $_POST['problem'];

    $stmt = $conn->prepare("INSERT INTO patients (name, age, gender,phone,address, problem) VALUES (?, ?, ?, ?,?,?)");
    $stmt->bind_param("sisiss", $name, $age,$gender, $phone,$address, $problem);
    $stmt->execute();

    $success = "Patient added successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Patient</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Add Patient 👨‍👩‍👧</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Patient Name" required><br><br>
    <input type="number" name="age" placeholder="Age" required><br><br>
    <input type="text" name="phone" placeholder="Phone Number" required><br><br>
    Gender
    <select name="gender">
   <option value="Male">Male</option>
   <option value="Female">Female</option>
</select>

    Patient Type:
<select name="patient_type" >
   <option value="Outpatient">Outpatient</option>
   <option value="Inpatient">Inpatient</option>
</select>

<textarea name="address" placeholder="address" required></textarea><br><br>
    <textarea name="problem" placeholder="Problem / Symptoms" required></textarea><br><br>
    <button type="submit" name="add">Add Patient</button>
</form>

<?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>

<br>
<a href="dashboard.php">⬅ Back to Dashboard</a>
</div>
</body>
</html>
