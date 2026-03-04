<?php
session_start();
include "db_connect.php";

if(isset($_POST['reset'])){
    $username = $_POST['username'];
    $role     = $_POST['role'];

    // Check if user exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND role=?");
    $stmt->bind_param("ss", $username, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        // For now, just show a message (later can integrate email reset)
        $success = "User found! Please contact admin to reset your password.";
    } else {
        $error = "No matching user found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(120deg,#4facfe,#00f2fe);
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }
        .forgot-card{
            background:white;
            padding:30px 40px;
            border-radius:15px;
            box-shadow:0 4px 20px rgba(0,0,0,0.3);
            width:450px;
            text-align:center;
        }
        input[type=text], select{
            width:100%;
            padding:10px;
            margin:10px 0;
            border-radius:5px;
            border:1px solid #ccc;
        }
        button{
            width:100%;
            padding:10px;
            background:#4facfe;
            color:white;
            border:none;
            border-radius:5px;
            cursor:pointer;
            font-size:16px;
        }
        button:hover{
            background:#00f2fe;
        }
        .message{
            margin-top:15px;
            font-size:14px;
        }
        .message.success{
            color:green;
        }
        .message.error{
            color:red;
        }
        a.back-link{
            display:block;
            margin-top:20px;
            color:#4facfe;
            text-decoration:none;
        }
        a.back-link:hover{
            text-decoration:underline;
        }
    </style>
</head>
<body>

<div class="forgot-card">
    <h2>Forgot Password 🔑</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Enter Username" required>

        <select name="role" required>
            <option value="">-- Select Role --</option>
            <option value="admin">Admin</option>
            <option value="staff">Staff</option>
            <option value="receptionist">Receptionist</option>
        </select>

        <button type="submit" name="reset">Reset Password</button>

        <?php 
        if(isset($success)) echo "<div class='message success'>$success</div>";
        if(isset($error)) echo "<div class='message error'>$error</div>";
        ?>
    </form>

    <a href="login.php" class="back-link">⬅ Back to Login</a>
</div>

</body>
</html>
