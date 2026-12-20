<?php
require_once "database.php";
if (!empty($_SESSION["user_id"])) { header("Location: dashboard.php"); exit; }
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verify_csrf();
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $stmt = $pdo->prepare("SELECT id, name, password_hash FROM users WHERE phone = ?");
    $stmt->execute([$phone]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password_hash"])) {
        session_regenerate_id(true);
        $_SESSION["user_id"] = (int)$user["id"];
        $_SESSION["user_name"] = $user["name"];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Incorrect phone number or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login | EBANK</title><link rel="stylesheet" href="style.css"></head>
<body class="auth-page">
<div class="auth-card">
    <a class="brand" href="index.php">E<span>BANK</span></a>
    <p class="eyebrow">WELCOME BACK</p><h1>Log in to EBANK</h1>
    <p class="muted">Manage your demo wallet in one place.</p>
    <?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION["csrf_token"]) ?>">
        <label>Phone number</label><input name="phone" required autocomplete="tel" placeholder="09XXXXXXXXX">
        <label>Password</label><input type="password" name="password" required autocomplete="current-password" placeholder="Your password">
        <button class="btn primary full" type="submit">Log in</button>
    </form>
    <p class="center muted">New to EBANK? <a href="register.php">Create an account</a></p>
    <p class="tiny center">Demo project only. No real money or SMS verification.</p>
</div></body></html>