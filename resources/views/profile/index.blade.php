@extends('layouts.gridvoice')
@section('title', 'Profile')
@push('page-styles')
    <link rel="stylesheet" href="{{ asset('assets/gridvoice/gridvoice-profile.css') }}">
@endpush
@section('content')
<div class="gv-account" id="gv-account">
    <div class="gv-account-heading flex flex-wrap items-end justify-between gap-4">
        <div><a class="gv-account-back" href="{{ url('/dashboard-preview') }}"><span aria-hidden="true">←</span> Overview</a><h1>My profile<span>.</span></h1><p>Manage your personal account and password.</p></div>
        <span class="gv-account-demo"><i></i> Account preview</span>
    </div>
    <div class="gv-account-banner">
        <div class="gv-account-orbits" aria-hidden="true"><i></i><i></i><i></i></div>
        <div class="gv-account-banner-copy">
            <span class="gv-account-kicker"><i></i> Your GridVoice identity</span>
            <div class="gv-account-identity flex items-center gap-4">
                <div class="gv-account-avatar" aria-hidden="true">GG</div>
                <div><h2>Giacomo<br class="gv-account-name-break"> Guilizzoni<span>.</span></h2><p>giacomo@gmail.com</p><span class="gv-account-role"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-12V5l-8-3-8 3v5c0 8 8 12 8 12z"/><path d="m9 12 2 2 4-4"/></svg> Entry access</span></div>
            </div>
        </div>
        <div class="gv-account-art gv-collab" aria-hidden="true">
            <div class="gv-collab-halo"></div><div class="gv-collab-orbit"></div>
            <div class="gv-collab-frame gv-collab-team"><img src="{{ asset('assets/gridvoice/profile-creator-team.webp') }}" alt=""><span>Creator team</span></div>
            <div class="gv-collab-frame gv-collab-vlogger"><img src="{{ asset('assets/gridvoice/profile-creator-vlogger.webp') }}" alt=""><span>KOL / Creator</span></div>
            <span class="gv-collab-play"><svg viewBox="0 0 24 24"><path d="m9 5 11 7-11 7z" fill="currentColor" stroke="none"/></svg></span>
            <span class="gv-account-art-tag"><span>01</span> Create. Connect. Collaborate.</span>
        </div>
    </div>
    <div class="gv-account-grid grid gap-6">
        <section class="gv-account-panel" aria-labelledby="gv-account-info">
            <div class="gv-account-section-top"><span class="gv-account-section-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/></svg></span><span class="gv-account-lock-label"><svg viewBox="0 0 24 24"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg> Read-only</span></div>
            <h2 id="gv-account-info">Account information</h2><p class="gv-account-sub">Your details are managed by the administrator.</p>
            <dl class="gv-account-details">
                <div><dt>Username</dt><dd>Giacomo Guilizzoni</dd></div>
                <div><dt><label for="gv-profile-position">Jabatan / Position</label></dt><dd><div class="gv-position-wrap"><select id="gv-profile-position" class="gv-profile-position" disabled aria-describedby="gv-position-hint"><option value="Jabatan" selected>Jabatan</option><option value="Superadmin">Superadmin</option><option value="Admin">Admin</option><option value="Manager">Manager</option><option value="Staff">Staff</option></select><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></div><p class="gv-position-hint" id="gv-position-hint">Managed by administrator.</p></dd></div>
                <div><dt>Email</dt><dd>giacomo@gmail.com</dd></div>
                <div><dt>Privileges</dt><dd><label class="gv-account-access"><input type="radio" name="profilePrivileges" value="entry" checked disabled> Entry</label></dd></div>
            </dl>
            <div class="gv-account-notice"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-8h.01"/></svg><p>Only your password can be changed here. Contact your administrator to update other account information.</p></div>
        </section>
        <section class="gv-account-panel gv-account-security" aria-labelledby="gv-account-security">
            <div class="gv-account-section-top"><span class="gv-account-section-icon orange"><svg viewBox="0 0 24 24"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3m4 5v2"/></svg></span></div>
            <h2 id="gv-account-security">Change password</h2><p class="gv-account-sub">Choose a new password for your account.</p>
            <form id="gv-password-form" method="post" novalidate autocomplete="off">
                <div class="gv-account-field"><label for="gv-new-password">New password <span>*</span></label><div class="gv-account-input"><input id="gv-new-password" type="password" autocomplete="new-password" required minlength="6" placeholder="Enter new password" aria-describedby="gv-password-hint gv-new-error"><button type="button" data-gv-eye="gv-new-password" aria-label="Show new password" aria-pressed="false"><svg viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="gv-eye-slash" d="m3 3 18 18" hidden/></svg></button></div><p class="gv-account-hint" id="gv-password-hint">Minimum 6 characters.</p><p class="gv-account-error" id="gv-new-error" hidden></p></div>
                <div class="gv-account-field"><label for="gv-repeat-password">Re-type password <span>*</span></label><div class="gv-account-input"><input id="gv-repeat-password" type="password" autocomplete="new-password" required minlength="6" placeholder="Repeat new password" aria-describedby="gv-repeat-error"><button type="button" data-gv-eye="gv-repeat-password" aria-label="Show confirmation password" aria-pressed="false"><svg viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="gv-eye-slash" d="m3 3 18 18" hidden/></svg></button></div><p class="gv-account-error" id="gv-repeat-error" hidden></p></div>
                <div class="gv-account-checks" aria-live="polite"><span id="gv-check-length"><i>✓</i> At least 6 characters</span><span id="gv-check-match"><i>✓</i> Passwords match</span></div>
                <div id="gv-password-result" class="gv-account-result" role="status" hidden></div>
                <div class="gv-account-actions flex flex-wrap items-center gap-3"><button type="submit" id="gv-password-save" disabled>Save changes <span aria-hidden="true">↗</span></button><span>Preview only · No password is stored.</span></div>
                <noscript><p>Enable JavaScript to test this preview form.</p></noscript>
            </form>
        </section>
    </div>
</div>
@endsection
@push('page-scripts')
<script defer src="{{ asset('assets/gridvoice/gridvoice-profile.js') }}"></script>
@endpush
