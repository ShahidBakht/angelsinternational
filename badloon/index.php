<?php
 session_start();
 include('includes/config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0"> 
<meta name="kewords" content="OPN, NGO, ngo, Charity, Need, need, Humanitarian, People, Afghanistan, non profit, Shpoul, Education, water, Nutirition" />
    <meta name="description" content="The Organization of People in Need (OPN) is a national, non-governmental, non-profit organization established in 2017 in Afghanistan with the purpose of assisting individuals and communities affected by poverty, conflict, natural disasters and social fragmentation.">
    <title> ANGELS International | LOGIN </title>
    <link rel="icon" href="assets/images/favicon.png">
<link rel="shortcut icon" href="assets/img/favicon.png" type="image/x-icon">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: 'Poppins', sans-serif;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: linear-gradient(135deg, #1fb5e7, #1fb5e7);
    }

    .login-container {
        background: #1fb5e7;
        box-shadow: 10px 10px 20px #18abdcff, -10px -10px 20px #0999c9ff;
        border-radius: 30px;
        padding: 40px;
        width: 360px;
        color: #fff;
        text-align: center;
    }

    .login-container h2 {
        font-weight: 600;
        margin-bottom: 30px;
        color: #ffffff;
        text-shadow: 0 0 5px rgba(0,0,0,0.3);
    }

    .input-group {
        position: relative;
        margin-bottom: 25px;
    }

    .input-group i {
        position: absolute;
        top: 50%;
        left: 15px;
        transform: translateY(-50%);
        color: #1fb5e7;
    }

    .input-group input {
        width: 80%;
        padding: 12px 45px;
        border: none;
        outline: none;
        border-radius: 50px;
        background: #1fb5e7;
        box-shadow: inset 5px 5px 10px #097092ff, inset -5px -5px 10px #1e96beff;
        color: #fff;
        font-size: 15px;
    }

    .input-group input::placeholder {
        color: #cddfe9ff;
    }

    .login-btn {
        background: #1fb5e7;
        box-shadow: 5px 5px 10px #4ccaf4ff, -5px -5px 10px #1683a8ff;
        border: none;
        width: 100%;
        padding: 12px;
        border-radius: 50px;
        font-size: 16px;
        font-weight: bold;
        color: #fff;
        transition: 0.3s ease;
        cursor: pointer;
    }

    .login-btn:hover {
        box-shadow: inset 5px 5px 10px #1586abff, inset -5px -5px 10px #1fb5e7;
        transform: scale(0.98);
    }

    .footer-text {
        margin-top: 20px;
        font-size: 13px;
        color: #cde9d8;
    }

    @media screen and (max-width: 480px) {
        .login-container {
            width: 90%;
            padding: 30px;
        }
    }
</style>
</head>
<body>

<div class="login-container">
    <h2><i class="fa-solid fa-leaf"></i> OPN Login Page</h2>
    <form method="post">
        <div class="input-group">
            <i class="fa fa-user"></i>
            <input type="text" name="username" placeholder="Username" required autocomplete="off">
        </div>
        <div class="input-group">
            <i class="fa fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required autocomplete="off">
        </div>
        <button class="login-btn" type="submit" name="login">
            <i class="fas fa-sign-in-alt"></i> Login
        </button>
    </form>
    <p class="footer-text">© 2025 OPN | All Rights Reserved</p>
</div>

<?php 
if(isset($_POST['login'])){
    $username = strip_tags(mysqli_real_escape_string($con,$_POST["username"]));
    $password = strip_tags(mysqli_real_escape_string($con,$_POST["password"]));
    $encryptedPassword = sha1($password);

    if(!$con){
        echo "<script>alert('Database connection failed!');</script>";
    } else {
        $query = "SELECT id FROM tbladmin WHERE AdminUserName='$username' AND AdminPassword='$encryptedPassword' LIMIT 1";
        $result = mysqli_query($con, $query);
        if(mysqli_num_rows($result) == 1){
            $_SESSION["login"] = $username;
            header("location:dashboard");
        } else {
            echo "<script>alert('Invalid username or password!');</script>";
        }
    }
}
?>
</body>
</html>
