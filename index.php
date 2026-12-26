<?php
session_start();
require_once "Database.php";
require_once "AuthController.php";

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $db = (new Database())->connect();
    $auth = new AuthController($db);

    $user = $auth->login(trim($_POST["email"]), $_POST["password"]);
    if ($user) {
        $_SESSION["user"] = $user;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - MSS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
    <h2>Medical Services Login</h2>
    <?php if (isset($_GET["registered"])): ?><p class="ok">Registered successfully. Please login.</p><?php endif; ?>
    <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <p><a href="register.php">Create new patient account</a></p>
</div>
</body>
</html>
