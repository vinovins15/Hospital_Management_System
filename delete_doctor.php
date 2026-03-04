<?php
include "db_connect.php";

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("UPDATE doctors SET status=0 WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: view_doctors.php");
exit();
?>
