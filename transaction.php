<?php
require_once "database.php";
require_login();

if ($_SERVER["REQUEST_METHOD"] !== "POST") { header("Location: dashboard.php"); exit; }
verify_csrf();

$type = $_POST["type"] ?? "";
$amount = filter_var($_POST["amount"] ?? null, FILTER_VALIDATE_FLOAT);
$description = trim($_POST["description"] ?? "");
$allowed = ["cashin", "cashout", "load", "bill"];

if (!in_array($type, $allowed, true) || $amount === false || $amount < 1 || $amount > 50000) {
    exit("Invalid transaction. <a href='dashboard.php'>Return to dashboard</a>");
}
if ($description === "") {
    $description = ["cashin"=>"Demo cash in", "cashout"=>"Demo cash out", "load"=>"Mobile load", "bill"=>"Bill payment"][$type];
}
$amount = round($amount, 2);
$uid = (int)$_SESSION["user_id"];

try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("SELECT balance FROM wallets WHERE user_id = ? FOR UPDATE");
    $stmt->execute([$uid]);
    $balance = $stmt->fetchColumn();
    if ($balance === false) throw new RuntimeException("Wallet not found.");

    if ($type === "cashin") {
        $update = $pdo->prepare("UPDATE wallets SET balance = balance + ? WHERE user_id = ?");
        $update->execute([$amount, $uid]);
    } else {
        if ((float)$balance < $amount) {
            $pdo->rollBack();
            exit("Not enough demo balance. <a href='dashboard.php'>Return to dashboard</a>");
        }
        $update = $pdo->prepare("UPDATE wallets SET balance = balance - ? WHERE user_id = ?");
        $update->execute([$amount, $uid]);
    }

    $reference = "EB" . date("YmdHis") . strtoupper(bin2hex(random_bytes(3)));
    $insert = $pdo->prepare("INSERT INTO transactions (user_id, type, amount, description, reference_no, status) VALUES (?, ?, ?, ?, ?, 'SUCCESS')");
    $insert->execute([$uid, $type, $amount, mb_substr($description, 0, 120), $reference]);
    $id = (int)$pdo->lastInsertId();
    $pdo->commit();

    header("Location: receipt.php?id=" . $id);
    exit;
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    exit("Transaction could not be completed. <a href='dashboard.php'>Return to dashboard</a>");
}
?>