<?php
// Page frame: sidebar + top bar. Call adminHeader() then adminFooter().
function adminHeader(string $title, string $active, array $extraHead = []): void {
    $nav = [
        'dashboard' => ['index.php',    'Dashboard'],
        'products'  => ['products.php', 'Products & prices'],
        'reports'   => ['reports.php',  'Transaction reports'],
    ];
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
<aside class="sidebar" id="sidebar">
  <div class="brand">Pasar Mini<br><small>Peringgit Permai</small></div>
  <nav>
    <?php foreach ($nav as $key => [$href, $label]): ?>
      <a href="<?= e($href) ?>" class="<?= $key === $active ? 'on' : '' ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
  </nav>
  <div class="side-foot">
    <a href="../index.html" target="_blank" rel="noopener">View storefront</a>
    <a href="logout.php">Log out (<?= e($_SESSION['admin_name'] ?? 'admin') ?>)</a>
  </div>
</aside>
<div class="main">
  <header class="topbar">
    <button class="menu-btn" id="menuBtn" aria-label="Toggle menu">Menu</button>
    <h1><?= e($title) ?></h1>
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
  document.getElementById('menuBtn').addEventListener('click', function () {
    document.getElementById('sidebar').classList.toggle('open');
  });
</script>
<?php foreach ($scripts as $s) echo $s, "\n"; ?>
</body>
</html>
<?php }
