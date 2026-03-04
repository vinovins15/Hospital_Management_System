<?php
session_start();
include "db_connect.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

// Fetch all doctors
$result = $conn->query("SELECT * FROM doctors ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Doctors</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<form method="GET" action="view_doctors.php" style="margin-bottom:20px;">
    <input type="text" name="search" placeholder="Search by Name, Specialization or ID" value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>" required>
    <button type="submit">Search</button>
</form>
<?php
include "db_connect.php";

// Check if search keyword exists
$keyword = isset($_GET['search']) ? $_GET['search'] : '';

if($keyword != ''){
    // Search by id, name, or specialization
    $stmt = $conn->prepare("SELECT * FROM doctors WHERE status=1 AND (id LIKE ? OR name LIKE ? OR specialization LIKE ?)");
    $likeKeyword = "%".$keyword."%";
    $stmt->bind_param("sss", $likeKeyword, $likeKeyword, $likeKeyword);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // Show all doctors
    $result = $conn->query("SELECT * FROM doctors WHERE status=1");
}
?>


<div class="container">
    <h2>All Doctors 👨‍⚕️</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Specialization</th>
            <th>Availability</th>
            <th>Fees (₹)</th>
        </tr>

        <?php while($row = $result->fetch_assoc()){ ?>
        <tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['specialization']; ?></td>
    
    <td><?php echo $row['availability']; ?></td>
    <td><?php echo $row['fees']; ?></td>
    <td>
        <a href="edit_doctor.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="delete_doctor.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
    </td>
</tr>

        <?php } ?>
    </table>

    <br>
    <a href="dashboard.php">⬅ Back to Dashboard</a>
</div>
</body>
</html>
