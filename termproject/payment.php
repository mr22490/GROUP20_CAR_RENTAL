<?php
session_start();
include "database.php";

if (!isset($_SESSION["customer_email"])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET["rental_id"])) {
    die("No rental selected.");
}

$rental_id = intval($_GET["rental_id"]);
$stmt = $conn->prepare("SELECT RENTAL_ID, START_DATE, END_DATE, DAILY_RATE, TOTAL_COST, CAR_ID FROM RENTAL WHERE RENTAL_ID = ?");
$stmt->bind_param("i", $rental_id);
$stmt->execute();
$rental = $stmt->get_result()->fetch_assoc();

if (!$rental) {
    die("Reservation not found.");
}

$email = $_SESSION["customer_email"];
$error = "";
$success = "";

$q = $conn->prepare("SELECT CUSTOMER_ID, NAME FROM CUSTOMER WHERE EMAIL = ?");
$q->bind_param("s", $email);
$q->execute();
$q->bind_result($customer_id, $customer_name);
$q->fetch();
$q->close();

$res = $conn->prepare("SELECT r.RENTAL_ID, r.START_DATE, r.END_DATE, r.DAILY_RATE, r.total_cost, c.BRAND_MODEL 
                       FROM RENTAL r 
                       JOIN CAR c ON r.CAR_ID = c.CAR_ID 
                       WHERE r.CUSTOMER_ID = ? 
                       ORDER BY r.RENTAL_ID DESC 
                       LIMIT 1");
$res->bind_param("i", $customer_id);
$res->execute();
$res->bind_result($rental_id, $start_date, $end_date, $daily_rate, $total_cost, $brand_model);
$res->fetch();
$res->close();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $method = $_POST["method"] ?? "";

    if ($method === "") {
        $error = "Please select a payment method.";
    } else {
        $payment_id = rand(5000, 9999);
        $date = date("Y-m-d");

        $p = $conn->prepare("INSERT INTO PAYMENT (PAYMENT_ID, PAYMENT_DATE, METHOD, AMOUNT, RENTAL_ID) VALUES (?, ?, ?, ?, ?)");
        $p->bind_param("issdi", $payment_id, $date, $method, $total_cost, $rental_id);

        if ($p->execute()) {
            $success = true;
        } else {
            $error = "Error processing payment.";
        }

        $p->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

        body {
            background: radial-gradient(circle at top, #122236, #05080f 60%, #000);
            font-family: Poppins, sans-serif;
            color: white;

            margin: 0;
            height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;
        }

        .pay-box {
            width: 340px;
            background: rgba(255,255,255,0.07);
            padding: 20px 24px;
            border-radius: 14px;
            box-shadow: 0 0 20px rgba(0,0,0,0.55);
            backdrop-filter: blur(6px);
            text-align: left;
            
            display: flex;
            flex-direction: column;
            gap: 10px;
            min-height: auto;
        }

        h2 {
            text-align: center;
            margin-bottom: 15px;
        }

        .info {
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 15px;
        }

        label {
            font-size: 14px;
        }

        select, button {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 8px;
            border: none;
        }

        button {
            background: linear-gradient(90deg, #007bff, #00d4ff);
            margin-top: 14px;
            cursor: pointer;
            font-size: 15px;
            color: white;
        }

        button:hover {
            transform: scale(1.03);
            box-shadow: 0 0 14px rgba(0,200,255,0.8);
        }

        .msg {
            padding: 8px;
            border-radius: 8px;
            margin-bottom: 10px;
            font-size: 13px;
        }

        .error { background: rgba(180,0,0,0.75); }
        .success { background: rgba(0,140,40,0.75); }

        .back {
            display: block;
            margin-top: 12px;
            text-align: center;
            color: #63d3ff;
            font-size: 13px;
            text-decoration: none;
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.75);
            display: flex;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(4px);
        }

        .popup {
            background: rgba(255,255,255,0.1);
            padding: 25px 30px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 0 25px rgba(0,200,255,0.5);
            animation: fadeIn 0.3s ease-out;
        }

        .popup h2 {
            font-size: 24px;
            margin-bottom: 10px;
            color: #00d4ff;
        }

        .popup p {
            font-size: 15px;
            margin-bottom: 18px;
        }

        .popup button {
            width: 120px;
            padding: 10px;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            color: white;
            background: linear-gradient(90deg, #007bff, #00d4ff);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(.9); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
</head>
<body>

<div class="pay-box">
    <h2>Complete Payment</h2>

    <?php if ($error): ?>
        <div class="msg error"><?= $error ?></div>
    <?php endif; ?>

    <div class="info">
        <strong>Customer:</strong> <?= $customer_name ?><br>
        <strong>Car:</strong> <?= $brand_model ?><br>
        <strong>Dates:</strong> <?= $start_date ?> → <?= $end_date ?><br>
        <strong>Daily Rate:</strong> $<?= number_format($daily_rate, 2) ?><br>
        <strong>Total Cost:</strong> $<?= number_format($total_cost, 2) ?>
    </div>

    <?php if (!$success): ?>
    <form method="post">
        <label>Payment Method</label>
        <select name="method" required>
            <option value="">-- Choose --</option>
            <option value="Credit Card">Credit Card</option>
            <option value="Debit Card">Debit Card</option>
            <option value="Cash">Cash</option>
            <option value="Online Payment">Online Payment</option>
        </select>

        <button type="submit">Pay Now</button>
    </form>
    <?php endif; ?>

    <a class="back" href="index.php">← Back to Dashboard</a>
</div>

<?php if (!empty($success)): ?>
<div class="overlay">
    <div class="popup">
        <h2>Payment Successful!</h2>
        <p>Thank you, <?= htmlspecialchars($customer_name) ?>.</p>
        <button onclick="window.location='index.php'">OK</button>
    </div>
</div>
<?php endif; ?>

</body>
</html>