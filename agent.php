<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="shortcut icon" href="../images/logo3.png" type="image/x-icon">
    <meta name="description" content="user.php">
    <link rel="stylesheet" href="../css/admin.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Page</title>
</head>
<body>
    <header>
        <h2>Admin Settings</h2>
        <form action="" method="post">
        <button name="logout">Logout</button>
        </form>
    </header>
      <div class="user">
        <div class="vitals">
            <h3>Information</h3>
            <h4>Elias Abdul Basit</h4>
            <h5>Abdulbasitilias@icloud.com</h5>
            <h5>User:00001</h5>
            <h5>Role:Admin</h5>
            <h5>Status: Verified</h5>
        </div>
        <div class="actions">
            <form action="" method="post">
                <h3>Update Account</h3>
                <label for="name">Please Enter Your New Name:</label><br>
                <input type="text" name="name" id="name"><br><br>
                <label for="email">Please Enter Your New Email:</label><br>
                <input type="email" name="email" id="email"><br><br>
                <label for="opassword">Please Enter Your Old Password</label><br>
                <input type="password" name="opassword" id="opassword"><br><br>
                <label for="password"> Please Enter Your New password:</label><br>
                <input type="password" name="password" id="password"><br><br>
                <button>UPDATE</button>
            </form>
            <form action="" method="post">
                <h3>Delete Account</h3>
                <label for="password">Please Enter Your Password:</label><br>
                <input type="password" name="password" id="password"><br><br>
                <button>DELETE</button>
            </form>
        </div>
        <div class="preferences">
            <a href="">Terms Of Service</a>
            <a href="">Privacy Policy</a>
            <a href="">Documentation</a>
        </div>
      </div>
</body>
<?php
/*
if (isset($_POST['logout'])) {
   session_abort();
   session_destroy();
   header('Location: ../index.php');
}*/
?>
<?php 
if (isset($_POST['sell'])) {
    header('../pages/register.php');
} ?>
</html>