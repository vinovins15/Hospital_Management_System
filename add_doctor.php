<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "db_connect.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

// Fetch departments
$departments = $conn->query("SELECT * FROM departments");

if(isset($_POST['add_doctor'])){

    $name = $_POST['name'];
    $specialization = $_POST['specialization'];
    $fees = $_POST['fees'];
    $department_id = $_POST['department_id'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $availability = $_POST['availability'];

    if(!empty($name) && !empty($specialization) && !empty($fees) &&
       !empty($department_id) && !empty($phone) &&
       !empty($email) && !empty($availability)){

        $stmt = $conn->prepare("
            INSERT INTO doctors 
            (name, specialization, fees, department_id, phone, email, availability)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param("ssdisss",
            $name,
            $specialization,
            $fees,
            $department_id,
            $phone,
            $email,
            $availability
        );

        if($stmt->execute()){
            $success = "Doctor added successfully ✅";
        } else {
            $error = "Database Error: " . $stmt->error;
        }

    } else {
        $error = "All fields are required!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Doctor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Add Doctor 👨‍⚕️</h2>

<?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">

<label>Doctor Name:</label><br>
<input type="text" name="name" required><br><br>

<label>Specialization:</label><br>
<input type="text" name="specialization" required><br><br>

<label>Fees (₹):</label><br>
<input type="number" step="0.01" name="fees" required><br><br>

<label>Department:</label><br>
<select name="department_id" required>
    <option value="">-- Select Department --</option>
    <?php while($row = $departments->fetch_assoc()){ ?>
        <option value="<?php echo $row['id']; ?>">
            <?php echo $row['name']; ?>
        </option>
    <?php } ?>
</select><br><br>

<label>Phone:</label><br>
<input type="text" name="phone" required><br><br>

<label>Email:</label><br>
<input type="email" name="email" required><br><br>

<label>Availability Time:</label><br>
<input type="text" name="availability" placeholder="9:00 AM - 1:00 PM" required><br><br>

<button type="submit" name="add_doctor">Add Doctor</button>

</form>

<br>
<a href="dashboard.php">⬅ Back to Dashboard</a>

</div>
</body>
</html>
