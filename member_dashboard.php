<?php
// member_dashboard.php - landing page for a logged-in Registered Member.
require_once __DIR__ . '/member_guard.php';
require_once __DIR__ . '/member_layout.php';
$customerId = requireMember();

$me = memOne($conn, "SELECT CustomerName, Email, PhoneNumber FROM customer WHERE CustomerID = ?", 'i', [$customerId]);
if (!$me) { header('Location: member_logout.php'); exit; }   // account was deleted

$stats = memOne($conn,
    "SELECT COUNT(*) AS orders,
            COALESCE(SUM(CASE WHEN OrderStatus <> 'Cancelled' THEN TotalAmount END), 0) AS spent
     FROM customerorder WHERE CustomerID = ?", 'i', [$customerId]);

$recent = memAll($conn,
    "SELECT OrderID, OrderDate, OrderStatus, TotalAmount
     FROM customerorder WHERE CustomerID = ?
     ORDER BY OrderDate DESC, OrderID DESC LIMIT 5", 'i', [$customerId]);

memberHeader('Dashboard', 'dashboard');
?>
<h1>Welcome, <?= e($me['CustomerName']) ?></h1>

<section class="stats">
  <div class="card stat"><div class="label">Orders placed</div><div class="val"><?= (int)$stats['orders'] ?></div></div>
  <div class="card stat"><div class="label">Total spent (RM)</div><div class="val"><?= rm(toCents($stats['spent'])) ?></div></div>
</section>

<div class="card">
  <h2 style="margin-top:0">My details</h2>
  <p>Email: <?= e($me['Email']) ?><br>Phone: <?= e($me['PhoneNumber']) ?></p>
  <a class="btn alt" href="profile.php">Edit profile</a>
  <a class="btn" href="index.html">Continue shopping</a>
</div>

<div class="card">
  <h2 style="margin-top:0">Recent orders</h2>
  <?php if (!$recent): ?>
    <p class="muted">No orders yet. <a href="index.html">Start shopping</a>.</p>
  <?php else: ?>
  <div class="table-wrap"><table>
    <thead><tr><th>Receipt</th><th>Date</th><th>Status</th><th class="num">Total (RM)</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($recent as $o): ?>
      <tr>
        <td><?= e(receiptNo((int)$o['OrderID'])) ?></td>
        <td><?= e(date('d M Y, H:i', strtotime($o['OrderDate']))) ?></td>
        <td><span class="badge"><?= e($o['OrderStatus']) ?></span></td>
        <td class="num"><?= rm(toCents($o['TotalAmount'])) ?></td>
        <td><a href="receipt.php?id=<?= (int)$o['OrderID'] ?>">Receipt</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <a href="history.php">View all transactions</a>
  <?php endif; ?>
</div>
<?php memberFooter();
