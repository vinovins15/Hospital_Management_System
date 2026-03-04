<?php
session_start();
include "db_connect.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['add_department'])){
    $name = $_POST['name'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO departments (name, description) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $description);

    if($stmt->execute()){
        $success = "Department added successfully ✅";
    } else {
        $error = "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Department</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Add Department 🏥</h2>

<?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
    <label>Department Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Description:</label><br>
    <textarea name="description"></textarea><br><br>

    <button type="submit" name="add_department">Add Department</button>
</form>

<br>
<a href="dashboard.php">⬅ Back to Dashboard</a>
</div>
</body>
</html>
