<?php
session_start();
include "database.php";

if (!isset($_SESSION["admin"])) {
    header("Location: admin_login.php");
    exit;
}

$result = $conn->query("SELECT * FROM CUSTOMER ORDER BY CUSTOMER_ID ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Users</title>
    <style>
        body {
            background: #0e1726;
            color: white;
            font-family: Poppins, sans-serif;
            padding: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border-bottom: 1px solid #333;
            padding: 10px;
            text-align: left;
        }

        th { color: #00c3ff; }
    </style>
</head>
<body>

<h1>All Registered Users</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>DOB</th>
        <th>Address</th>
        <th>Email</th>
        <th>Phone</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row["CUSTOMER_ID"] ?></td>
        <td><?= $row["NAME"] ?></td>
        <td><?= $row["DATE_OF_BIRTH"] ?></td>
        <td><?= $row["ADDRESS"] ?></td>
        <td><?= $row["EMAIL"] ?></td>
        <td><?= $row["PHONE"] ?></td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>