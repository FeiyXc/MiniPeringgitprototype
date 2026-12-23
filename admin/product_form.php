<?php
// Create + edit a product, its price (cost + markup) and its stock level in one form.
require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/_layout.php';
requireRole(['admin']);

$id   = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$cats = dbAll($conn, "SELECT CategoryID, CategoryName FROM category ORDER BY CategoryName");
$errors = [];

$f = ['CategoryID' => '', 'ProductName' => '', 'CostPrice' => '', 'MarkupPercentage' => '25', 'Unit' => '',
      'Description' => '', 'ImageURL' => 'placeholder.png', 'IsAvailable' => 1, 'StockQuantity' => '0', 'LowStockThreshold' => '5'];

if ($id > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $row = dbOne($conn, "SELECT p.*, COALESCE(i.StockQuantity,0) AS StockQuantity, COALESCE(i.LowStockThreshold,5) AS LowStockThreshold
                         FROM product p LEFT JOIN inventory i ON i.ProductID = p.ProductID WHERE p.ProductID = ?", 'i', [$id]);
    if (!$row) { flash('error', 'That product no longer exists.'); header('Location: products.php'); exit; }
    $f = array_merge($f, $row);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf'] ?? null)) { $errors[] = 'Session expired. Please submit again.'; }

    foreach (['CategoryID','ProductName','CostPrice','MarkupPercentage','Unit','Description','ImageURL','StockQuantity','LowStockThreshold'] as $k) {
        $f[$k] = trim($_POST[$k] ?? '');
    }
    $f['IsAvailable'] = isset($_POST['IsAvailable']) ? 1 : 0;

    $catIds = array_map('intval', array_column($cats, 'CategoryID'));
    if (!in_array((int)$f['CategoryID'], $catIds, true))                           $errors[] = 'Choose a category.';
    if ($f['ProductName'] === '' || mb_strlen($f['ProductName']) > 100)            $errors[] = 'Product name is required (max 100 characters).';
    if (!is_numeric($f['CostPrice']) || $f['CostPrice'] < 0 || $f['CostPrice'] > 99999999) $errors[] = 'Cost price must be 0 or more.';
    if (!is_numeric($f['MarkupPercentage']) || $f['MarkupPercentage'] < 0 || $f['MarkupPercentage'] > 999) $errors[] = 'Markup must be between 0 and 999%.';
    if ($f['Unit'] === '' || mb_strlen($f['Unit']) > 20)                           $errors[] = 'Unit is required (e.g. kg, pack, bundle).';
    if ($f['ImageURL'] !== '' && (!preg_match('#^[A-Za-z0-9_./-]{1,255}$#', $f['ImageURL']) || strpos($f['ImageURL'], '..') !== false || $f['ImageURL'][0] === '/'))
                                                                                   $errors[] = 'Image path may only use letters, numbers, dots, dashes and folders, for example images/products/tomato.svg.';
    if (!is_numeric($f['StockQuantity']) || $f['StockQuantity'] < 0)               $errors[] = 'Stock must be 0 or more.';
    if (!is_numeric($f['LowStockThreshold']) || $f['LowStockThreshold'] < 0)       $errors[] = 'Low-stock alert must be 0 or more.';

    if (!$errors) {
        $cost   = round((float)$f['CostPrice'], 2);
        $markup = round((float)$f['MarkupPercentage'], 2);
        $sell   = round($cost * (1 + $markup / 100), 2);          // price is always calculated on the server
        $catId  = (int)$f['CategoryID'];
        $adminId = (int)$_SESSION['user_id'];
        $img    = $f['ImageURL'] === '' ? 'placeholder.png' : $f['ImageURL'];   // validated above: no '..', no leading slash
        $desc   = $f['Description'] === '' ? null : $f['Description'];
        $stock  = (float)$f['StockQuantity'];
        $thr    = (float)$f['LowStockThreshold'];
        $avail  = (int)$f['IsAvailable'];
        $name   = $f['ProductName'];
        $unit   = $f['Unit'];

        try {
            $conn->begin_transaction();
            if ($id > 0) {
                $st = $conn->prepare("UPDATE product SET CategoryID=?, ProductName=?, CostPrice=?, MarkupPercentage=?, SellingPrice=?,
                                      Unit=?, Description=?, ImageURL=?, IsAvailable=? WHERE ProductID=?");
                $st->bind_param('isdddsssii', $catId, $name, $cost, $markup, $sell, $unit, $desc, $img, $avail, $id);
                $st->execute();
            } else {
                $st = $conn->prepare("INSERT INTO product (CategoryID, AdminID, ProductName, CostPrice, MarkupPercentage, SellingPrice,
                                      Unit, Description, ImageURL, IsAvailable) VALUES (?,?,?,?,?,?,?,?,?,?)");
                $st->bind_param('iisdddsssi', $catId, $adminId, $name, $cost, $markup, $sell, $unit, $desc, $img, $avail);
                $st->execute();
                $id = $conn->insert_id;
            }
            $inv = $conn->prepare("INSERT INTO inventory (ProductID, StockQuantity, LowStockThreshold) VALUES (?,?,?)
                                   ON DUPLICATE KEY UPDATE StockQuantity = VALUES(StockQuantity), LowStockThreshold = VALUES(LowStockThreshold)");
            $inv->bind_param('idd', $id, $stock, $thr);
            $inv->execute();
            $conn->commit();
            flash('success', 'Product saved. Selling price is RM ' . money($sell) . '.');
            header('Location: products.php'); exit;
        } catch (mysqli_sql_exception $ex) {
            $conn->rollback();
            error_log('product_form.php: ' . $ex->getMessage());
            $errors[] = 'Could not save the product. Please try again.';
        }
    }
}

adminHeader($id > 0 ? 'Edit product' : 'Add product', 'products');
?>
<form class="form-card" method="POST" action="product_form.php<?= $id > 0 ? '?id=' . $id : '' ?>" novalidate>
  <?php if ($errors): ?>
    <div class="flash error"><ul style="padding-left:18px"><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
  <?php endif; ?>
  <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
  <input type="hidden" name="id" value="<?= (int)$id ?>">
  <div class="form-grid">
    <div class="full"><label for="ProductName">Product name</label>
      <input id="ProductName" name="ProductName" maxlength="100" required value="<?= e((string)$f['ProductName']) ?>"></div>

    <div><label for="CategoryID">Category</label>
      <select id="CategoryID" name="CategoryID" required>
        <option value="">Choose…</option>
        <?php foreach ($cats as $c): ?>
          <option value="<?= (int)$c['CategoryID'] ?>" <?= (int)$f['CategoryID'] === (int)$c['CategoryID'] ? 'selected' : '' ?>><?= e($c['CategoryName']) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div><label for="Unit">Unit</label>
      <input id="Unit" name="Unit" maxlength="20" placeholder="kg, pack, bundle" required value="<?= e((string)$f['Unit']) ?>"></div>

    <div><label for="CostPrice">Cost price (RM)</label>
      <input id="CostPrice" name="CostPrice" type="number" step="0.01" min="0" required value="<?= e((string)$f['CostPrice']) ?>"></div>
    <div><label for="MarkupPercentage">Markup (%)</label>
      <input id="MarkupPercentage" name="MarkupPercentage" type="number" step="0.01" min="0" max="999" required value="<?= e((string)$f['MarkupPercentage']) ?>"></div>

    <div class="full price-preview">Selling price shown to customers: <strong>RM <span id="preview">0.00</span></strong>
      <div class="hint">Cost × (1 + markup ÷ 100). The server recalculates this when you save.</div></div>

    <div><label for="StockQuantity">Stock on hand</label>
      <input id="StockQuantity" name="StockQuantity" type="number" step="0.001" min="0" required value="<?= e((string)$f['StockQuantity']) ?>"></div>
    <div><label for="LowStockThreshold">Low-stock alert at</label>
      <input id="LowStockThreshold" name="LowStockThreshold" type="number" step="0.001" min="0" required value="<?= e((string)$f['LowStockThreshold']) ?>"></div>

    <div class="full"><label for="ImageURL">Image path</label>
      <input id="ImageURL" name="ImageURL" maxlength="255" value="<?= e((string)$f['ImageURL']) ?>">
      <div class="hint">Path of the picture shown in the shop, for example images/products/tomato.svg. Copy the picture into that folder first.</div>
      <?php if (preg_match('#^images/products/[A-Za-z0-9_./-]+$#', (string)$f['ImageURL'])): ?>
        <img src="../<?= e($f['ImageURL']) ?>" alt="Current product picture" style="margin-top:8px;width:160px;height:120px;object-fit:cover;border-radius:6px;border:1px solid var(--line)">
      <?php endif; ?></div>

    <div class="full"><label for="Description">Description (optional)</label>
      <textarea id="Description" name="Description" rows="3"><?= e((string)($f['Description'] ?? '')) ?></textarea></div>

    <div class="full"><label><input type="checkbox" name="IsAvailable" value="1" style="width:auto" <?= $f['IsAvailable'] ? 'checked' : '' ?>>
      On sale (visible on the storefront)</label></div>
  </div>
  <div class="toolbar" style="margin:20px 0 0">
    <button class="btn primary" type="submit">Save product</button>
    <a class="btn" href="products.php">Cancel</a>
  </div>
</form>
<?php adminFooter(['<script>
  (function(){
    var c=document.getElementById("CostPrice"), m=document.getElementById("MarkupPercentage"), p=document.getElementById("preview");
    function upd(){ var v=(parseFloat(c.value)||0)*(1+(parseFloat(m.value)||0)/100); p.textContent=v.toFixed(2); }
    c.addEventListener("input",upd); m.addEventListener("input",upd); upd();
  })();
</script>']);
