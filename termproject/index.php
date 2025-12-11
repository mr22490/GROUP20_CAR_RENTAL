<?php
session_start();
include "database.php";

if (!isset($_SESSION["customer_email"])) {
    header("Location: login.php");
    exit;
}

$email = $_SESSION["customer_email"];

$stmt = $conn->prepare("SELECT NAME FROM CUSTOMER WHERE EMAIL = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($fullname);
$stmt->fetch();
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Dashboard - Car Rental System</title>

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
    display: flex;
    justify-content: center;
    align-items: center;
}

.dashboard-box {
    width: 350px;
    padding: 30px;
    background: rgba(0,0,0,0.55);
    border-radius: 16px;
    text-align: center;
    backdrop-filter: blur(4px);
}

.dashboard-box h2 {
    color: white;
    font-size: 26px;
    margin-bottom: 20px;
}

button, .menu-btn {
    width: 100%;
    padding: 14px;
    margin-bottom: 12px;
    border-radius: 8px;
    border: none;
    font-size: 16px;
    color: white;
    cursor: pointer;
    background: linear-gradient(90deg, #007bff, #00d4ff);
}

.logout-link {
    color: #00c3ff;
    text-decoration: none;
    font-size: 14px;
}
</style>
</head>

<body>

<div class="dashboard-box">
    <h2>Welcome,<br><?= htmlspecialchars($fullname); ?></h2>

    <a href="cars.php"><button class="menu-btn">View Available Cars</button></a>
    <a href="reserve.php"><button class="menu-btn">Make a Reservation</button></a>
    <a href="my_rental.php"><button class="menu-btn">My Rentals</button></a>
    <a href="profile.php"><button class="menu-btn">Profile</button></a>
    

    <br>
    <a class="logout-link" href="logout.php">Logout</a>
</div>

</body>
</html>