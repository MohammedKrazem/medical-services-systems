<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: index.php");
    exit;
}
$user = $_SESSION["user"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - MSS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
    <h2>Welcome, <?= htmlspecialchars($user["full_name"]) ?></h2>
    <p>Patient ID: <?= htmlspecialchars($user["patient_id"]) ?></p>
    <p>Email: <?= htmlspecialchars($user["email"]) ?></p>
    <a href="logout.php">Logout</a>
</div>
</body>
</html>
