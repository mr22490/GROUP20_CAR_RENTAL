<?php
session_start();
include "database.php";

if (!isset($_SESSION["customer_email"])) {
    header("Location: login.php");
    exit;
}

$email = $_SESSION["customer_email"];

$stmt = $conn->prepare("SELECT CUSTOMER_ID, NAME, DATE_OF_BIRTH, ADDRESS, EMAIL, PHONE 
                        FROM CUSTOMER WHERE EMAIL = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($id, $name, $dob, $address, $email, $phone);
$stmt->fetch();
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

        body {
            background: radial-gradient(circle at top, #142233, #05080f 70%, #000);
            font-family: Poppins, sans-serif;
            color: white;
            display: flex;
            justify-content: center;
            padding-top: 60px;
            min-height: 100vh;
        }

            .profile-box {
        background: rgba(0, 0, 0, 0.55);
        width: 420px;
        padding: 25px;
        margin: auto;
        border-radius: 16px;
        box-shadow: 0 0 22px rgba(0,0,0,0.4);
        text-align: left;
        }

        h2 {
            text-align: center;
            margin-bottom: 18px;
        }

        .info {
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 8px;
        }

        .label {
            font-weight: 600;
            font-size: 14px;
            color: #7fd8ff;
        }

        .back {
            display: block;
            margin-top: 15px;
            text-align: center;
            color: #63d3ff;
            font-size: 13px;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="profile-box">
    <h2>My Profile</h2>

    <div class="info"><span class="label">Customer ID:</span> <?= $id ?></div>
    <div class="info"><span class="label">Name:</span> <?= $name ?></div>
    <div class="info"><span class="label">Date of Birth:</span> <?= $dob ?></div>
    <div class="info"><span class="label">Address:</span> <?= $address ?></div>
    <div class="info"><span class="label">Email:</span> <?= $email ?></div>
    <div class="info"><span class="label">Phone:</span> <?= $phone ?></div>

    <a href="index.php" class="back">← Back to Dashboard</a>
</div>

</body>
</html>