<?php
// receipt.php?id=ORDER_ID - on-screen receipt. "Print / Save as PDF" uses the browser's print dialog.
require_once __DIR__ . '/member_guard.php';
require_once __DIR__ . '/member_layout.php';
$customerId = requireMember();

$orderId = (int)($_GET['id'] ?? 0);

// CustomerID in the WHERE clause: a member can only ever open their own receipts.
$order = memOne($conn,
    "SELECT o.OrderID, o.OrderDate, o.OrderType, o.DeliveryAddress, o.OrderStatus, o.TotalAmount,
            c.CustomerName, c.Email,
            p.PaymentMethod, p.PaymentStatus, p.PaymentReference
     FROM customerorder o
     JOIN customer c ON c.CustomerID = o.CustomerID
     LEFT JOIN payment p ON p.OrderID = o.OrderID
     WHERE o.OrderID = ? AND o.CustomerID = ?
     LIMIT 1", 'ii', [$orderId, $customerId]);

if (!$order) {
    http_response_code(404);
    memberHeader('Receipt not found', 'history');
    echo '<h1>Receipt not found</h1><p><a href="history.php">Back to transactions</a></p>';
    memberFooter();
    exit;
}

$items = memAll($conn,
    "SELECT pr.ProductName, i.Quantity, i.UnitPrice, i.Subtotal
     FROM orderitem i JOIN product pr ON pr.ProductID = i.ProductID
     WHERE i.OrderID = ? ORDER BY i.OrderItemID", 'i', [$orderId]);

$emailMsg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'email') {
    if (!verifyCsrfToken($_POST['csrf'] ?? null)) {
        $emailMsg = ['error', 'Session expired. Please try again.'];
    } elseif (time() - ($_SESSION['receipt_sent'][$orderId] ?? 0) < 60) {
        $emailMsg = ['error', 'This receipt was just sent. Please wait a minute before sending it again.'];
    } else {
        $r = sendPaymentEmail($orderId);
        if ($r['sent']) {
            $_SESSION['receipt_sent'][$orderId] = time();
            $emailMsg = ['ok', 'Receipt emailed to ' . $order['Email'] . '. Check your spam folder too.'];
        } else {
            $why = (defined('APP_ENV') && APP_ENV === 'local') ? ' Reason: ' . (mailLastError() ?: 'see the PHP error log.') : ' Please try again later.';
            $emailMsg = ['error', 'The email was not sent.' . $why];
        }
    }
}

$ts = strtotime($order['OrderDate']);
memberHeader('Receipt ' . receiptNo($orderId), 'history');
?>
<?php if ($emailMsg): ?><div class="flash <?= e($emailMsg[0]) ?> no-print" role="status"><?= e($emailMsg[1]) ?></div><?php endif; ?>
<?php if (($_GET['new'] ?? '') === '1'): ?>
  <div class="flash ok no-print">Payment successful. Thank you for your order!</div>
  <script>try { localStorage.removeItem('pmpp_cart'); } catch (e) {}</script>   <!-- cart is now paid for -->
<?php endif; ?>

<div class="card receipt">
  <h1>Payment Receipt</h1>
  <p style="text-align:center" class="muted">Pasar Mini Peringgit Permai</p>
  <div class="meta">
    <strong>Receipt no:</strong> <?= e(receiptNo($orderId)) ?><br>
    <strong>Date:</strong> <?= e(date('d M Y', $ts)) ?> &nbsp; <strong>Time:</strong> <?= e(date('H:i:s', $ts)) ?><br>
    <strong>Member:</strong> <?= e($order['CustomerName']) ?> (<?= e($order['Email']) ?>)<br>
    <strong>Order type:</strong> <?= e($order['OrderType']) ?>
      <?php if ($order['DeliveryAddress']): ?> - <?= e($order['DeliveryAddress']) ?><?php endif; ?><br>
    <strong>Payment:</strong> <?= e($order['PaymentMethod'] ?? 'N/A') ?> (dummy) - <?= e($order['PaymentStatus'] ?? 'N/A') ?><br>
    <strong>Reference:</strong> <?= e($order['PaymentReference'] ?? '-') ?><br>
    <strong>Order status:</strong> <?= e($order['OrderStatus']) ?>
  </div>

  <div class="table-wrap"><table>
    <thead><tr><th>Item</th><th class="num">Price (RM)</th><th class="num">Qty</th><th class="num">Subtotal (RM)</th></tr></thead>
    <tbody>
    <?php foreach ($items as $i): ?>
      <tr>
        <td><?= e($i['ProductName']) ?></td>
        <td class="num"><?= rm(toCents($i['UnitPrice'])) ?></td>
        <td class="num"><?= e(qtyFmt($i['Quantity'])) ?></td>
        <td class="num"><?= rm(toCents($i['Subtotal'])) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot><tr><th colspan="3" class="num">Total (RM)</th><th class="num"><?= rm(toCents($order['TotalAmount'])) ?></th></tr></tfoot>
  </table></div>
</div>

<div class="no-print" style="text-align:center">
  <button class="btn" type="button" onclick="window.print()">Print / Save as PDF</button>
  <form method="POST" action="receipt.php?id=<?= (int)$orderId ?>" style="display:inline">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <button class="btn alt" type="submit" name="action" value="email">Email me this receipt</button>
  </form>
  <a class="btn alt" href="history.php">Transactions</a>
  <a class="btn alt" href="index.html">Continue shopping</a>
</div>
<?php memberFooter();
