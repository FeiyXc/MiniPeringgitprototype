<?php
// member_layout.php - header/footer shared by member pages.
function memberHeader(string $title, string $active = ''): void {
    $name = $_SESSION['member_name'] ?? 'Member';
    $links = [
        'dashboard' => ['member_dashboard.php', 'Dashboard'],
        'shop'      => ['index.html',           'Shop'],
        'history'   => ['history.php',          'Transactions'],
        'profile'   => ['profile.php',          'Profile'],
    ];
    ?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title) ?> | Pasar Mini Peringgit Permai</title>
  <link rel="stylesheet" href="member.css">
</head>
<body>
<header class="m-head no-print">
  <div class="logo">MiniPeringgitPermai</div>
  <nav>
    <?php foreach ($links as $key => [$href, $label]): ?>
      <a href="<?= e($href) ?>"<?= $key === $active ? ' class="on"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
    <a href="member_logout.php">Log out (<?= e($name) ?>)</a>
  </nav>
</header>
<main class="m-main">
<?php
}

function memberFooter(): void {
    ?>
</main>
<footer class="m-foot no-print">&copy; 2026 Pasar Mini Peringgit Permai</footer>
</body>
</html>
<?php
}
