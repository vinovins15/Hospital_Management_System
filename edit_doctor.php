<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "db_connect.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location: view_doctors.php");
    exit;
}

$id = $_GET['id'];

// Fetch doctor details
$stmt = $conn->prepare("SELECT * FROM doctors WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$doctor = $result->fetch_assoc();

if(!$doctor){
    echo "Doctor not found!";
    exit;
}

// Fetch departments
$departments = $conn->query("SELECT * FROM departments");

if(isset($_POST['update'])){

    $name = $_POST['name'];
    $specialization = $_POST['specialization'];
    $fees = $_POST['fees'];
    $department_id = $_POST['department_id'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $update = $conn->prepare("
        UPDATE doctors 
        SET name=?, specialization=?, fees=?, department_id=?, phone=?, email=? 
        WHERE id=?
    ");

    $update->bind_param("ssdissi",
        $name,
        $specialization,
        $fees,
        $department_id,
        $phone,
        $email,
        $id
    );

    if($update->execute()){
        header("Location: view_doctors.php");
        exit;
    } else {
        echo "Error: " . $update->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Doctor</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Edit Doctor 👨‍⚕️</h2>

<form method="POST">

<label>Name:</label><br>
<input type="text" name="name" value="<?php echo $doctor['name']; ?>" required><br><br>

<label>Specialization:</label><br>
<input type="text" name="specialization" value="<?php echo $doctor['specialization']; ?>" required><br><br>

<label>Fees:</label><br>
<input type="number" step="0.01" name="fees" value="<?php echo $doctor['fees']; ?>" required><br><br>

<label>Department:</label><br>
<select name="department_id" required>
<?php while($row = $departments->fetch_assoc()){ ?>
<option value="<?php echo $row['id']; ?>"
<?php if($doctor['department_id'] == $row['id']) echo "selected"; ?>>
<?php echo $row['name']; ?>
</option>
<?php } ?>
</select><br><br>

<label>Phone:</label><br>
<input type="text" name="phone" value="<?php echo $doctor['phone']; ?>" required><br><br>

<label>Email:</label><br>
<input type="email" name="email" value="<?php echo $doctor['email']; ?>" required><br><br>

<button type="submit" name="update">Update Doctor</button>

</form>

<br>
<a href="view_doctors.php">⬅ Back</a>

</div>
</body>
</html>
