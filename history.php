<?php
// history.php - the logged-in member's own transactions (date, time, price, qty, subtotal, total).
require_once __DIR__ . '/member_guard.php';
require_once __DIR__ . '/member_layout.php';
$customerId = requireMember();

$orders = memAll($conn,
    "SELECT o.OrderID, o.OrderDate, o.OrderType, o.OrderStatus, o.TotalAmount, p.PaymentMethod
     FROM customerorder o
     LEFT JOIN payment p ON p.OrderID = o.OrderID
     WHERE o.CustomerID = ?
     ORDER BY o.OrderDate DESC, o.OrderID DESC
     LIMIT 100", 'i', [$customerId]);

// Items for those orders, fetched in one query and grouped in PHP.
$itemsByOrder = [];
if ($orders) {
    $ids = array_map(fn($o) => (int)$o['OrderID'], $orders);
    $ph  = implode(',', array_fill(0, count($ids), '?'));
    $rows = memAll($conn,
        "SELECT i.OrderID, pr.ProductName, i.Quantity, i.UnitPrice, i.Subtotal
         FROM orderitem i JOIN product pr ON pr.ProductID = i.ProductID
         WHERE i.OrderID IN ($ph) ORDER BY i.OrderItemID", str_repeat('i', count($ids)), $ids);
    foreach ($rows as $r) $itemsByOrder[(int)$r['OrderID']][] = $r;
}

memberHeader('Transactions', 'history');
?>
<h1>Transaction history</h1>

<?php if (!$orders): ?>
  <div class="card"><p class="muted">No transactions yet. <a href="index.html">Start shopping</a>.</p></div>
<?php endif; ?>

<?php foreach ($orders as $o):
    $oid = (int)$o['OrderID'];
    $ts  = strtotime($o['OrderDate']);
    $cls = $o['OrderStatus'] === 'Cancelled' ? 'cancel' : ($o['OrderStatus'] === 'Completed' ? 'done' : '');
?>
  <div class="card">
    <h2 style="margin-top:0">
      <?= e(receiptNo($oid)) ?> &middot; <?= e(date('d M Y', $ts)) ?> <?= e(date('H:i:s', $ts)) ?>
      <span class="badge <?= $cls ?>"><?= e($o['OrderStatus']) ?></span>
    </h2>
    <p class="muted"><?= e($o['OrderType']) ?> &middot; <?= e($o['PaymentMethod'] ?? 'N/A') ?></p>
    <div class="table-wrap"><table>
      <thead><tr><th>Item</th><th class="num">Price (RM)</th><th class="num">Qty</th><th class="num">Subtotal (RM)</th></tr></thead>
      <tbody>
      <?php foreach ($itemsByOrder[$oid] ?? [] as $i): ?>
        <tr>
          <td><?= e($i['ProductName']) ?></td>
          <td class="num"><?= rm(toCents($i['UnitPrice'])) ?></td>
          <td class="num"><?= e(qtyFmt($i['Quantity'])) ?></td>
          <td class="num"><?= rm(toCents($i['Subtotal'])) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
      <tfoot><tr><th colspan="3" class="num">Total (RM)</th><th class="num"><?= rm(toCents($o['TotalAmount'])) ?></th></tr></tfoot>
    </table></div>
    <a href="receipt.php?id=<?= $oid ?>">View receipt</a>
  </div>
<?php endforeach; ?>
<?php memberFooter();
