<?php
require_once "database.php";
require_login();
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION["user_id"]]);
$t = $stmt->fetch();
if (!$t) { http_response_code(404); exit("Receipt not found."); }
$incoming = $t["type"] === "cashin";
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Receipt | EBANK</title><link rel="stylesheet" href="style.css"></head>
<body class="receipt-page"><main class="receipt">
    <div class="receipt-check">✓</div><p class="eyebrow center">EBANK DEMO WALLET</p><h1 class="center">Transaction receipt</h1>
    <p class="center muted">Your demo transaction was recorded.</p>
    <div class="receipt-amount <?= $incoming ? "positive" : "negative" ?>"><?= $incoming ? "+" : "-" ?><?= peso($t["amount"]) ?></div>
    <div class="receipt-status"><span class="status"><?= e($t["status"]) ?></span></div>
    <div class="receipt-details">
        <div><span>Transaction type</span><b><?= e(ucfirst($t["type"])) ?></b></div>
        <div><span>Description</span><b><?= e($t["description"]) ?></b></div>
        <div><span>Date & time</span><b><?= e(date("F d, Y h:i:s A", strtotime($t["created_at"]))) ?></b></div>
        <div><span>Reference number</span><b><?= e($t["reference_no"]) ?></b></div>
    </div>
    <p class="tiny center">This is a simulated receipt for an educational project. It is not proof of a real payment.</p>
    <button class="btn primary full no-print" onclick="window.print()">Print / Save receipt</button>
    <a class="btn secondary full no-print" href="dashboard.php">Back to dashboard</a>
</main></body></html>