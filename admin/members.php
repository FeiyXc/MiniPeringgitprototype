<?php
// Registered members: READ-ONLY list (the brief asks admins to read member accounts, not edit them).
// Password hashes are never selected, so they cannot leak into the page.
require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/_layout.php';
requireRole(['admin']);

$q       = trim($_GET['q'] ?? '');
$perPage = 20;
$page    = max(1, (int)($_GET['page'] ?? 1));
$offset  = ($page - 1) * $perPage;
$where   = "(? = '' OR c.CustomerName LIKE CONCAT('%', ?, '%') OR c.Email LIKE CONCAT('%', ?, '%'))";

try {
    $total = (int)dbOne($conn, "SELECT COUNT(*) AS n FROM customer c WHERE $where", 'sss', [$q, $q, $q])['n'];
    $rows  = dbAll($conn, "SELECT c.CustomerID, c.CustomerName, c.Email, c.PhoneNumber,
                                  COALESCE(o.orders, 0) AS orders, COALESCE(o.spent, 0) AS spent
                           FROM customer c
                           LEFT JOIN (SELECT CustomerID, COUNT(*) AS orders,
                                             SUM(CASE WHEN OrderStatus <> 'Cancelled' THEN TotalAmount ELSE 0 END) AS spent
                                      FROM customerorder GROUP BY CustomerID) o ON o.CustomerID = c.CustomerID
                           WHERE $where ORDER BY c.CustomerID DESC LIMIT ? OFFSET ?",
                   'sssii', [$q, $q, $q, $perPage, $offset]);
} catch (mysqli_sql_exception $ex) {
    error_log('members.php: ' . $ex->getMessage());
    flash('error', 'Could not load members. Check that 01_admin_schema.sql has been run.');
    $total = 0; $rows = [];
}
$pages = max(1, (int)ceil($total / $perPage));

adminHeader('Registered members', 'members');
?>
<form class="toolbar" method="GET" action="members.php">
  <input class="grow" type="search" name="q" value="<?= e($q) ?>" placeholder="Search by name or email" aria-label="Search members">
  <button class="btn" type="submit">Search</button>
  <span class="muted"><?= $total ?> member<?= $total === 1 ? '' : 's' ?></span>
</form>

<div class="panel"><div class="table-wrap"><table>
  <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th class="num">Orders</th><th class="num">Spent (RM)</th></tr></thead>
  <tbody>
  <?php if (!$rows): ?><tr><td colspan="6" class="muted">No members found.</td></tr><?php endif; ?>
  <?php foreach ($rows as $m): ?>
    <tr><td>#<?= (int)$m['CustomerID'] ?></td><td><div class="cell-user"><span class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($m['CustomerName'], 0, 1))) ?></span><?= e($m['CustomerName']) ?></div></td><td><?= e($m['Email']) ?></td>
        <td><?= e($m['PhoneNumber']) ?></td><td class="num"><?= (int)$m['orders'] ?></td><td class="num"><?= money($m['spent']) ?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table></div></div>

<?php if ($pages > 1): ?>
<div class="toolbar" style="margin-top:16px">
  <?php if ($page > 1): ?><a class="btn small" href="?<?= e(http_build_query(['q' => $q, 'page' => $page - 1])) ?>">Previous</a><?php endif; ?>
  <span class="muted">Page <?= $page ?> of <?= $pages ?></span>
  <?php if ($page < $pages): ?><a class="btn small" href="?<?= e(http_build_query(['q' => $q, 'page' => $page + 1])) ?>">Next</a><?php endif; ?>
</div>
<?php endif;
adminFooter();
