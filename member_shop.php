<?php
// member_shop.php - browse by category, search, add to cart (inside the member dashboard).
// Uses the same cart as the public storefront (localStorage "pmpp_cart") and get_products.php.
require_once __DIR__ . '/member_guard.php';
require_once __DIR__ . '/member_layout.php';
requireMember();

memberHeader('Shop & cart', 'shop');
?>
<h1>Shop & cart</h1>
<div class="shop">
  <section aria-label="Products">
    <div class="shop-bar"><input type="search" id="search" placeholder="Search products..." aria-label="Search products"></div>
    <div class="chips" id="chips" role="group" aria-label="Categories"><button type="button" class="on" data-category="all">All</button></div>
    <div class="products" id="grid" aria-live="polite"><p class="empty-msg">Loading products...</p></div>
  </section>

  <aside class="card cart-panel" aria-label="Your cart">
    <h2>Your cart</h2>
    <div id="cartItems"><p class="muted">Your cart is empty.</p></div>
    <div class="cart-total"><span>Total</span><span>RM <span id="cartTotal">0.00</span></span></div>
    <a class="btn" id="checkoutBtn" href="checkout.php" style="width:100%;justify-content:center" aria-disabled="true">Checkout</a>
    <p class="hint">Prices are confirmed again on the server when you pay.</p>
  </aside>
</div>
<?php memberFooter(['<script>
(function () {
  var API = "get_products.php", CART_KEY = "pmpp_cart";
  var products = [], category = "all", term = "", cart = load();
  var $ = function (id) { return document.getElementById(id); };
  var money = function (n) { return Number(n).toFixed(2); };

  function load() { try { return JSON.parse(localStorage.getItem(CART_KEY)) || {}; } catch (e) { return {}; } }
  function save() {
    try { localStorage.setItem(CART_KEY, JSON.stringify(cart)); } catch (e) {}
    window.dispatchEvent(new Event("cart:changed"));
  }
  function el(tag, cls, text) { var n = document.createElement(tag); if (cls) n.className = cls; if (text !== undefined) n.textContent = text; return n; }

  async function init() {
    try {
      var res = await fetch(API);
      if (!res.ok) throw new Error("HTTP " + res.status);
      products = (await res.json()).map(function (p) {
        return { id: String(p.id), name: p.name, price: Number(p.price), unit: p.unit || "", image: p.image || "", category: p.category_name || "Other" };
      });
    } catch (err) {
      $("grid").textContent = "";
      $("grid").appendChild(el("p", "empty-msg", "Could not load products. Please refresh the page."));
      return;
    }
    Array.from(new Set(products.map(function (p) { return p.category; }))).forEach(function (name) {
      var b = el("button", "", name); b.type = "button"; b.dataset.category = name; $("chips").appendChild(b);
    });
    renderProducts(); renderCart();
  }

  function renderProducts() {
    var list = products.filter(function (p) {
      return (category === "all" || p.category === category) && p.name.toLowerCase().indexOf(term) !== -1;
    });
    var grid = $("grid"); grid.textContent = "";
    if (!list.length) { grid.appendChild(el("p", "empty-msg", "No products found.")); return; }
    list.forEach(function (p) {
      var card = el("article", "product"), img = el("div", "img", p.name.charAt(0).toUpperCase());
      if (p.image && p.image !== "placeholder.png") {
        var i = el("img"); i.src = p.image; i.alt = p.name;
        i.onerror = function () { i.remove(); };
        img.textContent = ""; img.appendChild(i);
      }
      var btn = el("button", "btn", "Add to cart"); btn.type = "button"; btn.dataset.id = p.id;
      card.append(img, el("h3", "", p.name), el("p", "price", "RM " + money(p.price) + (p.unit ? " / " + p.unit : "")), btn);
      grid.appendChild(card);
    });
  }

  function renderCart() {
    var items = Object.keys(cart).map(function (k) { return cart[k]; }), box = $("cartItems"), total = 0;
    box.textContent = "";
    if (!items.length) box.appendChild(el("p", "muted", "Your cart is empty."));
    items.forEach(function (it) {
      total += it.price * it.qty;
      var row = el("div", "cart-row"), info = el("div", "info", it.name + " (RM " + money(it.price * it.qty) + ")"), ctl = el("div", "controls");
      var minus = el("button", "", "-"), plus = el("button", "", "+");
      minus.type = plus.type = "button"; minus.dataset.act = "dec"; plus.dataset.act = "inc"; minus.dataset.id = plus.dataset.id = it.id;
      minus.setAttribute("aria-label", "Remove one " + it.name); plus.setAttribute("aria-label", "Add one " + it.name);
      ctl.append(minus, el("span", "", String(it.qty)), plus); row.append(info, ctl); box.appendChild(row);
    });
    $("cartTotal").textContent = money(total);
    var empty = items.length === 0, b = $("checkoutBtn");
    b.setAttribute("aria-disabled", empty); b.style.opacity = empty ? ".5" : ""; b.style.pointerEvents = empty ? "none" : "";
  }

  function change(id, d) {
    if (!cart[id]) return;
    cart[id].qty += d;
    if (cart[id].qty <= 0) delete cart[id];
    save(); renderCart();
  }

  $("grid").addEventListener("click", function (e) {
    var b = e.target.closest("button[data-id]"); if (!b) return;
    var p = products.find(function (x) { return x.id === b.dataset.id; }); if (!p) return;
    if (cart[p.id]) cart[p.id].qty += 1; else cart[p.id] = { id: p.id, name: p.name, price: p.price, qty: 1 };
    save(); renderCart();
  });
  $("cartItems").addEventListener("click", function (e) {
    var b = e.target.closest("button[data-act]"); if (b) change(b.dataset.id, b.dataset.act === "inc" ? 1 : -1);
  });
  $("chips").addEventListener("click", function (e) {
    var b = e.target.closest("button"); if (!b) return;
    category = b.dataset.category;
    $("chips").querySelectorAll("button").forEach(function (x) { x.classList.toggle("on", x === b); });
    renderProducts();
  });
  $("search").addEventListener("input", function () { term = this.value.trim().toLowerCase(); renderProducts(); });
  init();
})();
</script>']);
