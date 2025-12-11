<?php
session_start();
include "database.php";

if (!isset($_SESSION["customer_email"])) {
    header("Location: login.php");
    exit;
}

$error = "";
$success = "";

$dailyRates = [
    7107 => 90.00,  
    7103 => 55.00,  
    7105 => 85.00,  
    9101 => 50.00,  
    8112 => 95.00,  
    8114 => 65.00   
];

$imageMap = [
    "Honda Civic"      => "honda_civic.webp",
    "Toyota RAV4"      => "rav4.avif",
    "Subaru Outback"   => "subaru_outback.webp",
    "Nissan Sentra"    => "nissan_sentra.webp",
    "Ford F-150"       => "ford_f-150.webp",
    "Honda Accord"     => "honda_accord.jpg"
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $car_id     = isset($_POST["car_id"]) ? (int)$_POST["car_id"] : 0;
    $start_date = trim($_POST["start_date"] ?? "");
    $end_date   = trim($_POST["end_date"] ?? "");

    if (!$car_id || $start_date === "" || $end_date === "") {
        $error = "Please select a car and both dates.";
    } else {
        $start_ts = strtotime($start_date);
        $end_ts   = strtotime($end_date);

        if ($start_ts === false || $end_ts === false) {
            $error = "Invalid date format.";
        } else {
            $days = ($end_ts - $start_ts) / (60 * 60 * 24);

            if ($days <= 0) {
                $error = "End date must be after start date.";
            } elseif (!isset($dailyRates[$car_id])) {
                $error = "Invalid car selection.";
            } else {
                $daily_rate = $dailyRates[$car_id];
                $total_cost = $daily_rate * $days;

                $email = $_SESSION["customer_email"];
                $stmt = $conn->prepare("SELECT CUSTOMER_ID, NAME FROM CUSTOMER WHERE EMAIL = ?");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $stmt->bind_result($customer_id, $customer_name);
                if (!$stmt->fetch()) {
                    $error = "Customer record not found.";
                }
                $stmt->close();

                if ($error === "") {
                    $result = $conn->query("SELECT (MAX(RENTAL_ID) + 1, 9000) AS max_id FROM RENTAL");
                    $row = $result->fetch_assoc();
                    
                    if($row["max_id"] === NULL){
                     $rental_id = 9000;
                
                    }else {
                        $rental_id = $row["max_id"] + 1;
                    }
                   

                    $insert = $conn->prepare(
                        "INSERT INTO RENTAL (RENTAL_ID, START_DATE, END_DATE, DAILY_RATE, TOTAL_COST, CAR_ID, CUSTOMER_ID)
                         VALUES (?, ?, ?, ?, ?, ?, ?)"
                    );
                    $insert->bind_param(
                        "issddii",
                        $rental_id,
                        $start_date,
                        $end_date,
                        $daily_rate,
                        $total_cost,
                        $car_id,
                        $customer_id
                    );

                    if ($insert->execute()) {
                        $insert->close();

                        $update = $conn->prepare("UPDATE CAR SET RENTAL_STATUS = 'Rented' WHERE CAR_ID = ?");
                        $update->bind_param("i", $car_id);
                        $update->execute();
                        $update->close();
                        
                        header("Location: payment.php?rental_id=" . $rental_id);
                        exit;
                    } else {
                        $error = "Could not save reservation.";
                        $insert->close();
                    }
                }
            }
        }
    }
}

$carsQuery = "
    SELECT CAR_ID, BRAND_MODEL, YEAR_OF_MANUFACTURE, CATEGORY
    FROM CAR
    WHERE RENTAL_STATUS = 'Available'
    ORDER BY BRAND_MODEL ASC
