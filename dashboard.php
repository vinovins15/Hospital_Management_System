<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$username = $_SESSION['user'];
$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Welcome <?php echo $username; ?> 👋</h2>
    <h3>Hospital Management Dashboard</h3>

    <div class="button-container">

<?php if($role == 'admin') { ?>

    <button onclick="location.href='add_doctor.php'">Add Doctor</button>
    <button onclick="location.href='view_doctors.php'">View Doctors</button>
    <button onclick="location.href='add_patient.php'">Add Patient</button>
    <button onclick="location.href='view_patients.php'">View Patients</button>
    <button onclick="location.href='book_appointment.php'">Book Appointment</button>
    <button onclick="location.href='view_appointments.php'">View Appointments</button>
    

     <button onclick="location.href='add_staff.php'">Add Staff</a></button>
     <button onclick="location.href='view_staff.php'">View Staff</a></button>

    <button onclick="location.href='logout.php'">Logout</button>

<?php } elseif($role == 'staff') { ?>

    <button onclick="location.href='view_doctors.php'">View Doctors</button>
    <button onclick="location.href='add_patient.php'">Add Patient</button>
    <button onclick="location.href='view_patients.php'">View Patients</button>
    <button onclick="location.href='book_appointment.php'">Book Appointment</button>
    <button onclick="location.href='view_appointments.php'">View Appointments</button>
    
    <button onclick="location.href='logout.php'">Logout</button>

<?php } elseif($role == 'receptionist'){ ?>
    <!-- Show receptionist buttons -->
    
    <button onclick="location.href='view_patients.php'">View Patients</button>
    <button onclick="location.href='view_appointments.php'">view Appointment</button>
    <button onclick="location.href='logout.php'">Logout</button>
<?php } ?>

</div>

</div>

</body>
</html>
