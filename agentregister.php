<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="shortcut icon" href="../images/logo3.png" type="image/x-icon">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <title>Agent/Agency Register</title>
</head>
<style>
</style>
<body>
  <header>
    <h1>EfieWura  Be An Agent</h1>
    <button>Login</button>
    </header><br><br> 
    
<main>
    <form  method="POST" action="../includes/agentregister.php">
        <h4>Personal Details</h4>
        <label for="name">Please Enter Your Name:</label><br>
        <input type="text" name="name" id="name" placeholder="Elias Abdul Basit" required><br><br>
        <label for="email">Please Enter Your Email:</label><br>
        <input type="email" name="email" id="email" placeholder="abdulbasitilias@icloud.com" required><br><br>
        <label for="phone">Please Enter Your Phone Number:</label><br>
        <input type="tel" name="phone" id="phone" placeholder="05XXXXXXXX"><br><br>
        <label for="idcard">Please Enter Ghana Card Number:</label><br>
        <input type="text" name="idcard" id="idacard" placeholder="GHA-XXXXXXXXX-X"><br><br>
        <label for="password">Please Enter Your Password:</label><br>
        <input type="password" name="password" id="password"><br><br>
        <label for="password">Please Confirm Password:</label><br>
        <input type="password" name="cpassword" id="cpassword"><br><br>
        <div class="business">
            <h4>Business Details</h4>
            <p>For Reference, Provide Accurate Information</p>
        <label for="businessName">Please Enter Business Name:</label><br>
        <input type="text" name="businessName" id="businessName"><br><br>
        <label for="location">Please Enter Location</label><br>
        <input type="text" name="location" id="location"><br><br>
        <label for="category">Please Select Category</label><br>
        <select name="category" id="category">
            <option value="General">General</option>
            <option value="Apartments">Apartments</option>
            <option value="Hostels">Hostels</option>
            <option value="Hotels">Hotels</option>
            <option value="Offices">Offices</option>
            <option value="Homes">Homes</option>
            <option value="Ware Houses">Ware Houses</option>
        </select><br><br>
        <label for="role">Please Select Type:</label><br>
        <select name="role" id="role">
            <option value="Agent">Agent</option>
            <option value="Agency">Agency</option>
        </select><br><br>
        <button name="signup" id="signup">Join</button>
        </div>
    </form>
</main>    
</body>
<script>
    const password = document.getElementById('password').value;
    const cpassword = document.getElementById('cpassword').value;
    const button  = document.getElementById('button')
     button.addEventListener("click", (cpassword, password)=>{
        if (cpassword !== password) {
            window.alert("Password Mismatched");
        }
     })
    
</script>
</html>