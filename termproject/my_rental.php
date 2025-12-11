<?php
session_start();
include "database.php";

if (!isset($_SESSION["customer_email"])) {
    header("Location: login.php");
    exit;
}

$email = $_SESSION["customer_email"];

$stmt = $conn->prepare("
    SELECT CUSTOMER_ID FROM CUSTOMER WHERE EMAIL = ?
");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($customer_id);
$stmt->fetch();
$stmt->close();

$q = $conn->prepare("
    SELECT r.RENTAL_ID, r.START_DATE, r.END_DATE, r.DAILY_RATE, 
           r.TOTAL_COST, r.CAR_ID, c.BRAND_MODEL,
           (SELECT METHOD FROM PAYMENT p WHERE p.RENTAL_ID = r.RENTAL_ID LIMIT 1) AS paid
    FROM RENTAL r
    JOIN CAR c ON r.CAR_ID = c.CAR_ID
    WHERE r.CUSTOMER_ID = ?
    ORDER BY r.RENTAL_ID DESC
");
$q->bind_param("i", $customer_id);
$q->execute();
$result = $q->get_result();
?>
<!DOCTYPE html>
<html>
<head>
<title>My Rentals</title>
<meta charset="UTF-8">

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

body {
    margin: 0;
    padding: 0;
    min-height: 100vh;
    font-family: 'Poppins', sans-serif;
    background: radial-gradient(circle at top, #18283a, #05060a 55%, #020308);
    color: white;
    display: flex;
    justify-content: center;
    padding-top: 40px;
}

.container {
    width: 90%;
    max-width: 700px;
}

.title {
    text-align: center;
    font-size: 28px;
    font-weight: 600;
    margin-bottom: 25px;
}

.rental-card {
    background: rgba(255,255,255,0.06);
    padding: 18px;
    border-radius: 14px;
    margin-bottom: 18px;
    backdrop-filter: blur(4px);
    box-shadow: 0 0 18px rgba(0,0,0,0.6);
}

.rental-card p {
    margin: 4px 0;
    font-size: 14px;
}

.status-paid {
    color: #00ff99;
    font-weight: 600;
}

.status-unpaid {
    color: #ff6666;
    font-weight: 600;
}

.button {
    display: inline-block;
    padding: 8px 14px;
    margin-top: 8px;
    background: linear-gradient(90deg, #007bff, #00d4ff);
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-size: 14px;
}

.button:hover {
    transform: scale(1.04);
    box-shadow: 0 0 12px rgba(0,200,255,0.8);
}

.back {
    display: block;
    text-align: center;
    margin-top: 15px;
    text-decoration: none;
    color: #66d9ff;
}
</style>

</head>
<body>

<div class="container">

    <div class="title">My Rentals</div>

    <?php if ($result->num_rows === 0): ?>
        <p style="text-align:center; opacity:0.8;">You have no rentals yet.</p>
    <?php else: ?>
        <?php while ($r = $result->fetch_assoc()): ?>
            <div class="rental-card">
                <p><strong>Car:</strong> <?= $r["BRAND_MODEL"] ?></p>
                <p><strong>Dates:</strong> <?= $r["START_DATE"] ?> → <?= $r["END_DATE"] ?></p>
                <p><strong>Daily Rate:</strong> $<?= number_format($r["DAILY_RATE"], 2) ?></p>
                <p><strong>Total Cost:</strong> $<?= number_format($r["TOTAL_COST"], 2) ?></p>

                <?php if ($r["paid"]): ?>
                    <p class="status-paid">Payment Status: Paid (<?= $r["paid"] ?>)</p>
                <?php else: ?>
                    <p class="status-unpaid">Payment Status: Not Paid</p>
                    <a class="button" href="payment.php?rental_id=<?= $r['RENTAL_ID'] ?>">Pay Now</a>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>

    <a href="index.php" class="back">← Back to Dashboard</a>

</div>

</body>
</html>