<?php
session_start();
include "db_connect.php";

// Fetch only active patients (Soft delete safe)
$result = $conn->query("SELECT * FROM patients WHERE status=1");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Patients</title>
    <!-- CSS file link -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
<form method="GET" action="view_patients.php" style="margin-bottom:20px;">
    <input type="text" name="search" placeholder="Search by Name or Phone or ID" value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>" required>
    <button type="submit">Search</button>
</form>
<?php

include "db_connect.php";

// Check if search keyword exists
$keyword = isset($_GET['search']) ? $_GET['search'] : '';

if($keyword != ''){
    // Search by id, name, or phone
    $stmt = $conn->prepare("SELECT * FROM patients WHERE status=1 AND (id LIKE ? OR name LIKE ? OR phone LIKE ?)");
    $likeKeyword = "%".$keyword."%";
    $stmt->bind_param("sss", $likeKeyword, $likeKeyword, $likeKeyword);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // Show all patients
    $result = $conn->query("SELECT * FROM patients WHERE status=1");
}
?>

<h2>Patient List</h2>

<!-- Add Patient button -->
<a href="add_patient.php">Add New Patient</a><br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Age</th>
        <th>Gender</th>
        <th>Phone</th>
        <th>Address</th>
        <th>Action</th>
    </tr>

    <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['age']; ?></td>
        <td><?php echo $row['gender']; ?></td>
        <td><?php echo $row['phone']; ?></td>
        <td><?php echo $row['address']; ?></td>
        <td>
            <!-- Delete Button -->
            <a href="delete_patient.php?id=<?php echo $row['id']; ?>" 
               onclick="return confirm('Are you sure you want to delete?')">
               Delete
            </a>
        </td>
    </tr>
    <?php } ?>
</table>
<a href="dashboard.php" style="text-decoration:none; padding:8px 12px; background-color:#4CAF50; color:white; border-radius:4px;">
    ← Back to Dashboard
</a>
<br><br>
</body>
</html>
