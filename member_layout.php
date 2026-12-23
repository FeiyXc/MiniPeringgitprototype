<?php
// member_layout.php - sidebar + top bar for every Registered Member page.
// Unified with the admin layout (_layout.php + member.css).

function memIcon(string $name): string {
    static $p = [
        'dashboard' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'shop'      => '<path d="M3 4h2l2.4 11h11l2-8H6.2"/><circle cx="9" cy="19.5" r="1.4"/><circle cx="17" cy="19.5" r="1.4"/>',
        'history'   => '<path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/>',
        'profile'   => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>',
        'store'     => '<path d="M3 9l1.5-5h15L21 9M3 9h18M3 9v11h18V9"/><path d="M9 20v-6h6v6"/>',
        'logout'    => '<path d="M9 4H5v16h4M16 8l4 4-4 4M20 12H9"/>',
        'menu'      => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'revenue'   => '<circle cx="12" cy="12" r="9"/><path d="M14.5 9c-.5-1-1.4-1.5-2.5-1.5-1.5 0-2.5.8-2.5 2s1 1.6 2.5 2 2.5.8 2.5 2-1 2-2.5 2c-1.2 0-2.1-.5-2.6-1.5M12 6v1.5M12 16.5V18"/>',
        'orders'    => '<path d="M5 8h14l-1 12H6z"/><path d="M9 8V6a3 3 0 016 0v2"/>',
        'clock'     => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    ];
    return '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' . ($p[$name] ?? '') . '</svg>';
}

function memberHeader(string $title, string $active = '', array $extraHead = [], bool $showNav = true): void {
    $name    = $_SESSION['member_name'] ?? 'Member';
    $initial = mb_strtoupper(mb_substr($name, 0, 1));
    $groups  = [
        'Overview' => ['dashboard' => ['member_dashboard.php', 'Dashboard',      'dashboard']],
        'Shop'     => ['shop'      => ['member_shop.php',      'Shop & cart',    'shop']],
        'Account'  => ['history'   => ['history.php',          'My transactions', 'history'],
                       'profile'   => ['profile.php',          'Edit profile',   'profile']],
    ];
    ?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title) ?> | Pasar Mini Peringgit Permai</title>
  <link rel="stylesheet" href="member.css">
  <?php foreach ($extraHead as $h) echo $h, "\n"; ?>
</head>
<body>
<?php if ($showNav): ?>
<aside class="sidebar no-print" id="sidebar" aria-label="Member menu">
  <div class="brand">
    <div class="brand-mark" aria-hidden="true">PM</div>
    <div class="brand-name">Pasar Mini<small>Peringgit Permai</small></div>
  </div>
  <div class="profile">
    <div class="avatar" aria-hidden="true"><?= e($initial) ?></div>
    <div class="who"><small>Welcome back</small><b><?= e($name) ?></b></div>
  </div>
  <nav>
    <?php foreach ($groups as $label => $items): ?>
      <div class="nav-label"><?= e($label) ?></div>
      <?php foreach ($items as $key => [$href, $text, $ico]): ?>
        <a href="<?= e($href) ?>" class="<?= $key === $active ? 'on' : '' ?>"<?= $key === $active ? ' aria-current="page"' : '' ?>><?= memIcon($ico) ?><?= e($text) ?><?php if ($key === 'shop'): ?><span class="nav-badge" data-cart-count hidden>0</span><?php endif; ?></a>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </nav>
  <div class="side-foot">
    <a href="index.html"><?= memIcon('store') ?>Public storefront</a>
    <a href="member_logout.php"><?= memIcon('logout') ?>Log out</a>
  </div>
</aside>
<div class="scrim no-print" id="scrim"></div>
<?php endif; ?>
<div class="main">
  <header class="topbar no-print">
    <?php if ($showNav): ?>
      <button class="menu-btn" id="menuBtn" aria-label="Open menu" aria-controls="sidebar" aria-expanded="false"><?= memIcon('menu') ?></button>
    <?php endif; ?>
    <div class="titles">
      <div class="crumb">Member / <?= e($title) ?></div>
      <h1><?= e($title) ?></h1>
    </div>
    <div class="today"><?= e(date('D, j M Y')) ?></div>
  </header>
  <main class="content">
<?php
}

function memberFooter(array $scripts = [], bool $hasNav = true): void { ?>
  </main>
</div>
<?php if ($hasNav): ?>
<script>
  (function () {
    var sb = document.getElementById('sidebar'), sc = document.getElementById('scrim'), bt = document.getElementById('menuBtn');
    function set(open) {
      if (!sb || !sc || !bt) return;
      sb.classList.toggle('open', open); sc.classList.toggle('show', open);
      bt.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    if (bt) bt.addEventListener('click', function () { set(!sb.classList.contains('open')); });
    if (sc) sc.addEventListener('click', function () { set(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') set(false); });

    function cartCount() {
      try { var c = JSON.parse(localStorage.getItem('pmpp_cart')) || {};
            return Object.keys(c).reduce(function (a, k) { return a + (parseInt(c[k].qty, 10) || 0); }, 0); }
      catch (e) { return 0; }
    }
    function paintCart() {
      var n = cartCount();
      document.querySelectorAll('[data-cart-count]').forEach(function (el) { el.textContent = n; el.hidden = !n; });
      document.querySelectorAll('[data-cart-tile]').forEach(function (el) { el.textContent = n; });
    }
    window.addEventListener('storage', paintCart);
    window.addEventListener('cart:changed', paintCart);
    paintCart();
  })();
</script>
<?php endif; ?>
<?php foreach ($scripts as $s) echo $s, "\n"; ?>
</body>
</html>
<?php }
