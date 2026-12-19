<?php
require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/_layout.php';
requireRole(['admin']);

adminHeader('Dashboard', 'dashboard', [
  '<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>',
]);
?>
<div class="filters no-print">
  <div>
    <label>Group sales by</label>
    <div class="seg" id="periodSeg">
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

<div id="msg" class="flash error" style="display:none"></div>

<section class="kpis" aria-label="Key figures">
  <div class="kpi"><div class="label">Revenue (RM)</div><div class="val" id="k-revenue">–</div></div>
  <div class="kpi"><div class="label">Orders</div><div class="val" id="k-orders">–</div></div>
  <div class="kpi"><div class="label">Average order (RM)</div><div class="val" id="k-avg">–</div></div>
  <div class="kpi"><div class="label">Low-stock products</div><div class="val" id="k-low">–</div></div>
  <div class="kpi"><div class="label">Cancelled orders</div><div class="val" id="k-cancel">–</div></div>
</section>

<div class="grid">
  <div class="panel"><h2 id="trendTitle">Sales trend</h2><div class="chart-box tall"><canvas id="trendChart"></canvas></div></div>
</div>
<div class="grid two">
  <div class="panel"><h2>Revenue by category</h2><div class="chart-box"><canvas id="catChart"></canvas></div></div>
  <div class="panel"><h2>Top products by revenue</h2><div class="chart-box"><canvas id="topChart"></canvas></div></div>
  <div class="panel"><h2>Orders by status</h2><div class="chart-box"><canvas id="statusChart"></canvas></div></div>
  <div class="panel"><h2>Needs restocking</h2>
    <div class="table-wrap"><table>
      <thead><tr><th>Product</th><th class="num">In stock</th><th class="num">Alert at</th></tr></thead>
      <tbody id="lowBody"><tr><td colspan="3" class="muted">Loading…</td></tr></tbody>
    </table></div>
  </div>
</div>
<?php adminFooter(['<script src="assets/dashboard.js"></script>']);
