<?php
require_once "database.php";
require_login();

$stmt = $pdo->prepare("SELECT balance FROM wallets WHERE user_id = ?");
$stmt->execute([$_SESSION["user_id"]]);
$balance = (float)($stmt->fetchColumn() ?: 0);

$stmt = $pdo->prepare("SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC, id DESC LIMIT 8");
$stmt->execute([$_SESSION["user_id"]]);
$transactions = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT type, SUM(amount) AS total FROM transactions WHERE user_id = ? AND type IN ('cashout','load','bill') GROUP BY type");
$stmt->execute([$_SESSION["user_id"]]);
$spending = $stmt->fetchAll();
$spent = 0;
foreach ($spending as $s) $spent += (float)$s["total"];
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Dashboard | EBANK</title><link rel="stylesheet" href="style.css"></head>
<body>
<header class="topbar"><a class="brand" href="dashboard.php">E<span>BANK</span></a><div class="top-right"><span class="welcome">Hi, <?= e($_SESSION["user_name"]) ?></span><a class="logout" href="logout.php">Log out</a></div></header>
<main class="container">
    <div class="page-heading"><div><p class="eyebrow">OVERVIEW</p><h1>Your dashboard</h1><p class="muted">Here is a summary of your demo wallet.</p></div></div>
    <section class="balance-card">
        <div><p class="balance-label">AVAILABLE DEMO BALANCE</p><div class="balance-amount"><?= peso($balance) ?></div><p class="balance-note">This is simulated money for a school project.</p></div>
        <div class="wallet-symbol">₱</div>
    </section>
    <section class="action-grid">
        <a class="action-card" href="#transaction-form"><span class="action-icon">＋</span><b>Cash In</b><small>Add demo funds</small></a>
        <a class="action-card" href="#transaction-form"><span class="action-icon">↗</span><b>Cash Out</b><small>Withdraw demo funds</small></a>
        <a class="action-card" href="#transaction-form"><span class="action-icon">▣</span><b>Buy Load</b><small>Simulate mobile load</small></a>
        <a class="action-card" href="#transaction-form"><span class="action-icon">▤</span><b>Pay Bills</b><small>Simulate bill payment</small></a>
    </section>
    <section class="two-columns">
        <div class="panel" id="transaction-form">
            <div class="panel-heading"><div><h2>Make a transaction</h2><p class="muted">Choose a demo service.</p></div></div>
            <form action="transaction.php" method="post" class="transaction-form">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION["csrf_token"]) ?>">
                <label>Transaction type</label>
                <select name="type" id="type" required>
                    <option value="cashin">Cash In</option><option value="cashout">Cash Out</option><option value="load">Buy Load</option><option value="bill">Pay Bills</option>
                </select>
                <label>Amount (PHP)</label><input type="number" name="amount" min="1" max="50000" step="0.01" required placeholder="e.g. 100">
                <label>Description / Provider</label><input name="description" maxlength="120" placeholder="e.g. Mobile load or electricity bill">
                <button class="btn primary full" type="submit">Continue transaction</button>
            </form>
            <p class="tiny">All transactions here are simulations. No actual payment is made.</p>
        </div>
        <div class="panel">
            <div class="panel-heading"><div><h2>Spending summary</h2><p class="muted">Total demo spending</p></div></div>
            <div class="spent-total"><?= peso($spent) ?></div>
            <div class="spend-list">
            <?php foreach (["cashout"=>"Cash Out","load"=>"Mobile Load","bill"=>"Bills"] as $key=>$label):
                $value = 0;
                foreach ($spending as $s) if ($s["type"] === $key) $value = (float)$s["total"];
                $percent = $spent > 0 ? min(100, ($value / $spent) * 100) : 0;
            ?>
                <div class="spend-row"><div class="spend-label"><span><?= e($label) ?></span><b><?= peso($value) ?></b></div><div class="bar"><span style="width:<?= $percent ?>%"></span></div></div>
            <?php endforeach; ?>
            </div>
        </div>
    </section>
    <section class="panel history-panel">
        <div class="panel-heading"><div><h2>Recent transactions</h2><p class="muted">Your latest activity</p></div></div>
        <?php if (!$transactions): ?><p class="empty">No transactions yet. Try a demo Cash In to get started.</p><?php else: ?>
        <div class="table-wrap"><table><thead><tr><th>Transaction</th><th>Date & time</th><th>Amount</th><th>Status</th><th></th></tr></thead><tbody>
        <?php foreach ($transactions as $t): ?>
            <tr><td><b><?= e(ucfirst($t["type"])) ?></b><small><?= e($t["description"]) ?></small></td><td><?= e(date("M d, Y h:i:s A", strtotime($t["created_at"]))) ?></td><td class="<?= in_array($t["type"], ["cashin"]) ? "positive" : "negative" ?>"><?= $t["type"] === "cashin" ? "+" : "-" ?><?= peso($t["amount"]) ?></td><td><span class="status"><?= e($t["status"]) ?></span></td><td><a href="receipt.php?id=<?= (int)$t["id"] ?>">Receipt</a></td></tr>
        <?php endforeach; ?>
        </tbody></table></div><?php endif; ?>
    </section>
    <footer class="footer">EBANK Demo Wallet · Educational project only</footer>
</main></body></html>