<?php
session_start();
include "db_connect.php";

// Only admin can access
if(!isset($_SESSION['user']) || $_SESSION['role'] != 'admin'){
    header("Location: dashboard.php");
    exit;
}

// Handle delete
if(isset($_GET['delete_id'])){
    $id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: view_staff.php");
    exit;
}

// Fetch all staff (excluding admin)
$staffs = $conn->query("SELECT * FROM users WHERE role != 'admin'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Staff</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        a { text-decoration: none; color: white; padding: 5px 10px; background: #007BFF; border-radius: 4px; }
        a.delete { background: red; }
    </style>
</head>
<body>
<div class="container">
    <h2>Staff List 👨‍💼</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>

        <?php while($row = $staffs->fetch_assoc()){ ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['username']; ?></td>
                <td><?php echo ucfirst($row['role']); ?></td>
                <td>
                    <a href="edit_staff.php?id=<?php echo $row['id']; ?>">Edit</a>
                    <a href="view_staff.php?delete_id=<?php echo $row['id']; ?>" class="delete" onclick="return confirm('Are you sure?');">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>

    <br>
    <a href="dashboard.php">⬅ Back to Dashboard</a>
</div>
</body>
</html>
