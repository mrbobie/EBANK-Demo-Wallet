<?php
require_once "database.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verify_csrf();
    $name = trim($_POST["name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";

    if ($name === "" || !preg_match('/^[0-9+\-\s]{10,16}$/', $phone) || strlen($password) < 8) {
        $error = "Enter your name, a valid phone number, and a password with at least 8 characters.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("INSERT INTO users (name, phone, password_hash) VALUES (?, ?, ?)");
            $stmt->execute([$name, $phone, password_hash($password, PASSWORD_DEFAULT)]);
            $userId = (int)$pdo->lastInsertId();
            $wallet = $pdo->prepare("INSERT INTO wallets (user_id, balance) VALUES (?, 0.00)");
            $wallet->execute([$userId]);
            $pdo->commit();

            session_regenerate_id(true);
            $_SESSION["user_id"] = $userId;
            $_SESSION["user_name"] = $name;
            header("Location: dashboard.php");
            exit;
        } catch (PDOException $ex) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = "That phone number may already be registered. Try logging in.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Create account | EBANK</title><link rel="stylesheet" href="style.css"></head>
<body class="auth-page">
<div class="auth-card">
    <a class="brand" href="login.php">E<span>BANK</span></a>
    <p class="eyebrow">GET STARTED</p><h1>Create your account</h1>
    <p class="muted">Create a demo wallet account to explore EBANK.</p>
    <?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION["csrf_token"]) ?>">
        <label>Full name</label><input name="name" required maxlength="100" autocomplete="name" placeholder="Your full name">
        <label>Phone number</label><input name="phone" required maxlength="16" autocomplete="tel" placeholder="09XXXXXXXXX">
        <label>Password</label><input type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="At least 8 characters">
        <label>Confirm password</label><input type="password" name="confirm_password" required minlength="8" autocomplete="new-password" placeholder="Repeat password">
        <button class="btn primary full" type="submit">Create account</button>
    </form>
    <p class="center muted">Already have an account? <a href="login.php">Log in</a></p>
    <p class="tiny center">Demo project only. No real money or SMS verification.</p>
</div></body></html>