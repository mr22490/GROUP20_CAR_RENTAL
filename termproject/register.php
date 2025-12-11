<?php
session_start();
include "database.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer_id = rand(100000, 999999);

    $firstname = trim($_POST["firstname"]);
    $lastname  = trim($_POST["lastname"]);
    $fullname  = $firstname . " " . $lastname;

    $dob      = trim($_POST["dob"]);
    $address  = trim($_POST["address"]);
    $email    = trim($_POST["email"]);
    $phone    = trim($_POST["phone"]);
    $password = trim($_POST["password"]);

    if ($firstname === "" || $lastname === "" || $dob === "" || 
        $address === "" || $email === "" || $phone === "" || $password === "") {
        $error = "Please fill all required fields.";
    } else {

    
        $check = $conn->prepare("SELECT CUSTOMER_ID FROM CUSTOMER WHERE EMAIL = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "An account with this email already exists.";
        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
            "INSERT INTO CUSTOMER (CUSTOMER_ID, NAME, DATE_OF_BIRTH, ADDRESS, EMAIL, PHONE, PASSWORD_HASH)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

            $stmt->bind_param("issssss",
                $customer_id,
                $fullname,
                $dob,
                $address,
                $email,
                $phone,
                $hash
            );

            if ($stmt->execute()) {
                $success = "Registration successful! Your Customer ID is: " . $customer_id;
            } else {
                $error = "Error saving your information.";
            }
        }
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset = "UTF-8">
    <title>Register - Car Rental System</title>
    
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

body {
    margin: 0;
    padding: 0;
    height: 100vh;
    font-family: Arial, sans-serif;


    background: url("background.png");

    background-size: 110% auto;
    background-position: 15 center;
    background-repeat: no-repeat;
            
    

    display: flex;
    justify-content: flex-start;   
    align-items: center;        
    }
        
    .page-title {
        position: absolute;
        top: 40px;
        left: 50%;
        transform: translateX(-50%);
        font-family: 'Playfair Display', serif;
        font-size: 58px;
        font-weight: 600;
        color: #e8e8e8;
        letter-spacing: 1.5px;
        text-shadow: 0px 3px 18px rgba(0,0,0,0.55);
    }
    .register-box {
        width: 280px;
        padding: 15px;
        background: rgba(0, 0, 0, 0.55);
        border-radius: 12px;
        box-shadow: 0 0 20px rgba(0,0,0,0.4);
        backdrop-filter: blur(3px);
        margin-left: 15px;
        color: white;
    }

    .register-box h2 {
        color: #ffffff;                  
        font-family: 'Poppins', sans-serif;
        font-size: 26px;                 
        font-weight: 600;                
        margin-bottom: 20px;
    }

    label {
        font-size: 14px;
        font-weight: bold;
    }

    input {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        margin-bottom: 15px;
        border: none;
        border-radius: 6px;
    }

    button {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        color: white;
        background: linear-gradient(90deg, #007bff, #00d4ff);
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        transform: scale(1.03);
        box-shadow: 0 0 12px rgba(0, 200, 255, 0.8);
    }
        
    input, button {
        box-sizing: border-box;
    }
        
    .login-link {
        display: block;
        text-align: center;
        margin-top: 12px;
        font-size: 14px;
        color: #00c3ff;
        text-decoration: none;
    }

        .login-link:hover {
        text-decoration: underline;
    }
    </style>
    
</head>
<body>

<h1 class="page-title">Start Your Car Rental Journey</h1>
<div class="register-box">
    <h2>Create Your Account</h2>

    <?php if ($success): ?>
        <div style="background: rgba(0,128,0,0.7); padding: 8px; border-radius: 6px; margin-bottom: 10px;">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div style="background: rgba(180,0,0,0.7); padding: 8px; border-radius: 6px; margin-bottom: 10px;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="post">

    <label>First Name</label>
    <input type="text" name="firstname" required>

    <label>Last Name</label>
    <input type="text" name="lastname" required>

    <label>Date of Birth</label>
    <input type="date" name="dob" required>

    <label>Address</label>
    <input type="text" name="address" required>

    <label>Email (will be your login)</label>
    <input type="email" name="email" required>

    <label>Phone Number</label>
    <input type="text" name="phone" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit">Register</button>

</form>
    <a class="login-link" href="login.php">Already have an account? Login here</a>
</div>

</body>
</html>