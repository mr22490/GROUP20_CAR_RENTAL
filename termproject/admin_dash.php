<?php
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: admin_login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

body {
    margin: 0;
    padding: 0;
    height: 100vh;
    font-family: 'Poppins', sans-serif;
    background: radial-gradient(circle at top, #18283a, #05060a 55%, #020308);
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
}

.dashboard-box {
    width: 420px;
    background: rgba(0,0,0,0.55);
    padding: 30px;
    border-radius: 18px;
    box-shadow: 0 0 26px rgba(0,0,0,0.75);
    backdrop-filter: blur(6px);
    text-align: center;
}

.dashboard-box h1 {
    font-size: 30px;
    font-weight: 600;
    margin-bottom: 25px;
}

.menu-btn {
    display: block;
    width: 100%;
    padding: 12px;
    margin: 12px 0;
    background: rgba(255,255,255,0.06);
    color: #00d4ff;
    font-size: 16px;
    border-radius: 10px;
    text-decoration: none;
    transition: 0.25s;
}

.menu-btn:hover {
    background: rgba(255,255,255,0.15);
    transform: scale(1.03);
}
</style>

</head>
<body>

<div class="dashboard-box">
    <h1>Admin Dashboard</h1>

    <a class="menu-btn" href="admin_users.php">View All Users</a>
    <a class="menu-btn" href="admin_reservations.php">View All Reservations</a>
    <a class="menu-btn" href="admin_logout.php">Logout</a>
</div>

</body>
</html>