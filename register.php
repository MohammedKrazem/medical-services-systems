<?php
session_start();
require_once "Database.php";
require_once "AuthController.php";

$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $db = (new Database())->connect();
    $auth = new AuthController($db);

    $result = $auth->register(
        trim($_POST["patient_id"]),
        trim($_POST["full_name"]),
        trim($_POST["email"]),
        $_POST["password"],
        trim($_POST["phone"])
    );

    if ($result === true) {
        header("Location: index.php?registered=1");
        exit;
    } else {
        $message = $result;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - MSS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
    <h2>Patient Registration</h2>
    <?php if ($message): ?><p class="error"><?= htmlspecialchars($message) ?></p><?php endif; ?>
    <form method="POST">
        <input type="text" name="patient_id" placeholder="Patient ID (e.g. P-1001)" required>
        <input type="text" name="full_name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Phone">
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Register</button>
    </form>
    <p><a href="index.php">Already have an account? Login</a></p>
</div>
</body>
</html>
