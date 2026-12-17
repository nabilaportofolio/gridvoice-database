(() => {
  'use strict';
  const root = document.getElementById('gvo');
  const data = window.GridVoiceDashboardData;
  if (!root || !data || !Array.isArray(data.accounts)) return;

  const $ = id => document.getElementById('gvo-' + id);
  const esc = value => String(value ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  const fmt = n => new Intl.NumberFormat('en-US').format(n);
  const asOf = new Date(data.asOf + 'T00:00:00Z');
  const startOf = n => new Date(Date.UTC(asOf.getUTCFullYear(), asOf.getUTCMonth() - n + 1, 1));
  const isoDate = d => d.toISOString().slice(0, 10);
  const empty = msg => `<div class="gvo-empty">${esc(msg)}</div>`;
  const dateFormat = new Intl.DateTimeFormat('en-GB', {day:'2-digit',month:'short',year:'numeric',timeZone:'UTC'});
  const monthFormat = new Intl.DateTimeFormat('en-GB', {month:'short',year:'2-digit',timeZone:'UTC'});

  function render() {
    const period = $('period').value;
    const all = period === 'all';
    const n = all ? 12 : Number(period);
    const start = startOf(n);
    const firstDate = isoDate(start);
    const accounts = all ? data.accounts : data.accounts.filter(a => a.date && a.date >= firstDate && a.date <= data.asOf);
    const total = accounts.length;
    $('total').textContent = fmt(total);
    $('platform-count').textContent = fmt(new Set(accounts.map(a => a.platform).filter(Boolean)).size);

    // The All Periods totals cover all records; the chart shows the latest 12 months.
    const chartAccounts = accounts.filter(a => a.date && a.date >= firstDate && a.date <= data.asOf);
    $('chart-note').textContent = all ? 'KOL records added per month · latest 12 months' : `KOL records added per month · last ${n} months`;
    const monthCounts = new Map();
    chartAccounts.forEach(a => { const key = a.date.slice(0,7); monthCounts.set(key,(monthCounts.get(key)||0)+1); });
    const values = Array.from({length:n}, (_,i) => {
      const d = new Date(Date.UTC(start.getUTCFullYear(), start.getUTCMonth()+i, 1));
      return [monthFormat.format(d), monthCounts.get(isoDate(d).slice(0,7)) || 0];
    });
    if (!chartAccounts.length) {
      $('chart').innerHTML = empty('No dated KOL records in this chart period');
    } else {
      const peak = Math.max(...values.map(v => v[1]));
      const max = Math.max(4, Math.ceil(peak/4)*4), levels = [0,25,50,75,100];
      $('chart').innerHTML = `<div class="gvo-barplot" role="img" aria-label="${esc(values.map(([m,v])=>`${m}: ${v} records`).join(', '))}" style="--cols:${n}"><div class="gvo-ylabels" aria-hidden="true">${levels.map(p=>`<span style="--level:${p}%">${max*p/100}</span>`).join('')}</div><div class="gvo-plot" aria-hidden="true">${levels.map(p=>`<i class="gvo-gridline" style="--level:${p}%"></i>`).join('')}${values.map(([m,v])=>`<div class="gvo-bar-slot"><span class="gvo-bar ${v===peak&&v>0?'is-last':''} ${v===0?'is-zero':''}" style="--height:${v/max*100}%" title="${esc(m)}: ${v} records"><span class="gvo-bar-value">${v}</span></span></div>`).join('')}</div><div class="gvo-xlabels" aria-hidden="true">${values.map(([m])=>`<span title="${esc(m)}">${esc(m.split(' ')[0])}</span>`).join('')}</div></div>`;
    }

    const recent = accounts.filter(a=>a.date).sort((a,b)=>b.date.localeCompare(a.date)||Number(b.id)-Number(a.id)).slice(0,5);
    $('list').innerHTML = recent.length ? recent.map(a=>`<tr><td>${esc(a.name)}</td><td>${esc(dateFormat.format(new Date(a.date+'T00:00:00Z')))}</td><td>${esc(a.platform)}</td></tr>`).join('') : '<tr><td colspan="3" class="gvo-empty">No dated KOL records available</td></tr>';
  }
  $('period').addEventListener('change', render);
  render();
})();
