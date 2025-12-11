<?php
session_start();
include "database.php";

if (!isset($_SESSION["customer_email"])) {
    header("Location: login.php");
    exit;
}

$q = $_GET["q"] ?? "";
$category = $_GET["category"] ?? "";
$status = $_GET["status"] ?? "";


$sql = "SELECT CAR_ID, BRAND_MODEL, YEAR_OF_MANUFACTURE, CATEGORY, RENTAL_STATUS FROM CAR WHERE 1 ";
$params = [];
$types = "";


if ($q !== "") {
    $sql .= "AND (BRAND_MODEL LIKE ? OR CATEGORY LIKE ? OR YEAR_OF_MANUFACTURE LIKE ?) ";
    $keyword = "%$q%";
    $params[] = $keyword; $types .= "s";
    $params[] = $keyword; $types .= "s";
    $params[] = $keyword; $types .= "s";
}


if ($category !== "") {
    $sql .= "AND CATEGORY = ? ";
    $params[] = $category;
    $types .= "s";
}


if ($status !== "") {
    $sql .= "AND RENTAL_STATUS = ? ";
    $params[] = $status;
    $types .= "s";
}

$sql .= "ORDER BY BRAND_MODEL ASC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$query = $stmt->get_result();

$carImages = [
    "Honda Civic" => "images/honda_civic.webp",
    "Toyota RAV4" => "images/rav4.avif",
    "Subaru Outback" => "images/subaru_outback.webp",
    "Nissan Sentra" => "images/nissan_sentra.webp",
    "Ford F-150" => "images/ford_f-150.webp",
    "Honda Accord" => "images/honda_accord.jpg"
];
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Available Cars</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

body {
    margin: 0;
    padding: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #0a0f24, #003366, #005b99);
    min-height: 100vh;
    padding: 40px;
    color: white;
}

.page-title {
    text-align: center;
    font-size: 34px;
    font-weight: 600;
    margin-bottom: 30px;
}


.search-container {
    width: 90%;
    margin: 0 auto 25px auto;
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr;
    gap: 12px;
}

.search-container input,
.search-container select {
    padding: 12px;
    border-radius: 8px;
    border: none;
    font-size: 15px;
}

.search-container button {
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: linear-gradient(90deg, #007bff, #00d4ff);
    color: white;
    font-size: 15px;
    cursor: pointer;
    transition: 0.3s;
}

.search-container button:hover {
    transform: scale(1.05);
    box-shadow: 0 0 12px rgba(0,200,255,0.7);
}


.grid {
    width: 90%;
    margin: auto;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
    gap: 25px;
}

.card {
    background: rgba(255,255,255,0.06);
    padding: 18px;
    border-radius: 14px;
    backdrop-filter: blur(6px);
    box-shadow: 0 0 18px rgba(0,0,0,0.4);
    transition: 0.3s;
}

.card:hover {
    transform: scale(1.04);
    box-shadow: 0 0 25px rgba(0, 200, 255, 0.5);
}

.card img {
    width: 100%;
    height: 165px;
    border-radius: 10px;
    object-fit: cover;
    margin-bottom: 10px;
}

.car-name {
    font-size: 20px;
    font-weight: 600;
}

.car-info {
    font-size: 14px;
    margin: 4px 0;
}

.status {
    padding: 6px 10px;
    display: inline-block;
    border-radius: 8px;
    margin-top: 8px;
    font-size: 13px;
}

.Available { background: rgba(0,200,70,0.7); }
.Rented { background: rgba(200,0,0,0.7); }
.Under_Maintenance { background: rgba(255,160,0,0.7); }

button {
    width: 100%;
    padding: 10px;
    margin-top: 12px;
    border-radius: 8px;
    border: none;
    background: linear-gradient(90deg, #007bff, #00d4ff);
    cursor: pointer;
    color: white;
    font-size: 15px;
    transition: 0.3s;
}

button:hover {
    transform: scale(1.05);
    box-shadow: 0 0 12px rgba(0, 200, 255, 0.8);
}

button[disabled] {
    background: gray;
    cursor: not-allowed;
    opacity: 0.6;
}
</style>
</head>

<body>

<div class="page-title">Available Cars</div>


<form method="get" class="search-container">
    <input type="text" name="q" placeholder="Search by model, category, or year..." value="<?= htmlspecialchars($q) ?>">

    <select name="category">
        <option value="">All Categories</option>
        <option value="SUV" <?= $category=="SUV"?"selected":"" ?>>SUV</option>
        <option value="Sedan" <?= $category=="Sedan"?"selected":"" ?>>Sedan</option>
        <option value="Truck" <?= $category=="Truck"?"selected":"" ?>>Truck</option>
        <option value="Hatchback" <?= $category=="Hatchback"?"selected":"" ?>>Hatchback</option>
    </select>

    <select name="status">
        <option value="">Any Status</option>
        <option value="Available" <?= $status=="Available"?"selected":"" ?>>Available</option>
        <option value="Rented" <?= $status=="Rented"?"selected":"" ?>>Rented</option>
        <option value="Under Maintenance" <?= $status=="Under Maintenance"?"selected":"" ?>>Under Maintenance</option>
    </select>

    <button type="submit">Search</button>
</form>


<div class="grid">

<?php while($car = $query->fetch_assoc()):
    $model = trim($car["BRAND_MODEL"]);
    $img = $carImages[$model] ?? "images/default_car.jpg";
    $statusClass = str_replace(" ", "_", $car["RENTAL_STATUS"]);
?>
    <div class="card">
        <img src="<?= $img ?>" alt="<?= $model ?>">
        
        <div class="car-name"><?= $model ?></div>
        <div class="car-info">Year: <?= $car["YEAR_OF_MANUFACTURE"] ?></div>
        <div class="car-info">Category: <?= $car["CATEGORY"] ?></div>
        <div class="status <?= $statusClass ?>"><?= $car["RENTAL_STATUS"] ?></div>

        <?php if ($car["RENTAL_STATUS"] === "Available"): ?>
            <a href="reserve.php?car_id=<?= $car['CAR_ID'] ?>">
                <button>Reserve</button>
            </a>
        <?php else: ?>
            <button disabled>Unavailable</button>
        <?php endif; ?>
    </div>
<?php endwhile; ?>

</div>

</body>
</html>