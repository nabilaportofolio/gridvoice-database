(() => {
  'use strict';
  const D = window.GridVoiceEntryData;
  if (!D) return;
  const $ = s => document.querySelector(s);
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const BASE = location.pathname.startsWith('/public/') ? '/public' : '';
  const esc = s => String(s ?? '').replace(/[&<>"]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
  const fmt = n => n === null || n === undefined ? '-' : Number(n).toLocaleString('id-ID');
  const tierOf = n => n === '' || n === null || isNaN(n) ? '' :
    (n >= 1e6 ? 'Mega' : n >= 1e5 ? 'Macro' : n >= 1e4 ? 'Micro' : 'Nano');
  const svg = d => `<svg viewBox="0 0 24 24" aria-hidden="true">${d}</svg>`;
  const I_PLUS = svg('<path d="M12 5v14M5 12h14"/>');
  const I_TRASH = svg('<path d="M4 7h16M9 7V4h6v3m-8 0 1 13h8l1-13"/>');
  const I_UNDO = svg('<path d="M9 14 4 9l5-5"/><path d="M4 9h10a6 6 0 0 1 0 12h-3"/>');
  const LOGO = { instagram: 'bi-instagram', tiktok: 'bi-tiktok', x: 'bi-twitter-x', youtube: 'bi-youtube', thread: 'bi-threads' };

  let data = D.talents.slice();
  let tab = 'active', page = 1, sort = { key: 'created', dir: 'desc' };
  let editing = null, platformCtx = null, PER_PAGE = 10;

  async function api(method, url, body) {
    const res = await fetch(BASE + url, {
      method,
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
      body: body ? JSON.stringify(body) : undefined,
    });
    const json = await res.json().catch(() => ({}));
    if (!res.ok) {
      const first = json.errors ? Object.values(json.errors)[0]?.[0] : null;
      throw new Error(first || json.message || ('Gagal (' + res.status + ')'));
    }
    return json;
  }

  const toast = msg => {
    const t = $('#gv-toast');
    if (!t) return;
    t.textContent = msg; t.hidden = false;
    clearTimeout(toast.t);
    toast.t = setTimeout(() => t.hidden = true, 3500);
  };

  const upsert = talent => {
    const i = data.findIndex(d => d.id === talent.id);
    if (i >= 0) data[i] = talent; else data.unshift(talent);
  };

  // Filter platform
  $('#ge-filter').innerHTML = '<option value="">All platforms</option>' +
    D.platforms.map(p => `<option value="${p.enum}">${esc(p.label)}</option>`).join('');

  function render() {
    $('#ge-count-active').textContent = data.filter(d => d.is_active).length;
    $('#ge-count-inactive').textContent = data.filter(d => !d.is_active).length;
    const q = $('#ge-search').value.trim().toLowerCase(), pf = $('#ge-filter').value;
    let rows = data.filter(d => d.is_active === (tab === 'active') &&
      d.nama.toLowerCase().includes(q) &&
      (!pf || d.platforms.some(p => p.platform === pf)));
    const key = sort.key === 'name' ? 'nama' : sort.key === 'created' ? 'created_at' : 'updated_at';
    rows.sort((a, b) => (sort.dir === 'asc' ? 1 : -1) *
      String(a[key] || '').localeCompare(String(b[key] || '')));
    const pages = Math.max(1, Math.ceil(rows.length / PER_PAGE));
    page = Math.min(page, pages);
    const shown = rows.slice((page - 1) * PER_PAGE, page * PER_PAGE);
    $('#ge-rows').innerHTML = shown.map(d => `<tr><td><button type="button" class="ge-name" data-edit="${d.id}">${esc(d.nama)}</button></td><td>${d.platforms.map(p => esc(p.label)).join(', ') || '—'}</td><td>${esc(d.created_at || '-')}</td><td>${esc(d.updated_at || '-')}</td><td class="ge-right"><span class="ge-actions">${
      d.platforms.map(p => `<button type="button" class="ge-pf" data-p="${p.platform}" data-pf="${d.id}:${p.platform}" title="${esc(p.label)} · @${esc(p.username)} · ${fmt(p.followers)} followers — click to edit" aria-label="Edit ${esc(p.label)} for ${esc(d.nama)}"><i class="bi ${LOGO[p.platform] || ''}" aria-hidden="true"></i></button>`).join('')}${
      d.is_active
        ? (D.canUpdate && d.platforms.length < D.platforms.length ? `<button type="button" class="ge-icon" data-add="${d.id}" title="Add platform" aria-label="Add platform for ${esc(d.nama)}">${I_PLUS}</button>` : '')
          + (D.canDelete ? `<button type="button" class="ge-icon danger" data-del="${d.id}" title="Move to inactive" aria-label="Deactivate ${esc(d.nama)}">${I_TRASH}</button>` : '')
        : (D.canDelete ? `<button type="button" class="ge-icon" data-restore="${d.id}" title="Restore" aria-label="Restore ${esc(d.nama)}">${I_UNDO}</button>` : '')
    }</span></td></tr>`).join('') ||
      '<tr><td colspan="5" class="ge-empty">Tidak ada talent.</td></tr>';
    $('#ge-info').textContent = rows.length
      ? `Showing ${(page - 1) * PER_PAGE + 1}–${Math.min(page * PER_PAGE, rows.length)} of ${rows.length} `
      : '0 talent ';
    document.querySelectorAll('[data-sort]').forEach(b =>
      b.querySelector('.ge-arrow').textContent =
        b.dataset.sort === sort.key ? (sort.dir === 'asc' ? '▲' : '▼') : '');
    $('#ge-pages').innerHTML =
      `<button type="button" data-page="${page - 1}" ${page === 1 ? 'disabled' : ''} aria-label="Previous">‹</button>` +
      Array.from({ length: pages }, (_, i) =>
        `<button type="button" data-page="${i + 1}" ${i + 1 === page ? 'aria-current="page"' : ''}>${i + 1}</button>`).join('') +
      `<button type="button" data-page="${page + 1}" ${page === pages ? 'disabled' : ''} aria-label="Next">›</button>`;
  }

  document.querySelectorAll('[data-tab]').forEach(b => b.onclick = () => {
    tab = b.dataset.tab; page = 1;
    document.querySelectorAll('[data-tab]').forEach(x =>
      x.setAttribute('aria-selected', String(x === b)));
    render();
  });
  $('#ge-search').addEventListener('input', () => { page = 1; render(); });
  $('#ge-filter').addEventListener('change', () => { page = 1; render(); });
  $('#ge-per').addEventListener('change', e => { PER_PAGE = Number(e.target.value); page = 1; render(); });
  document.querySelectorAll('[data-sort]').forEach(b => b.onclick = () => {
    if (sort.key === b.dataset.sort) sort.dir = sort.dir === 'asc' ? 'desc' : 'asc';
    else sort = { key: b.dataset.sort, dir: 'asc' };
    render();
  });
  $('#ge-pages').addEventListener('click', e => {
    const b = e.target.closest('[data-page]');
    if (b && !b.disabled) { page = Number(b.dataset.page); render(); }
  });

  // ---------- Dialog data dasar ----------
  const ef = $('#ge-entry-form');
  const fillOptions = (sel, items, placeholder) => {
    sel.innerHTML = (placeholder ? `<option value="">${placeholder}</option>` : '') +
      items.map(i => `<option value="${i.id}">${esc(i.name)}</option>`).join('');
  };
  fillOptions($('#ge-country'), D.countries, 'Select country');
  const indonesia = D.countries.find(c => c.name === 'Indonesia');

  async function syncCity(provinceId, cityValue) {
    const city = $('#ge-city');
    if (!provinceId) { fillOptions(city, [], 'Select city'); city.disabled = true; return; }
    city.disabled = false;
    fillOptions(city, [], 'Loading…');
    try {
      const cities = await api('GET', '/entry/regions/' + provinceId);
      fillOptions(city, cities, 'Select city');
      if (cityValue) city.value = String(cityValue);
    } catch { fillOptions(city, [], 'Select city'); }
  }
  function syncProvince(countryId, provinceValue, cityValue) {
    const isIndonesia = indonesia && Number(countryId) === indonesia.id;
    const prov = $('#ge-province');
    prov.disabled = !isIndonesia;
    fillOptions(prov, isIndonesia ? D.provinces : [], 'Select province');
    if (provinceValue) prov.value = String(provinceValue);
    syncCity(isIndonesia ? prov.value : '', cityValue);
  }
  $('#ge-country').addEventListener('change', e => syncProvince(e.target.value));
  $('#ge-province').addEventListener('change', e => syncCity(e.target.value));

  function openEntry(d) {
    editing = d || null;
    ef.reset();
    $('#ge-entry-title').textContent = d ? 'Edit entry' : 'Create new entry';
    ef.elements.name.value = d?.nama || '';
    ef.elements.dob.value = d?.tanggal_lahir || '';
    ef.elements.gender.value = d?.gender || '';
    ef.elements.cpName.value = d?.cp_nama || '';
    ef.elements.cpPhone.value = d?.cp_no_hp || '';
    const countryId = d?.country_id || indonesia?.id || '';
    $('#ge-country').value = countryId ? String(countryId) : '';
    syncProvince(countryId, d?.province_id, d?.city_id);
    $('#ge-entry').showModal();
  }
  $('#ge-new').onclick = () => openEntry(null);

  ef.addEventListener('submit', async e => {
    e.preventDefault();
    const cityId = $('#ge-city').value, provId = $('#ge-province').value, countryId = $('#ge-country').value;
    const body = {
      nama: ef.elements.name.value.trim(),
      tanggal_lahir: ef.elements.dob.value || null,
      gender: ef.elements.gender.value || null,
      region_id: Number(cityId || provId || countryId) || null,
      cp_nama: ef.elements.cpName.value.trim() || null,
      cp_no_hp: ef.elements.cpPhone.value.trim() || null,
    };
    if (!body.nama) { toast('Nama wajib diisi.'); return; }
    try {
      const json = editing
        ? await api('PUT', '/entry/' + editing.id, body)
        : await api('POST', '/entry', body);
      upsert(json.talent);
      $('#ge-entry').close();
      toast(editing ? 'Entry updated.' : 'Entry created. Tambahkan platform lewat tombol +.');
      render();
    } catch (err) { toast(err.message); }
  });

  // ---------- Dialog platform ----------
  const pfForm = $('#ge-platform-form');
  const platformSelect = $('#ge-platform-select');
  platformSelect.innerHTML = D.platforms.map(p =>
    `<option value="${p.enum}">${esc(p.label)}</option>`).join('');

  function drawRatecard(enumName, rates = {}) {
    const p = D.platforms.find(x => x.enum === enumName);
    $('#ge-ratecard').innerHTML = (p?.rates || []).map(r =>
      `<label>${esc(r.label)}<input name="rate_${r.column}" type="number" min="0" value="${rates[r.column] ?? ''}"></label>`).join('');
  }

  // Kategori: utama -> sub (sub wajib bila utama punya sub)
  function fillMain(sel, value) {
    sel.innerHTML = '<option value="">Select category</option>' +
      D.categories.map(c => `<option value="${c.id}">${esc(c.name)}</option>`).join('');
    if (value) sel.value = String(value);
  }
  function fillSub(mainSel, subSel, value) {
    const main = D.categories.find(c => c.id === Number(mainSel.value));
    subSel.innerHTML = '<option value="">Select subcategory</option>' +
      (main?.subs || []).map(s => `<option value="${s.id}">${esc(s.name)}</option>`).join('');
    subSel.disabled = !main || main.subs.length === 0;
    if (value) subSel.value = String(value);
  }
  pfForm.querySelectorAll('[data-cat]').forEach(sel =>
    sel.addEventListener('change', () => fillSub(sel, pfForm.elements[sel.dataset.cat])));
  fillMain(pfForm.elements.cat1); fillMain(pfForm.elements.cat2);
  fillSub(pfForm.elements.cat1, pfForm.elements.sub1);
  fillSub(pfForm.elements.cat2, pfForm.elements.sub2);

  function setCategoryPair(mainSel, subSel, leafId) {
    if (!leafId) { mainSel.value = ''; fillSub(mainSel, subSel); return; }
    const main = D.categories.find(c => c.id === leafId || c.subs.some(s => s.id === leafId));
    if (!main) { mainSel.value = ''; fillSub(mainSel, subSel); return; }
    mainSel.value = String(main.id);
    fillSub(mainSel, subSel, main.id === leafId ? '' : leafId);
  }
  const leafOf = (mainSel, subSel) => subSel.value || mainSel.value || null;

  function openPlatform(talent, existing) {
    platformCtx = { talent, existing: existing || null };
    pfForm.reset();
    $('#ge-platform-title').textContent = existing ? 'Edit platform' : 'Add platform';
    $('#ge-platform-who').textContent = talent.nama;
    const taken = talent.platforms.map(p => p.platform);
    [...platformSelect.options].forEach(o =>
      o.disabled = taken.includes(o.value) && o.value !== existing?.platform);
    platformSelect.value = existing?.platform ||
      D.platforms.find(p => !taken.includes(p.enum))?.enum || 'instagram';
    platformSelect.disabled = Boolean(existing);
    pfForm.elements.username.value = existing?.username || '';
    pfForm.elements.link.value = existing?.link || '';
    pfForm.elements.followers.value = existing?.followers ?? '';
    pfForm.elements.er.value = existing?.er ?? '';
    pfForm.elements.notes.value = existing?.catatan || '';
    $('#ge-tier').value = tierOf(existing?.followers);
    drawRatecard(platformSelect.value, existing?.rates || {});
    setCategoryPair(pfForm.elements.cat1, pfForm.elements.sub1, existing?.category_ids?.[0]);
    setCategoryPair(pfForm.elements.cat2, pfForm.elements.sub2, existing?.category_ids?.[1]);
    $('#ge-platform').showModal();
  }
  platformSelect.addEventListener('change', () => drawRatecard(platformSelect.value));
  $('#ge-followers').addEventListener('input', e => $('#ge-tier').value = tierOf(e.target.value));

  pfForm.addEventListener('submit', async e => {
    e.preventDefault();
    const enumName = platformSelect.value;
    const p = D.platforms.find(x => x.enum === enumName);
    const rates = {};
    (p?.rates || []).forEach(r => {
      const v = pfForm.elements['rate_' + r.column]?.value;
      rates[r.column] = v === '' || v === undefined ? null : Number(v);
    });
    const categoryIds = [
      leafOf(pfForm.elements.cat1, pfForm.elements.sub1),
      leafOf(pfForm.elements.cat2, pfForm.elements.sub2),
    ].filter(Boolean).map(Number);
    const body = {
      platform: enumName,
      username: pfForm.elements.username.value.trim(),
      link: pfForm.elements.link.value.trim() || null,
      followers: pfForm.elements.followers.value === '' ? null : Number(pfForm.elements.followers.value),
      er: pfForm.elements.er.value === '' ? null : Number(pfForm.elements.er.value),
      catatan: pfForm.elements.notes.value.trim() || null,
      rates,
      category_ids: categoryIds,
    };
    if (!body.username) { toast('Username wajib diisi.'); return; }
    try {
      const json = await api('POST', '/entry/' + platformCtx.talent.id + '/platform', body);
      upsert(json.talent);
      $('#ge-platform').close();
      toast('Platform saved.');
      render();
    } catch (err) { toast(err.message); }
  });

  // ---------- Aksi baris + konfirmasi ----------
  let confirmAction = null;
  function confirm(title, text, fn) {
    $('#ge-confirm-title').textContent = title;
    $('#ge-confirm-text').textContent = text;
    confirmAction = fn;
    $('#ge-confirm').showModal();
  }
  $('#ge-confirm-ok').onclick = async () => {
    const fn = confirmAction; confirmAction = null;
    $('#ge-confirm').close();
    if (fn) await fn();
  };

  $('#ge-rows').addEventListener('click', e => {
    const edit = e.target.closest('[data-edit]');
    const add = e.target.closest('[data-add]');
    const pf = e.target.closest('[data-pf]');
    const del = e.target.closest('[data-del]');
    const restore = e.target.closest('[data-restore]');
    if (edit) {
      const d = data.find(x => x.id === Number(edit.dataset.edit));
      if (d) openEntry(d);
    } else if (add) {
      const d = data.find(x => x.id === Number(add.dataset.add));
      if (d) openPlatform(d, null);
    } else if (pf) {
      const [id, enumName] = pf.dataset.pf.split(':');
      const d = data.find(x => x.id === Number(id));
      const existing = d?.platforms.find(p => p.platform === enumName);
      if (d && existing) openPlatform(d, existing);
    } else if (del || restore) {
      const d = data.find(x => x.id === Number((del || restore).dataset.del || (del || restore).dataset.restore));
      if (!d) return;
      confirm(
        del ? 'Move to inactive?' : 'Restore talent?',
        d.nama,
        async () => {
          try {
            const json = await api('POST', '/entry/' + d.id + '/toggle-active');
            upsert(json.talent);
            toast(del ? 'Talent deactivated.' : 'Talent restored.');
            render();
          } catch (err) { toast(err.message); }
        });
    }
  });

  document.querySelectorAll('[data-close]').forEach(b =>
    b.addEventListener('click', () => b.closest('dialog')?.close()));

  render();
})();
