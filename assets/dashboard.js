(function () {
  const $ = id => document.getElementById(id);
  const css = getComputedStyle(document.documentElement);
  const v = name => css.getPropertyValue(name).trim();
  const COLORS = [v('--c-orange'), v('--c-green'), v('--c-blue'), v('--c-purple'), v('--c-gold'), v('--c-red'), '#5b7f2b', '#6b7280'];
  const STATUS_COLOR = { 'Completed': v('--c-green'), 'Pending Pickup': '#d4a017', 'Cancelled': v('--c-red') };
  const rm = n => Number(n).toLocaleString('en-MY', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  const iso = d => new Date(d.getTime() - d.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
  const charts = {};
  let period = 'daily';

  // Charts follow the page theme (light or dark)
  Chart.defaults.color = v('--muted');
  Chart.defaults.borderColor = v('--line');
  Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;

  const DEFAULT_DAYS = { daily: 30, weekly: 84, monthly: 365 };
  function setDefaultRange() {
    const to = new Date(), from = new Date();
    from.setDate(to.getDate() - (DEFAULT_DAYS[period] - 1));
    $('from').value = iso(from);
    $('to').value = iso(to);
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
  // Tiny DOM helper: el('div', {class:'x'}, child, 'text')
  function el(tag, attrs, ...kids) {
    const n = document.createElement(tag);
    Object.entries(attrs || {}).forEach(([k, val]) => k === 'style' ? (n.style.cssText = val) : n.setAttribute(k, val));
    kids.forEach(k => n.append(k));
    return n;
  }
  function barRow(label, right, pct, color) {
    const fill = el('i', { style: 'width:' + Math.max(2, Math.min(100, pct)) + '%;--c:' + color });
    return el('div', {}, el('div', { class: 'row-top' }, el('span', {}, label), el('b', {}, right)), el('div', { class: 'bar' }, fill));
  }
  function emptyNote(text) { return el('p', { class: 'muted' }, text); }

  function renderStatus(rows) {
    const box = $('statusList'); box.textContent = '';
    if (!rows.length) { box.append(emptyNote('No orders in this date range.')); return; }
    const total = rows.reduce((a, r) => a + r.n, 0);
    rows.forEach(r => box.append(barRow(r.status, r.n + ' (' + Math.round(r.n / total * 100) + '%)', r.n / total * 100, STATUS_COLOR[r.status] || COLORS[7])));
  }

  function renderRecent(rows) {
    const ul = $('recentList'); ul.textContent = '';
    if (!rows.length) { ul.append(el('li', { class: 'muted' }, 'No orders yet.')); return; }
    rows.forEach(r => {
      const cls = r.status === 'Completed' ? 'done' : r.status === 'Cancelled' ? 'bad' : 'wait';
      ul.append(el('li', {},
        el('div', { class: 'avatar', 'aria-hidden': 'true' }, (r.customer || '?').charAt(0).toUpperCase()),
        el('div', { class: 'grow' }, el('div', {}, r.customer + ' · #' + r.id), el('div', { class: 'sub' }, r.date)),
        el('div', {}, el('div', { class: 'amt' }, 'RM ' + rm(r.total)), el('span', { class: 'tag ' + cls }, r.status))));
    });
  }

  function renderLow(rows) {
    const box = $('lowList'); box.textContent = '';
    if (!rows.length) { box.append(emptyNote('Everything is above its alert level.')); return; }
    rows.forEach(r => {
      const pct = r.threshold > 0 ? r.stock / (r.threshold * 2) * 100 : 0;      // full bar = twice the alert level
      const critical = r.stock <= r.threshold * 0.5;
      box.append(barRow(r.name, r.stock + ' ' + r.unit + ' left (alert at ' + r.threshold + ')', pct, critical ? v('--c-red') : '#d4a017'));
    });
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
    $('k-members').textContent = k.members;
    $('k-low').textContent = k.low_stock;
    $('k-cancel').textContent = k.cancelled;
    $('trendTitle').textContent = 'Sales trend · ' + period + ' · ' + data.range.from + ' to ' + data.range.to;

    draw('trend', 'trendChart', {
      data: {
        labels: data.trend.map(t => period === 'weekly' ? 'Wk ' + t.label : t.label),
        datasets: [
          { type: 'bar', label: 'Revenue (RM)', data: data.trend.map(t => t.revenue), backgroundColor: COLORS[0], borderRadius: 3, yAxisID: 'y' },
          { type: 'line', label: 'Orders', data: data.trend.map(t => t.orders), borderColor: COLORS[1], backgroundColor: COLORS[1], tension: .3, pointRadius: 2, yAxisID: 'y1' }
        ]
      },
      options: {
        responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
        plugins: { legend: { position: 'bottom' } },
        scales: {
          y: { beginAtZero: true, title: { display: true, text: 'RM' } },
          y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false }, title: { display: true, text: 'Orders' }, ticks: { precision: 0 } }
        }
      }
    });
    draw('cat', 'catChart', {
      type: 'doughnut',
      data: { labels: data.categories.map(c => c.name), datasets: [{ data: data.categories.map(c => c.revenue), backgroundColor: COLORS, borderColor: v('--card') }] },
      options: { responsive: true, maintainAspectRatio: false, cutout: '58%', plugins: { legend: { position: 'bottom' },
        tooltip: { callbacks: { label: c => ' ' + c.label + ': RM ' + rm(c.parsed) } } } }
    });
    draw('top', 'topChart', {
      type: 'bar',
      data: { labels: data.top.map(t => t.name), datasets: [{ label: 'Revenue (RM)', data: data.top.map(t => t.revenue), backgroundColor: COLORS[2], borderRadius: 3 }] },
      options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true } } }
    });
    renderStatus(data.status);
    renderRecent(data.recent || []);
    renderLow(data.low_stock);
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
