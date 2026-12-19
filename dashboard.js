(function () {
  const COLORS = ['#c84900', '#2f7d6b', '#3b6ea5', '#d4a017', '#8a4f9e', '#b3261e', '#5b7f2b', '#6b7280'];
  const $ = id => document.getElementById(id);
  const rm = n => Number(n).toLocaleString('en-MY', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  const iso = d => d.toISOString().slice(0, 10);
  const charts = {};
  let period = 'daily';

  // Default look-back per grouping so the chart is readable
  const DEFAULT_DAYS = { daily: 30, weekly: 84, monthly: 365 };
  function setDefaultRange() {
    const to = new Date(), from = new Date();
    from.setDate(to.getDate() - (DEFAULT_DAYS[period] - 1));
    $('from').value = iso(new Date(from.getTime() - from.getTimezoneOffset() * 60000));
    $('to').value = iso(new Date(to.getTime() - to.getTimezoneOffset() * 60000));
  }

  function draw(key, canvasId, config) {
    if (charts[key]) charts[key].destroy();
    charts[key] = new Chart($(canvasId), config);
  }

  function showError(text) {
    const m = $('msg');
    m.textContent = text || '';
    m.style.display = text ? 'block' : 'none';
  }

  async function load() {
    showError('');
    const qs = new URLSearchParams({ period, from: $('from').value, to: $('to').value });
    $('reportLink').href = 'reports.php?' + qs.toString();
    let data;
    try {
      const res = await fetch('api_analytics.php?' + qs.toString(), { credentials: 'same-origin' });
      if (res.status === 401) { window.location.href = 'login.php?error=timeout'; return; }
      data = await res.json();
      if (!res.ok || data.error) throw new Error(data.error || 'Request failed');
    } catch (err) { showError(err.message); return; }

    const k = data.kpi;
    $('k-revenue').textContent = rm(k.revenue);
    $('k-orders').textContent = k.orders;
    $('k-avg').textContent = rm(k.avg_order);
    $('k-low').textContent = k.low_stock;
    $('k-cancel').textContent = k.cancelled;
    $('trendTitle').textContent = 'Sales trend (' + period + ', ' + data.range.from + ' to ' + data.range.to + ')';

    const labels = data.trend.map(t => period === 'weekly' ? 'Wk ' + t.label : t.label);
    draw('trend', 'trendChart', {
      data: {
        labels,
        datasets: [
          { type: 'bar', label: 'Revenue (RM)', data: data.trend.map(t => t.revenue), backgroundColor: COLORS[0], yAxisID: 'y' },
          { type: 'line', label: 'Orders', data: data.trend.map(t => t.orders), borderColor: COLORS[1], backgroundColor: COLORS[1], tension: .25, yAxisID: 'y1' }
        ]
      },
      options: {
        responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
        scales: {
          y: { beginAtZero: true, title: { display: true, text: 'RM' } },
          y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false }, title: { display: true, text: 'Orders' }, ticks: { precision: 0 } }
        }
      }
    });

    draw('cat', 'catChart', {
      type: 'doughnut',
      data: { labels: data.categories.map(c => c.name), datasets: [{ data: data.categories.map(c => c.revenue), backgroundColor: COLORS }] },
      options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' },
        tooltip: { callbacks: { label: c => ' ' + c.label + ': RM ' + rm(c.parsed) } } } }
    });

    draw('top', 'topChart', {
      type: 'bar',
      data: { labels: data.top.map(t => t.name), datasets: [{ label: 'Revenue (RM)', data: data.top.map(t => t.revenue), backgroundColor: COLORS[2] }] },
      options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true } } }
    });

    draw('status', 'statusChart', {
      type: 'pie',
      data: { labels: data.status.map(s => s.status), datasets: [{ data: data.status.map(s => s.n), backgroundColor: [COLORS[1], COLORS[3], COLORS[5], COLORS[7]] }] },
      options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });

    const body = $('lowBody');
    body.textContent = '';
    if (!data.low_stock.length) {
      const tr = body.insertRow(); const td = tr.insertCell(); td.colSpan = 3; td.className = 'muted';
      td.textContent = 'Everything is above its alert level.';
    }
    data.low_stock.forEach(r => {
      const tr = body.insertRow();
      tr.insertCell().textContent = r.name;
      const a = tr.insertCell(); a.className = 'num'; a.textContent = r.stock + ' ' + r.unit;
      const b = tr.insertCell(); b.className = 'num'; b.textContent = r.threshold + ' ' + r.unit;
    });
  }

  document.querySelectorAll('#periodSeg button').forEach(btn => btn.addEventListener('click', () => {
    document.querySelectorAll('#periodSeg button').forEach(b => b.classList.toggle('on', b === btn));
    period = btn.dataset.period;
    setDefaultRange();
    load();
  }));
  $('apply').addEventListener('click', load);

  setDefaultRange();
  load();
})();
