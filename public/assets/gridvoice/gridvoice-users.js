(() => {
  'use strict';
  const root = document.querySelector('#gv-users');
  if (!root || !window.GridVoiceUsersData) return;
  const $ = id => document.getElementById('gvu-' + id);
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const BASE = location.pathname.startsWith('/public/') ? '/public' : '';
  let users = window.GridVoiceUsersData.users.slice();
  const roles = window.GridVoiceUsersData.roles;
  const currentUserId = window.GridVoiceUsersData.currentUserId;
  let status = 'Active', page = 1, sort = '', dir = 1, mode = '', current = null, confirmAction = null;
  const size = 5;
  const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const icons = { edit: '<path d="m15 5 4 4M4 20l4-.8L20 7l-4-4L4 15z"/>', deactivate: '<path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v5m4-5v5"/>', restore: '<path d="M4 10a8 8 0 1 1 1 7M4 4v6h6"/>', delete: '<path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v5m4-5v5"/>' };
  const action = (u, k, label) => `<button type="button" class="gvu-action ${['deactivate', 'delete'].includes(k) ? 'danger' : ''}" data-action="${k}" data-id="${u.id}" title="${label}" aria-label="${label} ${esc(u.username)}"><svg viewBox="0 0 24 24" aria-hidden="true">${icons[k]}</svg></button>`;
  const initials = u => esc((u.nama_lengkap || u.username).split(/\s+/).map(x => x[0]).slice(0, 2).join('').toUpperCase());

  async function api(method, url, body) {
    const res = await fetch(BASE + url, {
      method,
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
      body: body ? JSON.stringify(body) : undefined,
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
      const first = data.errors ? Object.values(data.errors)[0]?.[0] : null;
      throw new Error(first || data.message || ('Gagal (' + res.status + ')'));
    }
    return data;
  }

  // Isi pilihan role dari tabel roles.
  $('position').innerHTML = '<option value="">Select role</option>' +
    roles.map(r => `<option value="${r.id}">${esc(r.name)}</option>`).join('');
  $('position-filter').innerHTML = '<option value="">All roles</option>' +
    roles.map(r => `<option value="${esc(r.name)}">${esc(r.name)}</option>`).join('');

  function render() {
    const q = $('search').value.trim().toLowerCase(), pos = $('position-filter').value;
    const st = u => u.is_active ? 'Active' : 'Inactive';
    let list = users.filter(u => st(u) === status && (!pos || u.role === pos) &&
      [u.username, u.nama_lengkap || '', u.email || ''].some(x => x.toLowerCase().includes(q)));
    if (sort) list.sort((a, b) => dir * String(a[sort] || '').localeCompare(String(b[sort] || '')));
    const pages = Math.max(1, Math.ceil(list.length / size));
    page = Math.min(page, pages);
    root.querySelectorAll('[data-status]').forEach(b => {
      b.setAttribute('aria-pressed', String(b.dataset.status === status));
      b.querySelector('span').textContent = users.filter(u => st(u) === b.dataset.status).length;
    });
    $('date-heading').textContent = 'Created Date';
    $('body').innerHTML = list.slice((page - 1) * size, page * size).map(u => `<tr><td><div class="gvu-person"><span class="gvu-avatar">${u.has_photo && u.photo_url ? `<img src="${esc(u.photo_url)}" alt="">` : initials(u)}</span>${esc(u.username)}${u.id === currentUserId ? ' (you)' : ''}</div></td><td class="gvu-email">${esc(u.email || '—')}</td><td><span class="gvu-role ${!u.role ? 'neutral' : ''}">${esc(u.role || '—')}</span></td><td>${esc((u.created_at || '').split('-').reverse().join('-'))}</td><td><div class="gvu-actions">${status === 'Active' ? action(u, 'edit', 'Edit') + action(u, 'deactivate', 'Deactivate') : action(u, 'restore', 'Restore') + action(u, 'delete', 'Delete')}</div></td></tr>`).join('') || '<tr><td colspan="5" class="gvu-empty">No users found.</td></tr>';
    $('count').textContent = list.length ? `Showing ${(page - 1) * size + 1}–${Math.min(page * size, list.length)} of ${list.length} users` : '0 users';
    $('page').textContent = `${page} / ${pages}`;
    $('prev').disabled = page <= 1;
    $('next').disabled = page >= pages;
  }

  function notice(s) { $('result').textContent = s; $('result').hidden = false; }
  function filter(open) { $('filter-panel').hidden = !open; $('filter-toggle').setAttribute('aria-expanded', String(open)); }

  function open(k, u) {
    mode = k; current = u || null;
    $('form').reset(); $('error').hidden = true;
    $('form-title').textContent = k === 'edit' ? 'Edit User' : 'Create New User';
    $('form-sub').textContent = 'Set account details and access.';
    $('submit').textContent = k === 'edit' ? 'Save changes' : 'Submit';
    $('name').value = u?.username || '';
    $('fullname').value = u?.nama_lengkap || '';
    $('email').value = u?.email || '';
    $('position').value = u ? String(u.role_id) : '';
    $('password').required = k === 'create';
    $('repeat').required = k === 'create';
    $('password').placeholder = k === 'edit' ? 'Leave blank to keep current' : 'Enter password';
    $('repeat').placeholder = 'Repeat password';
    root.querySelectorAll('[data-eye]').forEach(b => { document.getElementById(b.dataset.eye).type = 'password'; b.textContent = 'Show'; });
    $('dialog').showModal();
  }

  $('create').onclick = () => open('create');
  root.querySelectorAll('[data-close]').forEach(b => b.onclick = () => { $('form').reset(); $('dialog').close(); });
  $('dialog').addEventListener('close', () => { $('password').value = ''; $('repeat').value = ''; });
  root.querySelectorAll('[data-eye]').forEach(b => b.onclick = () => {
    const el = document.getElementById(b.dataset.eye);
    el.type = el.type === 'password' ? 'text' : 'password';
    b.textContent = el.type === 'password' ? 'Show' : 'Hide';
  });
  root.querySelectorAll('[data-status]').forEach(b => b.onclick = () => { status = b.dataset.status; page = 1; render(); });
  $('search').addEventListener('input', () => { page = 1; render(); });
  $('position-filter').addEventListener('change', () => { page = 1; render(); });
  $('filter-toggle').onclick = () => filter($('filter-panel').hidden);
  $('reset').onclick = () => { $('search').value = ''; $('position-filter').value = ''; page = 1; render(); };
  $('prev').onclick = () => { if (page > 1) { page--; render(); } };
  $('next').onclick = () => { page++; render(); };
  root.querySelectorAll('[data-sort]').forEach(b => b.onclick = () => {
    const key = b.dataset.sort === 'name' ? 'username' : 'email';
    if (sort === key) dir = -dir; else { sort = key; dir = 1; }
    render();
  });

  $('form').onsubmit = async e => {
    e.preventDefault();
    const pw = $('password').value, repeat = $('repeat').value;
    let error = pw !== repeat ? 'Passwords do not match.' : (pw && pw.length < 8 ? 'Use at least 8 characters.' : '');
    if (error) { $('error').textContent = error; $('error').hidden = false; return; }
    const body = {
      username: $('name').value.trim(),
      nama_lengkap: $('fullname').value.trim() || null,
      email: $('email').value.trim() || null,
      role_id: Number($('position').value),
    };
    if (pw) { body.password = pw; body.password_confirmation = repeat; }
    $('submit').disabled = true;
    try {
      const data = mode === 'create'
        ? await api('POST', '/users', body)
        : await api('PUT', '/users/' + current.id, body);
      const i = users.findIndex(u => u.id === data.user.id);
      if (i >= 0) users[i] = data.user; else users.push(data.user);
      status = data.user.is_active ? 'Active' : 'Inactive';
      notice(mode === 'create' ? 'User created.' : 'User updated.');
      $('form').reset(); $('dialog').close(); page = 1; render();
    } catch (err) {
      $('error').textContent = err.message; $('error').hidden = false;
    } finally {
      $('submit').disabled = false;
    }
  };

  $('body').onclick = e => {
    const b = e.target.closest('[data-action]');
    if (!b) return;
    const u = users.find(x => x.id === Number(b.dataset.id)), k = b.dataset.action;
    if (!u) return;
    if (k === 'edit') { open(k, u); return; }
    const titles = { deactivate: 'Move user to Inactive?', restore: 'Restore user to Active?', delete: 'Delete user?' };
    $('confirm-title').textContent = titles[k];
    $('confirm-text').textContent = u.username + (k === 'delete' ? ' — akun dihapus (soft delete).' : '');
    confirmAction = async () => {
      try {
        if (k === 'delete') {
          await api('DELETE', '/users/' + u.id);
          users = users.filter(x => x.id !== u.id);
          notice('User deleted.');
        } else {
          const data = await api('POST', '/users/' + u.id + '/toggle-active');
          const i = users.findIndex(x => x.id === u.id);
          users[i] = data.user;
          notice(k === 'deactivate' ? 'User deactivated.' : 'User restored.');
        }
        render();
      } catch (err) {
        notice(err.message);
      }
    };
    $('confirm').showModal();
  };
  $('cancel-confirm').onclick = () => { $('confirm').close(); confirmAction = null; };
  $('do-confirm').onclick = async () => { const fn = confirmAction; confirmAction = null; $('confirm').close(); if (fn) await fn(); };

  render();
})();
