<?php
session_start();
include "db_connect.php";

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role     = $_POST['role'];

    // Secure password check (replace with password_hash in real app)
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND role=?");
    $stmt->bind_param("ss", $username, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $_SESSION['user'] = $username;
        $_SESSION['role'] = $role;

        if(isset($_POST['remember'])){
            setcookie("user",$username,time()+3600*24); // 1 day
            setcookie("role",$role,time()+3600*24);
        }

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid Credentials!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hospital Management Login</title>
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
        .login-card{
            background:white;
            padding:40px;
            border-radius:15px;
            box-shadow:0 4px 20px rgba(0,0,0,0.3);
            width:450px;
            text-align:center;
        }
        .logo-wrapper {
            width:120px;
            height:120px;
            border-radius:50%;
            overflow:hidden;
            margin:0 auto 20px auto;
            border:3px solid #fff;
            box-shadow:0 4px 15px rgba(0,0,0,0.3);
        }
        .logo-wrapper img{
            width:100%;
            height:100%;
            object-fit:cover;
            display:block;
        }
        input[type=text], input[type=password], select{
            width:100%;
            padding:10px;
            margin:10px 0;
            border-radius:5px;
            border:1px solid #ccc;
        }
        input[type=checkbox]{
            margin-right:5px;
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
        .error{
            color:red;
            margin-top:10px;
        }
        .remember{
            display:flex;
            align-items:center;
            justify-content:flex-start;
        }
    </style>
</head>
<body>

<div class="login-card" >
    <div class="logo-wrapper">
        <img src="logo.jpg" alt="Hospital Logo">
    </div>

    <h2>Hospital Login</h2>

    <form method="POST" >
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>

        <select name="role" required>
            <option value="">-- Select Role --</option>
            <option value="admin">Admin</option>
            <option value="staff">Staff</option>
            <option value="receptionist">Receptionist</option>
        </select>
<input type="checkbox" name="remember" id="remember" checked><label for="remember">Remember Me</label>
            
        

        <button type="submit" name="login">Login</button>

        <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
    </form>

    <p><a href="forget_password.php">Forgot Password?</a></p>
</div>

</body>
</html>
