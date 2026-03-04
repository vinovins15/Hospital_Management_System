<?php
session_start();
include "db_connect.php";

// Only admin can access
if(!isset($_SESSION['user']) || $_SESSION['role'] != 'admin'){
    header("Location: dashboard.php");
    exit;
}

// Get staff ID
if(!isset($_GET['id'])){
    header("Location: view_staff.php");
    exit;
}

$id = $_GET['id'];

// Fetch staff info
$staff = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();

// Handle update
if(isset($_POST['update'])){
    $username = trim($_POST['username']);
    $role = $_POST['role'];

    // Update password only if entered
    if(!empty($_POST['password'])){
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET username=?, password=?, role=? WHERE id=?");
        $stmt->bind_param("sssi", $username, $password, $role, $id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET username=?, role=? WHERE id=?");
        $stmt->bind_param("ssi", $username, $role, $id);
    }

    if($stmt->execute()){
        $success = "Staff updated successfully!";
        // Refresh data
        $staff = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
    } else {
        $error = "Error updating staff.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Staff</title>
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
    <h2>Edit Staff 👨‍💼</h2>

    <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <label>Username:</label>
        <input type="text" name="username" value="<?php echo $staff['username']; ?>" required>

        <label>Password (leave blank to keep current):</label>
        <input type="password" name="password" placeholder="Enter new password">

        <label>Role:</label>
        <select name="role" required>
            <option value="staff" <?php if($staff['role']=='staff') echo 'selected'; ?>>Staff</option>
            <option value="receptionist" <?php if($staff['role']=='receptionist') echo 'selected'; ?>>Receptionist</option>
            <option value="accountant" <?php if($staff['role']=='accountant') echo 'selected'; ?>>Accountant</option>
        </select>

        <button type="submit" name="update">Update Staff</button>
    </form>

    <br>
    <a href="view_staff.php">⬅ Back to Staff List</a>
</div>
</body>
</html>