";
$carsResult = $conn->query($carsQuery);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Make a Reservation</title>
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
            align-items: center;
        }

        .page-wrapper {
            width: 90%;
            max-width: 1100px;
            display: grid;
            grid-template-columns: 2fr 1.4fr;
            gap: 25px;
        }

        .car-list {
            background: rgba(0,0,0,0.55);
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 0 24px rgba(0,0,0,0.7);
            backdrop-filter: blur(5px);
            max-height: 540px;
            overflow-y: auto;
        }

        .car-list-title {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .car-option {
            display: block;
            margin-bottom: 14px;
            cursor: pointer;
        }

        .car-option input {
            display: none;
        }

        .car-card {
            display: grid;
            grid-template-columns: 130px 1fr;
            gap: 12px;
            background: rgba(255,255,255,0.03);
            border-radius: 12px;
            padding: 10px;
            transition: 0.25s;
        }

        .car-card img {
            width: 100%;
            height: 90px;
            object-fit: cover;
            border-radius: 10px;
        }

        .car-main {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .car-name {
            font-size: 16px;
            font-weight: 600;
        }

        .car-meta {
            font-size: 13px;
            opacity: 0.9;
        }

        .car-rate {
            margin-top: 4px;
            font-size: 13px;
            color: #00d4ff;
            font-weight: 500;
        }

        .car-option input:checked + .car-card {
            border: 2px solid #00d4ff;
            box-shadow: 0 0 18px rgba(0,180,255,0.6);
            transform: scale(1.02);
        }

        .reserve-box {
            background: rgba(0,0,0,0.7);
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 0 26px rgba(0,0,0,0.75);
            backdrop-filter: blur(6px);
        }

        .reserve-title {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .reserve-sub {
            font-size: 13px;
            opacity: 0.85;
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-size: 13px;
            margin-top: 10px;
            margin-bottom: 4px;
        }

        input[type="date"] {
            width: 100%;
            padding: 9px;
            border-radius: 8px;
            border: none;
            box-sizing: border-box;
        }

        .summary {
            margin-top: 12px;
            font-size: 13px;
            line-height: 1.4;
        }

        .btn-primary {
            width: 100%;
            margin-top: 16px;
            padding: 11px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            color: white;
            cursor: pointer;
            background: linear-gradient(90deg, #007bff, #00d4ff);
            transition: 0.25s;
        }

        .btn-primary:hover {
            transform: scale(1.03);
            box-shadow: 0 0 14px rgba(0,200,255,0.8);
        }

        .msg {
            padding: 8px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .msg.error {
            background: rgba(180,0,0,0.75);
        }

        .msg.success {
            background: rgba(0,140,40,0.75);
        }

        .back-link {
            margin-top: 10px;
            display: inline-block;
            font-size: 13px;
            color: #00c3ff;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 900px) {
            .page-wrapper {
                grid-template-columns: 1fr;
            }
            .car-list {
                max-height: none;
            }
        }
    </style>
</head>
<body>

<div class="page-wrapper">
    <div class="car-list">
        <div class="car-list-title">Choose Your Car</div>

        <?php if ($carsResult->num_rows === 0): ?>
            <p style="font-size:13px; opacity:0.8;">No cars are currently available.</p>
        <?php else: ?>
            <?php while ($car = $carsResult->fetch_assoc()): 
                $model = trim($car["BRAND_MODEL"]);
                $imgFile = $imageMap[$model] ?? "placeholder.jpg";
                $rate = $dailyRates[$car["CAR_ID"]] ?? 0;
            ?>
            <label class="car-option">
                <input type="radio" name="car_id" value="<?= $car["CAR_ID"] ?>" form="reserveForm" required>
                <div class="car-card">
                    <img src="images/<?= htmlspecialchars($imgFile) ?>" alt="<?= htmlspecialchars($model) ?>">
                    <div class="car-main">
                        <div>
                            <div class="car-name"><?= htmlspecialchars($model) ?></div>
                            <div class="car-meta">
                                Year: <?= htmlspecialchars($car["YEAR_OF_MANUFACTURE"]) ?> |
                                <?= htmlspecialchars($car["CATEGORY"]) ?>
                            </div>
                        </div>
                        <div class="car-rate">$<?= number_format($rate, 2) ?>/day</div>
                    </div>
                </div>
            </label>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>

    <div class="reserve-box">
        <div class="reserve-title">Make a Reservation</div>
        <div class="reserve-sub">Select a car on the left, then choose your dates.</div>

        <?php if ($error): ?>
            <div class="msg error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="msg success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="post" id="reserveForm">
            <label>Start Date</label>
            <input type="date" name="start_date" required>

            <label>End Date</label>
            <input type="date" name="end_date" required>

            <button type="submit" class="btn-primary">Confirm Reservation</button>
        </form>

        <a href="index.php" class="back-link">← Back to Dashboard</a>
    </div>
</div>

</body>
</html>