<?php
require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/_layout.php';
requireRole(['admin']);

adminHeader('Dashboard', 'dashboard', [
  '<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>',
]);
?>
<!--BODY-START-->
<div class="filters no-print">
  <div>
    <label>Group sales by</label>
    <div class="seg" id="periodSeg" role="group" aria-label="Group sales by">
      <button type="button" data-period="daily" class="on">Daily</button>
      <button type="button" data-period="weekly">Weekly</button>
      <button type="button" data-period="monthly">Monthly</button>
    </div>
  </div>
  <div><label for="from">From</label><input type="date" id="from"></div>
  <div><label for="to">To</label><input type="date" id="to"></div>
  <button class="btn primary" id="apply" type="button">Apply</button>
  <a class="btn" id="reportLink" href="reports.php">Open full report</a>
</div>

<div id="msg" class="flash error" style="display:none" role="alert"></div>

<section class="tiles" aria-label="Key figures">
  <article class="tile"><span class="tile-ico"><?= icon('revenue') ?></span><div><div class="tile-val" id="k-revenue">–</div><div class="tile-label">Revenue (RM)</div></div></article>
  <article class="tile green"><span class="tile-ico"><?= icon('orders') ?></span><div><div class="tile-val" id="k-orders">–</div><div class="tile-label">Orders</div></div></article>
  <article class="tile blue"><span class="tile-ico"><?= icon('average') ?></span><div><div class="tile-val" id="k-avg">–</div><div class="tile-label">Average order (RM)</div></div></article>
  <article class="tile purple"><span class="tile-ico"><?= icon('members') ?></span><div><div class="tile-val" id="k-members">–</div><div class="tile-label">Registered members</div></div></article>
  <article class="tile gold"><span class="tile-ico"><?= icon('alert') ?></span><div><div class="tile-val" id="k-low">–</div><div class="tile-label">Low-stock products</div></div></article>
  <article class="tile red"><span class="tile-ico"><?= icon('cancel') ?></span><div><div class="tile-val" id="k-cancel">–</div><div class="tile-label">Cancelled orders</div></div></article>
</section>

<div class="grid">
  <div class="panel"><div class="panel-head"><h2 id="trendTitle">Sales trend</h2><small>Bars = revenue, line = orders</small></div>
    <div class="chart-box tall"><canvas id="trendChart" role="img" aria-label="Sales trend chart"></canvas></div></div>
</div>
<div class="grid two">
  <div class="panel"><div class="panel-head"><h2>Revenue by category</h2></div><div class="chart-box"><canvas id="catChart" role="img" aria-label="Revenue by category chart"></canvas></div></div>
  <div class="panel"><div class="panel-head"><h2>Top products</h2><small>by revenue</small></div><div class="chart-box"><canvas id="topChart" role="img" aria-label="Top products chart"></canvas></div></div>
  <div class="panel"><div class="panel-head"><h2>Orders by status</h2><small>in the selected dates</small></div>
    <div class="stack" id="statusList"><p class="muted">Loading…</p></div></div>
  <div class="panel"><div class="panel-head"><h2>Recent orders</h2><a href="reports.php">All transactions</a></div>
    <ul class="list" id="recentList"><li class="muted">Loading…</li></ul></div>
</div>
<div class="panel" style="margin-bottom:20px"><div class="panel-head"><h2>Needs restocking</h2><a href="products.php">Manage stock</a></div>
  <div class="stack" id="lowList"><p class="muted">Loading…</p></div></div>
<!--BODY-END-->
<?php adminFooter(['<script src="assets/dashboard.js"></script>']);
