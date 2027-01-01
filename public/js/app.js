(function () {
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];

  /* sidebar */
  $$('[data-toggle-nav]').forEach(b => b.addEventListener('click', () => document.body.classList.toggle('nav-open')));
  document.addEventListener('click', e => { if (document.body.classList.contains('nav-open') && !e.target.closest('.sidebar') && !e.target.closest('[data-toggle-nav]')) document.body.classList.remove('nav-open'); });

  /* theme */
  $$('[data-theme-toggle]').forEach(b => b.addEventListener('click', () => {
    const t = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
    document.documentElement.dataset.theme = t; localStorage.setItem('theme', t);
    b.innerHTML = t === 'dark' ? '<i class="bi bi-sun-fill"></i>' : '<i class="bi bi-moon-stars-fill"></i>';
    window.dispatchEvent(new Event('themechange'));
  }));

  /* dropdowns */
  document.addEventListener('click', e => {
    const dd = e.target.closest('.dropdown');
    $$('.dropdown.open').forEach(d => { if (d !== dd) d.classList.remove('open'); });
    if (dd && e.target.closest('[data-dd]')) dd.classList.toggle('open');
  });

  /* tables become cards on small screens: each cell carries its column title */
  $$('.table-wrap table, .sheet table').forEach(table => {
    const heads = $$('thead th', table).map(th => th.textContent.trim());
    if (!heads.length) return;
    table.classList.add('stack-sm');
    $$('tbody tr', table).forEach(tr => [...tr.children].forEach((td, i) => { if (td.colSpan === 1) td.dataset.label = heads[i] || ''; }));
  });

  /* confirm */
  document.addEventListener('submit', e => {
    const m = e.target.dataset.confirm;
    if (m && !confirm(m)) e.preventDefault();
  });

  /* flash auto hide */
  setTimeout(() => $$('.alert').forEach(a => { a.style.transition = '.4s'; a.style.opacity = 0; setTimeout(() => a.remove(), 400); }), 4500);

  /* password eye */
  $$('[data-eye]').forEach(b => b.addEventListener('click', () => {
    const i = $('#' + b.dataset.eye); i.type = i.type === 'password' ? 'text' : 'password';
    b.innerHTML = i.type === 'password' ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
  }));

  /* tabs */
  $$('[data-tabs]').forEach(w => {
    const btns = $$('[data-tab]', w), panels = $$('[data-panel]', w.parentElement);
    const show = id => { btns.forEach(b => b.classList.toggle('on', b.dataset.tab === id)); panels.forEach(p => p.classList.toggle('on', p.dataset.panel === id)); };
    btns.forEach(b => b.addEventListener('click', () => show(b.dataset.tab)));
    show(btns[0].dataset.tab);
  });

  /* dynamic rows */
  $$('[data-rows]').forEach(box => {
    const tpl = $('template', box.parentElement), list = $('.rows', box);
    let i = $$('.row-item', list).length;
    const add = () => { list.insertAdjacentHTML('beforeend', tpl.innerHTML.replaceAll('__i__', i++)); calc(); };
    $('[data-add-row]', box.parentElement).addEventListener('click', add);
    list.addEventListener('click', e => {
      const x = e.target.closest('[data-remove-row]');
      if (x) { if ($$('.row-item', list).length > 1) x.closest('.row-item').remove(); else $$('input', x.closest('.row-item')).forEach(n => n.value = ''); calc(); }
    });
    list.addEventListener('input', calc);
    const disc = $('[name=discount]'); if (disc) disc.addEventListener('input', calc);
    $('[name=tax_rate]')?.addEventListener('input', calc);
    function calc() {
      const out = $('[data-total]'); if (!out) return;
      let sub = 0; $$('.row-item', list).forEach(r => { sub += (+$('[name$="[qty]"]', r).value || 0) * (+$('[name$="[price]"]', r).value || 0); });
      const d = Math.min(+(disc?.value) || 0, sub);
      const dec = +(out.closest('[data-decimals]')?.dataset.decimals ?? 2);
      const tax = +((sub - d) * (+($('[name=tax_rate]')?.value) || 0) / 100).toFixed(dec);
      $('[data-sub]').textContent = sub.toFixed(dec); $('[data-disc]').textContent = d.toFixed(dec);
      if ($('[data-tax]')) $('[data-tax]').textContent = tax.toFixed(dec);
      out.textContent = (sub - d + tax).toFixed(dec);
    }
    calc();
  });

  /* print */
  $$('[data-print]').forEach(b => b.addEventListener('click', () => window.print()));

  /* mini calendar */
  const cal = $('#mini-cal');
  if (cal) {
    const days = JSON.parse(cal.dataset.days || '{}'), url = cal.dataset.url;
    let cur = new Date(); cur.setDate(1);
    const fmt = new Intl.DateTimeFormat('en-US', { month: 'long', year: 'numeric' });
    const dows = ['S', 'M', 'T', 'W', 'T', 'F', 'S']; // الأحد أولاً مثل التصميم
    const pad = n => String(n).padStart(2, '0');
    function draw() {
      const y = cur.getFullYear(), m = cur.getMonth(), first = new Date(y, m, 1).getDay(), total = new Date(y, m + 1, 0).getDate(), prev = new Date(y, m, 0).getDate();
      const t = new Date(); let h = dows.map(d => `<div class="dow">${d}</div>`).join('');
      for (let i = first - 1; i >= 0; i--) h += `<div class="day other">${prev - i}</div>`;
      for (let d = 1; d <= total; d++) {
        const key = `${y}-${pad(m + 1)}-${pad(d)}`, isT = t.getFullYear() === y && t.getMonth() === m && t.getDate() === d;
        h += `<a class="day${isT ? ' today' : ''}${days[key] ? ' has' : ''}" href="${url}?date=${key}" title="${days[key] ? days[key] + ' ' + (window.I18N?.appointments || 'موعد') : ''}">${d}</a>`;
      }
      $('#cal-title').textContent = fmt.format(cur); $('#cal-grid').innerHTML = h;
    }
    $('#cal-prev').addEventListener('click', () => { cur.setMonth(cur.getMonth() - 1); draw(); });
    $('#cal-next').addEventListener('click', () => { cur.setMonth(cur.getMonth() + 1); draw(); });
    draw();
  }

  /* charts */
  window.initCharts = function (c) {
    if (!window.Chart) return;
    const dark = document.documentElement.dataset.theme === 'dark', grid = dark ? '#26325a' : '#eef0f7', txt = dark ? '#8d98ba' : '#7a85a5';
    Chart.defaults.font.family = 'Cairo'; Chart.defaults.color = txt;
    const empty = !c.status.data.length;
    new Chart($('#c-revenue'), { type: 'bar', data: { labels: c.revenue.labels, datasets: [{ label: window.I18N?.revenue || 'الإيرادات', data: c.revenue.data, backgroundColor: '#5468d4', borderRadius: 10, maxBarThickness: 34 }] }, options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { grid: { color: grid }, beginAtZero: true }, x: { grid: { display: false } } } } });
    new Chart($('#c-days'), { type: 'line', data: { labels: c.days.labels, datasets: [{ label: window.I18N?.days || 'المواعيد', data: c.days.data, borderColor: '#0ea5e9', backgroundColor: 'rgba(14,165,233,.14)', fill: true, tension: .4, pointRadius: 4, pointBackgroundColor: '#0ea5e9' }] }, options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { grid: { color: grid }, beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } } } });
    if (!empty) new Chart($('#c-status'), { type: 'doughnut', data: { labels: c.status.labels, datasets: [{ data: c.status.data, backgroundColor: ['#0ea5e9', '#16a34a', '#f59e0b', '#5468d4', '#ef4444', '#94a3b8'], borderWidth: 0 }] }, options: { maintainAspectRatio: false, cutout: '68%', plugins: { legend: { position: 'bottom', labels: { usePointStyle: true } } } } });
  };
})();
