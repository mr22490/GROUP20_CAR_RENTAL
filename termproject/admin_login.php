<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if ($username === "admin" && $password === "admin123") {
        $_SESSION["admin"] = true;
        header("Location: admin_dash.php");
        exit;
    } else {
        $error = "Invalid credentials.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Login</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

body {
    margin: 0;
    padding: 0;
    height: 100vh;
    font-family: 'Poppins', sans-serif;
    background: url("images/admin_bg.jpg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    display: flex;
    justify-content: center;
    align-items: center;
}

.login-box {
    width: 330px;
    padding: 25px;
    background: rgba(0,0,0,0.55);
    border-radius: 14px;
    box-shadow: 0 0 22px rgba(0,0,0,0.5);
    text-align: center;
    backdrop-filter: blur(4px);
}

.login-box h2 {
    color: white;
    font-size: 24px;
    margin-bottom: 20px;
}

input {
    width: 100%;
    padding: 12px;
    margin-bottom: 14px;
    border: none;
    border-radius: 6px;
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
    box-shadow: 0 0 12px rgba(0,200,255,0.8);
}

.error-box {
    background: rgba(180,0,0,0.75);
    color: white;
    padding: 8px;
    border-radius: 6px;
    margin-bottom: 12px;
    font-size: 14px;
}
</style>

</head>
<body>

<div class="login-box">

    <h2>Admin Login</h2>

    <?php if (!empty($error)): ?>
        <div class="error-box"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Admin Username" required>
        <input type="password" name="password" placeholder="Admin Password" required>
        <button type="submit">Login</button>
    </form>

</div>

</body>
</html>