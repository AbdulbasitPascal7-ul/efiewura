<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="shortcut icon" href="./images/logo3.png" type="image/x-icon">
    <title>Login</title>
</head>
<body>
    <header>
    <h1>EfieWura</h1>
    <button>Sign Up</button>
    </header>
<h2>
    Welcome Back
</h2>
<p>Login To Continue..</p>
<main><div class="form">
    <div class="img">
        <img src="./images/background.jpg" alt="">
    </div>
    <form action="{{ route('login')}}" method="post">
         <label for="email">Please Enter Your Email</label><br>
        <input type="email" name="email" id="email" placeholder="abdulbasitilias@icloud.com" required> <br><br>
        <label for="password">Please Enter Your Password</label><br>
        <input type="password" name="password" id="password" required><br><br>
        <button>Login</button><br>
        <p>---------- Or -----------</p>
         <div class="accts">
            <img src="./images/google.png" alt="goggle">
            <img src="./images/facebook.png" alt="google">
            <img src="./images/apple-logo.png" alt="apple">
         </div>
         <center>
         <span> Don't Have An Account? <a href="./php/register.php">Sign Up</a></span>
    </center>
        </form>
</div>
</main>
</body>
</html>
