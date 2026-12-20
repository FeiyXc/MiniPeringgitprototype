<?php
// checkout.php - dummy checkout for a Registered Member.
//
// The cart lives in the browser (localStorage key "pmpp_cart", written by index.html).
// This page shows it, then POSTs only {productId: qty}. The SERVER re-reads every price
// from the database, so a tampered cart can never change what is charged.
require_once __DIR__ . '/member_guard.php';
require_once __DIR__ . '/member_layout.php';
$customerId = requireMember();

const MAX_LINES = 50;
const MAX_QTY   = 99;
const PAY_METHODS = ['Credit Card', 'Online Banking', 'E-Wallet'];
const ORDER_TYPES = ['Self-Pickup', 'Delivery'];

/** Problem the customer can fix (shown as-is). Anything else becomes a generic message. */
class OrderProblem extends RuntimeException {}

/** '{"3":2,"7":1}' -> [3 => 2, 7 => 1], with ids/quantities forced to safe integers. */
function parseCart(string $json): array {
    $raw = json_decode($json, true);
    if (!is_array($raw)) return [];
    $cart = [];
    foreach ($raw as $id => $qty) {
        if (!is_numeric($id) || !is_numeric($qty)) continue;
        $id = (int)$id; $qty = (int)$qty;
        if ($id < 1 || $qty < 1) continue;
        $cart[$id] = min($qty, MAX_QTY);
        if (count($cart) >= MAX_LINES) break;
    }
    return $cart;
}

