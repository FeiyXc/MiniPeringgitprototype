<?php
require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/_layout.php';
requireRole(['admin']);

// ---- POST actions: delete / toggle availability (CSRF-protected) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf'] ?? null)) {
        flash('error', 'Session expired. Please try again.');
        header('Location: products.php'); exit;
    }
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'delete' && $id > 0) {
            $st = $conn->prepare("DELETE FROM product WHERE ProductID = ?");
            $st->bind_param('i', $id);
            $st->execute();
            flash('success', 'Product deleted.');
        } elseif ($action === 'toggle' && $id > 0) {
            $st = $conn->prepare("UPDATE product SET IsAvailable = 1 - IsAvailable WHERE ProductID = ?");
            $st->bind_param('i', $id);
            $st->execute();
            flash('success', 'Availability updated.');
        }
    } catch (mysqli_sql_exception $ex) {
        // Foreign key from orderitem: product already sold, keep history intact
        if ((int)$ex->getCode() === 1451) {
            flash('error', 'This product appears in past orders, so it cannot be deleted. Mark it unavailable instead.');
        } else {
            error_log('products.php: ' . $ex->getMessage());
            flash('error', 'Could not complete that action. Please try again.');
        }
    }
    header('Location: products.php'); exit;
}

// ---- List with search + category filter ----
$q   = trim($_GET['q'] ?? '');
$cat = (int)($_GET['cat'] ?? 0);
$sql = "SELECT p.ProductID, p.ProductName, c.CategoryName, p.CostPrice, p.MarkupPercentage, p.SellingPrice,
               p.Unit, p.IsAvailable, i.StockQuantity, i.LowStockThreshold
        FROM product p
        JOIN category c ON c.CategoryID = p.CategoryID
        LEFT JOIN inventory i ON i.ProductID = p.ProductID
        WHERE (? = '' OR p.ProductName LIKE CONCAT('%', ?, '%')) AND (? = 0 OR p.CategoryID = ?)
        ORDER BY c.CategoryName, p.ProductName";
$rows = dbAll($conn, $sql, 'ssii', [$q, $q, $cat, $cat]);
$cats = dbAll($conn, "SELECT CategoryID, CategoryName FROM category ORDER BY CategoryName");

adminHeader('Products & prices', 'products');
?>
<form class="toolbar" method="GET" action="products.php">
  <input class="grow" type="search" name="q" value="<?= e($q) ?>" placeholder="Search product name" aria-label="Search product name">
  <select name="cat" aria-label="Category" style="width:auto">
    <option value="0">All categories</option>
    <?php foreach ($cats as $c): ?>
      <option value="<?= (int)$c['CategoryID'] ?>" <?= $cat === (int)$c['CategoryID'] ? 'selected' : '' ?>><?= e($c['CategoryName']) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn" type="submit">Filter</button>
  <a class="btn primary" href="product_form.php">Add product</a>
</form>

<div class="panel"><div class="table-wrap"><table>
  <thead><tr>
    <th>Name</th><th>Category</th><th class="num">Cost (RM)</th><th class="num">Markup %</th>
    <th class="num">Price (RM)</th><th class="num">Stock</th><th>Status</th><th>Actions</th>
  </tr></thead>
  <tbody>
  <?php if (!$rows): ?>
    <tr><td colspan="8" class="muted">No products match. Use “Add product” to create the first one.</td></tr>
  <?php endif; ?>
  <?php foreach ($rows as $r):
      $low = $r['StockQuantity'] !== null && (float)$r['StockQuantity'] <= (float)$r['LowStockThreshold']; ?>
    <tr>
      <td><?= e($r['ProductName']) ?></td>
      <td><?= e($r['CategoryName']) ?></td>
      <td class="num"><?= money($r['CostPrice']) ?></td>
      <td class="num"><?= money($r['MarkupPercentage']) ?></td>
      <td class="num"><strong><?= money($r['SellingPrice']) ?></strong> / <?= e($r['Unit']) ?></td>
      <td class="num"><?= $r['StockQuantity'] === null ? '–' : e(rtrim(rtrim(number_format((float)$r['StockQuantity'], 3), '0'), '.')) ?>
        <?php if ($low): ?><span class="tag low">Low</span><?php endif; ?></td>
      <td><span class="tag <?= $r['IsAvailable'] ? 'ok' : 'off' ?>"><?= $r['IsAvailable'] ? 'On sale' : 'Hidden' ?></span></td>
      <td><div class="row-actions">
        <a class="btn small" href="product_form.php?id=<?= (int)$r['ProductID'] ?>">Edit</a>
        <form method="POST" action="products.php">
          <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
          <input type="hidden" name="id" value="<?= (int)$r['ProductID'] ?>">
          <button class="btn small" name="action" value="toggle" type="submit"><?= $r['IsAvailable'] ? 'Hide' : 'Show' ?></button>
        </form>
        <form method="POST" action="products.php" onsubmit="return confirm('Delete this product? This cannot be undone.');">
          <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
          <input type="hidden" name="id" value="<?= (int)$r['ProductID'] ?>">
          <button class="btn small danger" name="action" value="delete" type="submit">Delete</button>
        </form>
      </div></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div></div>
<?php adminFooter();
