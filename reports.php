<?php
// Transaction report: summary by Daily/Weekly/Monthly + full transaction list.
// Exports: on-screen (this page), Print, PDF (jsPDF in browser), CSV (server).
require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/_layout.php';
requireRole(['admin']);

$period = cleanPeriod($_GET['period'] ?? 'daily');
$r      = parseRange();
$statuses = ['all', 'Completed', 'Pending Pickup', 'Cancelled'];
$statusIn = $_GET['status'] ?? 'all';
$status = in_array($statusIn, $statuses, true) ? $statusIn : 'all';
$expr   = periodExpr($period);

$base = "o.OrderDate >= ? AND o.OrderDate < ? AND (? = 'all' OR o.OrderStatus = ?)";
$t = 'ssss'; $p = [$r['start'], $r['end'], $status, $status];

try {
    $summary = dbAll($conn, "SELECT $expr AS label, COUNT(*) AS orders,
                                    SUM(o.OrderStatus = 'Cancelled') AS cancelled,
                                    SUM(CASE WHEN o.OrderStatus <> 'Cancelled' THEN o.TotalAmount ELSE 0 END) AS revenue
                             FROM customerorder o WHERE $base GROUP BY label ORDER BY label", $t, $p);

    $txns = dbAll($conn, "SELECT o.OrderID, o.OrderDate, c.CustomerName, o.OrderType, o.OrderStatus,
                                 COALESCE(py.PaymentMethod, '-') AS PaymentMethod, o.TotalAmount
                          FROM customerorder o
                          JOIN customer c ON c.CustomerID = o.CustomerID
                          LEFT JOIN (SELECT OrderID, MAX(PaymentMethod) AS PaymentMethod FROM payment GROUP BY OrderID) py ON py.OrderID = o.OrderID
                          WHERE $base ORDER BY o.OrderDate DESC, o.OrderID DESC LIMIT 2000", $t, $p);
} catch (mysqli_sql_exception $ex) {
    error_log('reports.php: ' . $ex->getMessage());
    flash('error', 'Could not load the report. Check that 01_admin_schema.sql has been run.');
    $summary = []; $txns = [];
}

// ---- CSV export (must run before any HTML) ----
if (($_GET['export'] ?? '') === 'csv') {
    $safe = fn($v) => (is_string($v) && $v !== '' && strpos('=+-@', $v[0]) !== false) ? "'" . $v : $v;  // block spreadsheet formula injection
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="transactions_' . $r['from'] . '_to_' . $r['to'] . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");                       // BOM so Excel reads UTF-8
    fputcsv($out, ['Order ID', 'Date', 'Customer', 'Type', 'Status', 'Payment', 'Total (RM)']);
    foreach ($txns as $x) {
        fputcsv($out, [$x['OrderID'], $x['OrderDate'], $safe($x['CustomerName']), $x['OrderType'], $x['OrderStatus'], $x['PaymentMethod'], $x['TotalAmount']]);
    }
    fclose($out);
    exit;
}

$totRevenue = array_sum(array_map(fn($s) => (float)$s['revenue'], $summary));
$totOrders  = array_sum(array_map(fn($s) => (int)$s['orders'], $summary));
$totCancel  = array_sum(array_map(fn($s) => (int)$s['cancelled'], $summary));
$qs = http_build_query(['period' => $period, 'from' => $r['from'], 'to' => $r['to'], 'status' => $status]);

adminHeader('Transaction reports', 'reports', [
  '<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>',
  '<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>',
]);
?>
<form class="filters no-print" method="GET" action="reports.php">
  <div><label for="period">Summary by</label>
    <select id="period" name="period">
      <?php foreach (['daily' => 'Daily', 'weekly' => 'Weekly', 'monthly' => 'Monthly'] as $k => $lbl): ?>
        <option value="<?= $k ?>" <?= $period === $k ? 'selected' : '' ?>><?= $lbl ?></option>
      <?php endforeach; ?>
    </select></div>
  <div><label for="from">From</label><input type="date" id="from" name="from" value="<?= e($r['from']) ?>"></div>
  <div><label for="to">To</label><input type="date" id="to" name="to" value="<?= e($r['to']) ?>"></div>
  <div><label for="status">Order status</label>
    <select id="status" name="status">
      <?php foreach ($statuses as $s): ?>
        <option value="<?= e($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= $s === 'all' ? 'All statuses' : e($s) ?></option>
      <?php endforeach; ?>
    </select></div>
  <button class="btn primary" type="submit">Show report</button>
  <button class="btn" type="button" id="pdfBtn">Download PDF</button>
  <a class="btn" href="reports.php?<?= e($qs) ?>&amp;export=csv">Download CSV</a>
  <button class="btn" type="button" onclick="window.print()">Print</button>
</form>

<p class="muted" style="margin-bottom:12px">
  <?= e($r['from']) ?> to <?= e($r['to']) ?> · <?= $status === 'all' ? 'all statuses' : e($status) ?>.
  Revenue leaves out cancelled orders.
</p>

<div class="panel" style="margin-bottom:20px">
  <h2><?= e(ucfirst($period)) ?> summary</h2>
  <div class="table-wrap"><table id="summaryTable">
    <thead><tr><th><?= $period === 'weekly' ? 'Week starting' : ($period === 'monthly' ? 'Month' : 'Date') ?></th>
      <th class="num">Orders</th><th class="num">Cancelled</th><th class="num">Revenue (RM)</th></tr></thead>
    <tbody>
    <?php if (!$summary): ?><tr><td colspan="4" class="muted">No orders in this range.</td></tr><?php endif; ?>
    <?php foreach ($summary as $s): ?>
      <tr><td><?= e($s['label']) ?></td><td class="num"><?= (int)$s['orders'] ?></td>
          <td class="num"><?= (int)$s['cancelled'] ?></td><td class="num"><?= money($s['revenue']) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot><tr><td>Total</td><td class="num"><?= $totOrders ?></td><td class="num"><?= $totCancel ?></td><td class="num"><?= money($totRevenue) ?></td></tr></tfoot>
  </table></div>
</div>

<div class="panel">
  <h2>Transactions<?= count($txns) === 2000 ? ' (first 2,000 shown; narrow the dates or use CSV)' : '' ?></h2>
  <div class="table-wrap"><table id="txnTable">
    <thead><tr><th>Order</th><th>Date</th><th>Customer</th><th>Type</th><th>Status</th><th>Payment</th><th class="num">Total (RM)</th></tr></thead>
    <tbody>
    <?php if (!$txns): ?><tr><td colspan="7" class="muted">No transactions in this range.</td></tr><?php endif; ?>
    <?php foreach ($txns as $x): ?>
      <tr><td>#<?= (int)$x['OrderID'] ?></td><td><?= e($x['OrderDate']) ?></td><td><?= e($x['CustomerName']) ?></td>
          <td><?= e($x['OrderType']) ?></td><td><?= e($x['OrderStatus']) ?></td><td><?= e($x['PaymentMethod']) ?></td>
          <td class="num"><?= money($x['TotalAmount']) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
<?php adminFooter(['<script>
  document.getElementById("pdfBtn").addEventListener("click", function () {
    if (!window.jspdf) { alert("The PDF library could not load. Check your internet connection and try again."); return; }
    var doc = new window.jspdf.jsPDF({ orientation: "landscape" });
    doc.setFontSize(14);
    doc.text("Pasar Mini Peringgit Permai - Transaction report", 14, 14);
    doc.setFontSize(10);
    doc.text(' . json_encode($r['from'] . ' to ' . $r['to'] . ' | ' . ($status === 'all' ? 'all statuses' : $status) . ' | generated ' . date('Y-m-d H:i')) . ', 14, 21);
    doc.autoTable({ html: "#summaryTable", startY: 26, headStyles: { fillColor: [23, 53, 46] }, footStyles: { fillColor: [220, 225, 222], textColor: 20 } });
    doc.autoTable({ html: "#txnTable", startY: doc.lastAutoTable.finalY + 10, headStyles: { fillColor: [200, 73, 0] } });
    doc.save("transactions_' . e($r['from']) . '_to_' . e($r['to']) . '.pdf");
  });
</script>']);