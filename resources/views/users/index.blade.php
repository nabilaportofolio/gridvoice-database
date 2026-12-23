@extends('layouts.gridvoice')
@section('title', 'User Management')
@push('page-styles')
<link rel="stylesheet" href="{{ asset('assets/gridvoice/gridvoice-users.css') . '?v=2' }}">
<style>.gvu-avatar{overflow:hidden}.gvu-avatar img{width:100%;height:100%;object-fit:cover;display:block;border-radius:50%}</style>
@endpush
@section('content')
<section id="gv-users" class="gvu" data-assets="{{ asset('assets/gridvoice') }}">
  <header class="gvu-heading"><div><h1>User Management</h1><p>Manage user accounts and access permissions.</p></div><button class="gvu-primary" type="button" id="gvu-create">＋ Create New User</button></header>
  <section class="gvu-panel">
    <div class="gvu-toolbar"><div class="gvu-tabs" role="group" aria-label="User status"><button type="button" data-status="Active" aria-pressed="true">Active <span></span></button><button type="button" data-status="Inactive" aria-pressed="false">Inactive <span></span></button></div><div class="gvu-tools"><label class="gvu-search"><svg viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4 4"/></svg><input id="gvu-search" type="search" aria-label="Search by username or email" placeholder="Search username or email"></label><div class="gvu-filter"><button class="gvu-secondary" id="gvu-filter-toggle" type="button" aria-expanded="false"><svg viewBox="0 0 24 24"><path d="M4 7h16M7 12h10m-7 5h4"/></svg> Filter</button><div id="gvu-filter-panel" class="gvu-pop" hidden><label for="gvu-position-filter">Role</label><select id="gvu-position-filter"><option value="">All roles</option></select><button class="gvu-text" id="gvu-reset" type="button">Reset filter</button></div></div></div></div>
    <div class="gvu-table-scroll"><table><thead><tr><th><button type="button" data-sort="name">Username <span>↕</span></button></th><th><button type="button" data-sort="email">Email <span>↕</span></button></th><th>Role</th><th id="gvu-date-heading">Created Date</th><th>Action</th></tr></thead><tbody id="gvu-body"></tbody></table></div>
    <footer class="gvu-table-footer"><span id="gvu-count"></span><div class="gvu-pagination"><button type="button" id="gvu-prev" aria-label="Previous page">‹</button><span id="gvu-page">1</span><button type="button" id="gvu-next" aria-label="Next page">›</button></div></footer>
  </section>
  <p class="gvu-note">Akun asli dari database · perubahan tersimpan.</p><p id="gvu-result" role="status" class="gvu-result" hidden></p>
  <dialog id="gvu-dialog" class="gvu-dialog"><form id="gvu-form" autocomplete="off"><header><div><h2 id="gvu-form-title">Create New User</h2><p id="gvu-form-sub">Set account details and access.</p></div><button class="gvu-close" type="button" data-close aria-label="Close">×</button></header><div class="gvu-form-fields"><label>Username<input id="gvu-name" required maxlength="100" placeholder="Enter username"></label><label>Role<select id="gvu-position" required><option value="">Select role</option></select></label><label>Nama lengkap<input id="gvu-fullname" maxlength="150" placeholder="Nama lengkap (opsional)"></label><label>Email<input id="gvu-email" type="email" required placeholder="name@example.com"></label><div class="gvu-passwords" id="gvu-password-fields"><label>Password<div class="gvu-password"><input id="gvu-password" type="password" autocomplete="new-password" minlength="8"><button type="button" data-eye="gvu-password" aria-label="Show password">Show</button></div></label><label id="gvu-repeat-label">Re-type password<div class="gvu-password"><input id="gvu-repeat" type="password" autocomplete="new-password" minlength="8"><button type="button" data-eye="gvu-repeat" aria-label="Show confirmation password">Show</button></div></label></div><p class="gvu-error" id="gvu-error" role="alert" hidden></p></div><footer><button class="gvu-secondary" type="button" data-close>Cancel</button><button class="gvu-primary" type="submit" id="gvu-submit">Submit</button></footer></form></dialog>
  <dialog id="gvu-confirm" class="gvu-dialog gvu-confirm"><h2 id="gvu-confirm-title"></h2><p id="gvu-confirm-text"></p><div class="gvu-confirm-actions"><button type="button" class="gvu-secondary" id="gvu-cancel-confirm">Cancel</button><button type="button" class="gvu-primary" id="gvu-do-confirm">Confirm</button></div></dialog>
</section>
@endsection
@push('page-scripts')
<script defer src="{{ asset('assets/gridvoice/gridvoice-page-chrome.js') }}"></script>
<script>window.GridVoiceUsersData = {{ \Illuminate\Support\Js::from(['users' => $usersData, 'roles' => $rolesData, 'currentUserId' => $currentUserId, 'canManage' => $canManage]) }};</script>
<script defer src="{{ asset('assets/gridvoice/gridvoice-users.js') . '?v=2' }}"></script>
@endpush
