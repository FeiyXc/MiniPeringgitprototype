<?php
// Page frame: sidebar + top bar. Call adminHeader() then adminFooter().

/** Small inline SVG icons (no icon font or image files needed). */
function icon(string $name): string {
    static $paths = [
        'dashboard' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'products'  => '<path d="M21 8l-9-5-9 5v8l9 5 9-5z"/><path d="M3 8l9 5 9-5M12 13v8"/>',
        'members'   => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"/><path d="M16 4.5a3.5 3.5 0 010 7M18 14.3c2.2.7 3.5 2.6 3.5 5.7"/>',
        'reports'   => '<path d="M6 3h8l4 4v14H6z"/><path d="M14 3v4h4M9 13h6M9 17h6"/>',
        'store'     => '<path d="M3 9l1.5-5h15L21 9M3 9h18M3 9v11h18V9"/><path d="M9 20v-6h6v6"/>',
        'mail'      => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
        'logout'    => '<path d="M9 4H5v16h4M16 8l4 4-4 4M20 12H9"/>',
        'menu'      => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'revenue'   => '<circle cx="12" cy="12" r="9"/><path d="M14.5 9c-.5-1-1.4-1.5-2.5-1.5-1.5 0-2.5.8-2.5 2s1 1.6 2.5 2 2.5.8 2.5 2-1 2-2.5 2c-1.2 0-2.1-.5-2.6-1.5M12 6v1.5M12 16.5V18"/>',
        'orders'    => '<path d="M5 8h14l-1 12H6z"/><path d="M9 8V6a3 3 0 016 0v2"/>',
        'average'   => '<path d="M5 20V10M12 20V4M19 20v-7"/>',
        'alert'     => '<path d="M12 3l10 17H2z"/><path d="M12 10v5M12 17.5v.5"/>',
        'cancel'    => '<circle cx="12" cy="12" r="9"/><path d="M9 9l6 6M15 9l-6 6"/>',
    ];
    return '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' . ($paths[$name] ?? '') . '</svg>';
}

function adminHeader(string $title, string $active, array $extraHead = []): void {
    $groups = [
        'Overview' => ['dashboard' => ['index.php',    'Dashboard',          'dashboard']],
        'Manage'   => ['products'  => ['products.php', 'Products & prices', 'products'],
                       'members'   => ['members.php',  'Registered members', 'members'],
                       'email'     => ['test_email.php', 'Email test',       'mail']],
        'Insights' => ['reports'   => ['reports.php',  'Transaction reports', 'reports']],
    ];
    $name  = $_SESSION['admin_name'] ?? 'Admin';
    $initial = mb_strtoupper(mb_substr($name, 0, 1));
    $flash = takeFlash();
    ?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title) ?> | Pasar Mini Admin</title>
  <link rel="stylesheet" href="assets/admin.css">
  <?php foreach ($extraHead as $h) echo $h, "\n"; ?>
</head>
<body>
<aside class="sidebar" id="sidebar" aria-label="Admin menu">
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
        <a href="<?= e($href) ?>" class="<?= $key === $active ? 'on' : '' ?>"<?= $key === $active ? ' aria-current="page"' : '' ?>><?= icon($ico) ?><?= e($text) ?></a>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </nav>
  <div class="side-foot">
    <a href="../index.html" target="_blank" rel="noopener"><?= icon('store') ?>View storefront</a>
    <a href="logout.php"><?= icon('logout') ?>Log out</a>
  </div>
</aside>
<div class="scrim" id="scrim"></div>
<div class="main">
  <header class="topbar">
    <button class="menu-btn" id="menuBtn" aria-label="Open menu" aria-controls="sidebar" aria-expanded="false"><?= icon('menu') ?></button>
    <div class="titles">
      <div class="crumb">Admin / <?= e($title) ?></div>
      <h1><?= e($title) ?></h1>
    </div>
    <div class="today"><?= e(date('D, j M Y')) ?></div>
  </header>
  <main class="content">
  <?php if ($flash): ?>
    <div class="flash <?= e($flash['type']) ?>" role="status"><?= e($flash['msg']) ?></div>
  <?php endif; ?>
<?php
}

function adminFooter(array $scripts = []): void { ?>
  </main>
</div>
<script>
  (function () {
    var sb = document.getElementById('sidebar'), sc = document.getElementById('scrim'), bt = document.getElementById('menuBtn');
    function set(open) {
      sb.classList.toggle('open', open); sc.classList.toggle('show', open);
      bt.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    bt.addEventListener('click', function () { set(!sb.classList.contains('open')); });
    sc.addEventListener('click', function () { set(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') set(false); });
  })();
</script>
<?php foreach ($scripts as $s) echo $s, "\n"; ?>
</body>
</html>
<?php }
