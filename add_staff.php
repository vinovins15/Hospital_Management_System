<?php
session_start();
include "db_connect.php";

// Only admin can access this page
if(!isset($_SESSION['user']) || $_SESSION['role'] != 'admin'){
    header("Location: dashboard.php");
    exit;
}

// Handle form submission
if(isset($_POST['add_staff'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Password hash for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert staff into database
    $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $hashed_password, $role);
    
    if($stmt->execute()){
        $success = "Staff added successfully!";
    } else {
        $error = "Error: Could not add staff.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Staff</title>
    <link rel="stylesheet" href="style.css">
    <style>
        form { max-width: 400px; margin: auto; padding: 20px; border: 1px solid #ccc; }
        input, select, button { width: 100%; padding: 10px; margin: 10px 0; }
        button { background: #007BFF; color: #fff; border: none; cursor: pointer; }
        button:hover { background: #0056b3; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
    </style>
</head>
<body>
<div class="container">
    <h2>Add Staff 👨‍💼</h2>

    <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <label>Username:</label>
        <input type="text" name="username" placeholder="Enter username" required>

        <label>Password:</label>
        <input type="password" name="password" placeholder="Enter password" required>

        <label>Role:</label>
        <select name="role" required>
            <option value="staff">Staff</option>
            <option value="receptionist">Receptionist</option>
            <option value="accountant">Accountant</option>
        </select>

        <button type="submit" name="add_staff">Add Staff</button>
    </form>

    <br>
    <a href="dashboard.php">⬅ Back to Dashboard</a>
</div>
</body>
</html>
