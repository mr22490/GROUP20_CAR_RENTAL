<?php
session_start();
include "database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if ($email === "" || $password === "") {
        $error = "Please fill in both fields.";
    } else {

        $stmt = $conn->prepare("SELECT CUSTOMER_ID, PASSWORD_HASH FROM CUSTOMER WHERE EMAIL = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 1) {
            $stmt->bind_result($customer_id, $hash);
            $stmt->fetch();

            if (password_verify($password, $hash)) {
                $_SESSION["customer_id"] = $customer_id;
                $_SESSION["customer_email"] = $email;
                header("Location: index.php");
                exit;
            } else {
                $error = "Incorrect password.";
            }

        } else {
            $error = "No account found with that email.";
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login - Car Rental System</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

body {
    margin: 0;
    padding: 0;
    height: 100vh;
    font-family: 'Poppins', sans-serif;
    background: url("loginbg5.avif");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    display: flex;
    justify-content: center;
    align-items: flex-start;
}

.login-container {
    margin-top: 90px;
    width: 300px;
    padding: 25px;
    background: rgba(0,0,0,0.55);
    border-radius: 16px;
    box-shadow: 0 0 25px rgba(0,0,0,0.5);
    backdrop-filter: blur(4px);
    text-align: center;
}

.login-container h2 {
    margin-bottom: 20px;
    font-size: 26px;
    color: white;
}

label {
    display: block;
    text-align: left;
    font-size: 14px;
    font-weight: 500;
    color: white;
    margin-bottom: 5px;
}

input {
    width: 100%;
    padding: 12px;
    border-radius: 6px;
    border: none;
    margin-bottom: 15px;
    box-sizing: border-box;
}

button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    color: white;
    cursor: pointer;
    background: linear-gradient(90deg, #007bff, #00d4ff);
    transition: 0.3s;
}

button:hover {
    transform: scale(1.03);
    box-shadow: 0px 0px 12px rgba(0, 200, 255, 0.8);
}

.register-link {
    margin-top: 12px;
    display: block;
    font-size: 14px;
    color: #00c3ff;
    text-decoration: none;
}
</style>

</head>
<body>

<div class="login-container">
    <h2>Welcome Back</h2>

    <?php if ($error): ?>
        <div style="background: rgba(180,0,0,0.7); padding: 8px; margin-bottom: 12px; color: white; border-radius: 6px;">
            <?= $error; ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>

    <a class="register-link" href="register.php">Don't have an account? Register</a>
</div>

</body>
</html>