$errors = [];
$type = 'Self-Pickup';
$address = '';
$method = 'Credit Card';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf'] ?? null)) {
        $errors[] = 'Session expired. Please try again.';
    }

    $cart    = parseCart($_POST['cart'] ?? '');
    $type    = $_POST['order_type'] ?? '';
    $address = trim($_POST['address'] ?? '');
    $method  = $_POST['method'] ?? '';
    $card    = preg_replace('/[\s-]+/', '', $_POST['card'] ?? '');

    if (!$cart)                                   $errors[] = 'Your cart is empty. Add items in the shop first.';
    if (!in_array($type, ORDER_TYPES, true))      $errors[] = 'Choose Self-Pickup or Delivery.';
    if (!in_array($method, PAY_METHODS, true))    $errors[] = 'Choose a payment method.';
    if ($type === 'Delivery' && (strlen($address) < 5 || strlen($address) > 255)) {
        $errors[] = 'Enter a delivery address (5-255 characters).';
    }
    // Dummy payment: checked for shape only, never stored.
    if ($method === 'Credit Card' && !preg_match('/^\d{16}$/', $card)) {
        $errors[] = 'Dummy card number must be 16 digits.';
    }

    $lines = [];
    $totalCents = 0;
    if (!$errors) {
        $ids = array_keys($cart);
        $ph  = implode(',', array_fill(0, count($ids), '?'));
        $rows = memAll($conn,
            "SELECT ProductID, ProductName, SellingPrice FROM product
             WHERE IsAvailable = 1 AND ProductID IN ($ph)", str_repeat('i', count($ids)), $ids);
        $byId = [];
        foreach ($rows as $r) $byId[(int)$r['ProductID']] = $r;

        if (array_diff($ids, array_keys($byId))) {
            $errors[] = 'Some items in your cart are no longer available. Please review your cart in the shop.';
        } else {
            foreach ($cart as $id => $qty) {
                $unit = toCents($byId[$id]['SellingPrice']);
                $sub  = $unit * $qty;
                $lines[] = ['id' => $id, 'name' => $byId[$id]['ProductName'], 'qty' => $qty, 'unit' => $unit, 'sub' => $sub];
                $totalCents += $sub;
            }
        }
    }

    if (!$errors) {
        $orderId = 0;
        try {
            $conn->begin_transaction();

            $status   = ($type === 'Delivery') ? 'Pending Delivery' : 'Pending Pickup';
            $addrVal  = ($type === 'Delivery') ? $address : null;
            $totalStr = number_format($totalCents / 100, 2, '.', '');

            $st = $conn->prepare("INSERT INTO customerorder (CustomerID, OrderType, DeliveryAddress, OrderStatus, TotalAmount)
                                  VALUES (?, ?, ?, ?, ?)");
            $st->bind_param('issss', $customerId, $type, $addrVal, $status, $totalStr);
            $st->execute();
            $orderId = (int)$conn->insert_id;
            $st->close();

            $itemSt  = $conn->prepare("INSERT INTO orderitem (OrderID, ProductID, Quantity, UnitPrice, Subtotal) VALUES (?, ?, ?, ?, ?)");
            $stockSel = $conn->prepare("SELECT StockQuantity FROM inventory WHERE ProductID = ? FOR UPDATE");
            $stockUpd = $conn->prepare("UPDATE inventory SET StockQuantity = StockQuantity - ? WHERE ProductID = ?");

            foreach ($lines as $l) {
                $pid = $l['id']; $qty = $l['qty'];

                // Lock the stock row, refuse to oversell, then deduct (admin low-stock list reads this).
                $stockSel->bind_param('i', $pid);
                $stockSel->execute();
                $inv = $stockSel->get_result()->fetch_assoc();
                if ($inv !== null) {
                    if ((float)$inv['StockQuantity'] < $qty) {
                        throw new OrderProblem($l['name'] . ' only has ' . qtyFmt($inv['StockQuantity']) . ' left in stock.');
                    }
                    $stockUpd->bind_param('ii', $qty, $pid);
                    $stockUpd->execute();
                }

                $unitStr = number_format($l['unit'] / 100, 2, '.', '');
                $subStr  = number_format($l['sub']  / 100, 2, '.', '');
                $itemSt->bind_param('iiiss', $orderId, $pid, $qty, $unitStr, $subStr);
                $itemSt->execute();
            }

            $ref = 'PMP-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            $pay = $conn->prepare("INSERT INTO payment (OrderID, PaymentMethod, PaymentAmount, PaymentStatus, PaymentReference)
                                   VALUES (?, ?, ?, 'Paid', ?)");
            $pay->bind_param('isss', $orderId, $method, $totalStr, $ref);
            $pay->execute();

            $conn->commit();
        } catch (OrderProblem $e) {
            $conn->rollback();
            $errors[] = $e->getMessage();
        } catch (Throwable $e) {
            $conn->rollback();
            error_log('checkout.php: ' . $e->getMessage());
            $errors[] = 'Payment failed. Nothing was charged. Please try again.';
        }

        if (!$errors) {
            // Member 2's email-on-payment hook: rename to match their function.
            if (function_exists('sendPaymentEmail')) {
                try { sendPaymentEmail($orderId); } catch (Throwable $e) { error_log('email: ' . $e->getMessage()); }
            }
            header('Location: receipt.php?id=' . $orderId . '&new=1');   // redirect = no double-submit on refresh
            exit;
        }
    }
}

memberHeader('Checkout', 'shop');
?>
<h1>Checkout</h1>

<?php if ($errors): ?>
  <div class="flash error"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<div class="card">
  <h2 style="margin-top:0">Your items</h2>
  <div id="notice" class="flash error" style="display:none"></div>
  <div class="table-wrap"><table>
    <thead><tr><th>Item</th><th class="num">Price (RM)</th><th class="num">Qty</th><th class="num">Subtotal (RM)</th></tr></thead>
    <tbody id="lines"><tr><td colspan="4" class="muted">Loading...</td></tr></tbody>
    <tfoot><tr><th colspan="3" class="num">Total (RM)</th><th class="num" id="total">0.00</th></tr></tfoot>
  </table></div>
  <p class="hint">Prices are confirmed again on the server when you pay.</p>
</div>

<form class="card" method="POST" action="checkout.php" id="payForm" novalidate>
  <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
  <input type="hidden" name="cart" id="cartField" value="">

  <label>Order type</label>
  <div class="radio-row">
    <?php foreach (ORDER_TYPES as $t): ?>
      <label><input type="radio" name="order_type" value="<?= e($t) ?>" <?= $type === $t ? 'checked' : '' ?>><?= e($t) ?></label>
    <?php endforeach; ?>
  </div>

  <div id="addrRow" style="display:none">
    <label for="address">Delivery address</label>
    <textarea id="address" name="address" rows="2" maxlength="255"><?= e($address) ?></textarea>
  </div>

  <label for="method">Payment method (dummy)</label>
  <select id="method" name="method">
    <?php foreach (PAY_METHODS as $m): ?>
      <option <?= $method === $m ? 'selected' : '' ?>><?= e($m) ?></option>
    <?php endforeach; ?>
  </select>

  <div id="cardRow">
    <label for="card">Dummy card number</label>
    <input id="card" name="card" inputmode="numeric" maxlength="19" placeholder="1111 2222 3333 4444" autocomplete="off">
    <div class="hint">Demo only: any 16 digits. Nothing is stored or charged.</div>
  </div>

  <button class="btn" type="submit" id="payBtn" disabled>Pay now</button>
  <a class="btn alt" href="index.html">Back to shop</a>
</form>

<script>
(function () {
  const CART_KEY = 'pmpp_cart';          // same key as index.html
  const money = n => Number(n).toFixed(2);
  const linesEl = document.getElementById('lines');
  const totalEl = document.getElementById('total');
  const noticeEl = document.getElementById('notice');
  const payBtn = document.getElementById('payBtn');
  const cartField = document.getElementById('cartField');

  function readCart() {
    try { return JSON.parse(localStorage.getItem(CART_KEY)) || {}; } catch (e) { return {}; }
  }
  function cell(text, cls) {
    const td = document.createElement('td');
    if (cls) td.className = cls;
    td.textContent = text;
    return td;
  }

  async function render() {
    const cart = readCart();
    const ids = Object.keys(cart);
    linesEl.textContent = '';
    if (!ids.length) {
      const tr = document.createElement('tr');
      const td = cell('Your cart is empty.', 'muted'); td.colSpan = 4;
      tr.appendChild(td); linesEl.appendChild(tr);
      return;
    }
    // Use live prices from the database, not whatever was saved in the browser.
    let live = {};
    try {
      const res = await fetch('get_products.php');
      if (!res.ok) throw new Error('HTTP ' + res.status);
      (await res.json()).forEach(p => { live[String(p.id)] = p; });
    } catch (err) {
      noticeEl.textContent = 'Could not load live prices. Please refresh the page.';
      noticeEl.style.display = '';
      return;
    }

    let total = 0, payload = {}, dropped = [];
    ids.forEach(id => {
      const p = live[id], qty = parseInt(cart[id].qty, 10);
      if (!p || !(qty > 0)) { dropped.push(cart[id].name || ('#' + id)); return; }
      const sub = Number(p.price) * qty;
      total += sub;
      payload[id] = qty;
      const tr = document.createElement('tr');
      tr.append(cell(p.name), cell(money(p.price), 'num'), cell(qty, 'num'), cell(money(sub), 'num'));
      linesEl.appendChild(tr);
    });
    if (dropped.length) {
      noticeEl.textContent = 'No longer available and removed: ' + dropped.join(', ');
      noticeEl.style.display = '';
    }
    totalEl.textContent = money(total);
    cartField.value = JSON.stringify(payload);
    payBtn.disabled = Object.keys(payload).length === 0;
  }

  // Show/hide address + card inputs.
  const addrRow = document.getElementById('addrRow');
  const cardRow = document.getElementById('cardRow');
  const methodSel = document.getElementById('method');
  function syncFields() {
    addrRow.style.display = document.querySelector('input[name=order_type]:checked').value === 'Delivery' ? '' : 'none';
    cardRow.style.display = methodSel.value === 'Credit Card' ? '' : 'none';
  }
  document.querySelectorAll('input[name=order_type]').forEach(r => r.addEventListener('change', syncFields));
  methodSel.addEventListener('change', syncFields);
  syncFields();

  document.getElementById('payForm').addEventListener('submit', function (e) {
    const msgs = [];
    if (document.querySelector('input[name=order_type]:checked').value === 'Delivery' &&
        document.getElementById('address').value.trim().length < 5) msgs.push('Enter a delivery address.');
    if (methodSel.value === 'Credit Card' &&
        !/^\d{16}$/.test(document.getElementById('card').value.replace(/[\s-]+/g, ''))) msgs.push('Card number must be 16 digits (dummy).');
    if (msgs.length) { e.preventDefault(); alert(msgs.join('\n')); return; }
    payBtn.disabled = true;               // stop double-clicks
    payBtn.textContent = 'Processing...';
  });

  render();
})();
</script>
<?php memberFooter();
