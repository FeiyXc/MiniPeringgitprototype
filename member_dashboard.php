<?php
// member_dashboard.php - landing page for a logged-in Registered Member.
require_once __DIR__ . '/member_guard.php';
require_once __DIR__ . '/member_layout.php';
$customerId = requireMember();

$me = memOne($conn, "SELECT CustomerName, Email, PhoneNumber FROM customer WHERE CustomerID = ?", 'i', [$customerId]);
if (!$me) { header('Location: member_logout.php'); exit; }   // account was deleted

$stats = memOne($conn,
    "SELECT COUNT(*) AS orders,
            COALESCE(SUM(CASE WHEN OrderStatus <> 'Cancelled' THEN TotalAmount END), 0) AS spent,
            COALESCE(SUM(OrderStatus LIKE 'Pending%'), 0) AS pending
     FROM customerorder WHERE CustomerID = ?", 'i', [$customerId]);

$recent = memAll($conn,
    "SELECT OrderID, OrderDate, OrderStatus, TotalAmount
     FROM customerorder WHERE CustomerID = ?
     ORDER BY OrderDate DESC, OrderID DESC LIMIT 5", 'i', [$customerId]);

// Spending per month, last 6 months (months with no orders show 0)
$rows = memAll($conn,
    "SELECT DATE_FORMAT(OrderDate, '%Y-%m') AS m, SUM(TotalAmount) AS total
     FROM customerorder
     WHERE CustomerID = ? AND OrderStatus <> 'Cancelled'
       AND OrderDate >= DATE_SUB(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL 5 MONTH)
     GROUP BY m", 'i', [$customerId]);
$byMonth = [];
foreach ($rows as $r) $byMonth[$r['m']] = (float)$r['total'];
$labels = []; $values = [];
for ($i = 5; $i >= 0; $i--) {
    $ts = strtotime("first day of -$i month");
    $labels[] = date('M Y', $ts);
    $values[] = round($byMonth[date('Y-m', $ts)] ?? 0, 2);
}

memberHeader('Dashboard', 'dashboard', [
  '<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>',
]);
?>
<h1>Dashboard</h1>

<section class="tiles four" aria-label="Your summary">
  <article class="tile green"><span class="tile-ico"><?= memIcon('orders') ?></span><div><div class="tile-val"><?= (int)$stats['orders'] ?></div><div class="tile-label">Orders placed</div></div></article>
  <article class="tile"><span class="tile-ico"><?= memIcon('revenue') ?></span><div><div class="tile-val"><?= rm(toCents($stats['spent'])) ?></div><div class="tile-label">Total spent (RM)</div></div></article>
  <article class="tile gold"><span class="tile-ico"><?= memIcon('clock') ?></span><div><div class="tile-val"><?= (int)$stats['pending'] ?></div><div class="tile-label">Orders in progress</div></div></article>
  <article class="tile blue"><span class="tile-ico"><?= memIcon('shop') ?></span><div><div class="tile-val" data-cart-tile>0</div><div class="tile-label">Items in your cart</div></div></article>
</section>

<div class="grid two">
  <div class="panel"><div class="panel-head"><h2>Your spending</h2><small>last 6 months, RM</small></div>
    <div class="chart-box"><canvas id="spendChart" role="img" aria-label="Your spending per month"></canvas></div></div>
  <div class="panel"><div class="panel-head"><h2>Quick actions</h2></div>
    <div class="quick">
      <a class="btn" href="member_shop.php">Shop now</a>
      <a class="btn alt" href="history.php">My transactions</a>
      <a class="btn alt" href="profile.php">Edit profile</a>
    </div>
    <h2 style="margin-top:20px;font-size:1rem">My details</h2>
    <p><?= e($me['CustomerName']) ?><br><span class="muted"><?= e($me['Email']) ?> · <?= e($me['PhoneNumber']) ?></span></p>
  </div>
</div>

<div class="card">
  <h2>Recent orders</h2>
  <?php if (!$recent): ?>
    <p class="muted">No orders yet. <a href="member_shop.php">Start shopping</a>.</p>
  <?php else: ?>
  <div class="table-wrap"><table>
    <thead><tr><th>Receipt</th><th>Date</th><th>Status</th><th class="num">Total (RM)</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($recent as $o):
        $cls = $o['OrderStatus'] === 'Cancelled' ? 'cancel' : ($o['OrderStatus'] === 'Completed' ? 'done' : ''); ?>
      <tr>
        <td><?= e(receiptNo((int)$o['OrderID'])) ?></td>
        <td><?= e(date('d M Y, H:i', strtotime($o['OrderDate']))) ?></td>
        <td><span class="badge <?= $cls ?>"><?= e($o['OrderStatus']) ?></span></td>
        <td class="num"><?= rm(toCents($o['TotalAmount'])) ?></td>
        <td><a href="receipt.php?id=<?= (int)$o['OrderID'] ?>">Receipt</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <a href="history.php">View all transactions</a>
  <?php endif; ?>
</div>
<?php memberFooter(['<script>
  (function () {
    var d = ' . json_encode(['labels' => $labels, 'values' => $values], JSON_HEX_TAG) . ';
    var css = getComputedStyle(document.documentElement);
    Chart.defaults.color = css.getPropertyValue("--muted").trim();
    Chart.defaults.borderColor = css.getPropertyValue("--line").trim();
    new Chart(document.getElementById("spendChart"), {
      type: "bar",
      data: { labels: d.labels, datasets: [{ label: "Spent (RM)", data: d.values, backgroundColor: css.getPropertyValue("--c-orange").trim(), borderRadius: 3 }] },
      options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
    });
  })();
</script>']);
