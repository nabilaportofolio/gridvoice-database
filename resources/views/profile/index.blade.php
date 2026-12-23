@extends('layouts.gridvoice')
@section('title', 'Profile')
@push('page-styles')
    <link rel="stylesheet" href="{{ asset('assets/gridvoice/gridvoice-profile.css') . '?v=2' }}">
@endpush
@section('content')
<div class="gv-account" id="gv-account">
    <header class="gv-account-heading">
        <div><a class="gv-account-back" href="{{ url('/dashboard-preview') }}">← Overview</a><h1>My profile</h1><p>Manage your account information and password.</p></div>
    </header>
    <section class="gv-account-banner" aria-label="Account summary">
        <div class="gv-account-identity">
            <div class="gv-account-avatar">@if(\App\Http\Controllers\ProfilePhotoController::hasPhoto($user))<img src="{{ route('profile.photo') }}" alt="Foto profil {{ $user->nama_lengkap ?: $user->username }}">@else<span class="gv-account-avatar-initials">{{ collect(explode(' ', $user->nama_lengkap ?: $user->username))->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('') }}</span>@endif</div>
            <div class="gv-account-name"><h2>{{ $user->nama_lengkap ?: $user->username }}</h2><p>{{ $user->email }}</p><span class="gv-account-role">{{ $user->role?->role_name }}</span>
                <details class="gv-photo-settings" @if($errors->profilePhoto->any() || session('profile_photo_success')) open @endif>
                    <summary>Ganti foto profil</summary>
                    <form class="gv-photo-form" method="post" action="{{ route('profile.photo.update') }}" enctype="multipart/form-data">
                        @csrf
                        <label class="gv-photo-label" for="gv-photo-file">Foto (JPG, PNG, atau WebP, maks 2 MB)</label>
                        <input id="gv-photo-file" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
                        <div class="gv-photo-preview" id="gv-photo-preview" hidden><img id="gv-photo-image" alt="Pratinjau foto profil"><span>Pratinjau</span></div>
                        @error('photo', 'profilePhoto')<p class="gv-account-error" role="alert">{{ $message }}</p>@enderror
                        @if(session('profile_photo_success'))<p class="gv-photo-success" role="status">{{ session('profile_photo_success') }}</p>@endif
                        <div class="gv-account-actions"><button type="submit">Simpan foto</button></div>
                    </form>
                </details>
            </div>
        </div>
        <div class="gv-account-summary"><span>Role</span><strong>{{ $user->role?->role_name }}</strong></div>
    </section>
    <div class="gv-account-grid grid gap-6">
        <section class="gv-account-panel" aria-labelledby="gv-account-info">
            <div class="gv-account-section-top"><span class="gv-account-section-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 21v-2a7 7 0 0 1 14 0v2"/></svg></span><span class="gv-account-lock-label"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg> Read-only</span></div>
            <h2 id="gv-account-info">Account information</h2><p class="gv-account-sub">Username dan role dikelola administrator.</p>
            <dl class="gv-account-details">
                <div><dt>Username</dt><dd>{{ $user->username }}</dd></div>
                <div><dt>Role</dt><dd>{{ $user->role?->role_name }}</dd></div>
                <div><dt>Email</dt><dd>{{ $user->email }}</dd></div>
                
            </dl>
            <form id="gv-info-form" method="post" autocomplete="off">
                <div class="gv-account-field"><label for="gv-info-name">Nama lengkap</label><div class="gv-account-input"><input id="gv-info-name" type="text" maxlength="150" value="{{ $user->nama_lengkap }}"></div></div>
                <div class="gv-account-field"><label for="gv-info-email">Email</label><div class="gv-account-input"><input id="gv-info-email" type="email" maxlength="150" value="{{ $user->email }}"></div></div>
                <div id="gv-info-result" class="gv-account-result" role="status" hidden></div>
                <div class="gv-account-actions flex flex-wrap items-center gap-3"><button type="submit" id="gv-info-save">Save changes</button></div>
            </form>


        </section>
        <section class="gv-account-panel gv-account-security" aria-labelledby="gv-account-security">
            <div class="gv-account-section-top"><span class="gv-account-section-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg></span></div>
            <h2 id="gv-account-security">Change password</h2><p class="gv-account-sub">Choose a new password for your account.</p>
            <form id="gv-password-form" method="post" novalidate autocomplete="off">
                <div class="gv-account-field"><label for="gv-current-password">Current password <span>*</span></label><div class="gv-account-input"><input id="gv-current-password" type="password" autocomplete="current-password" required placeholder="Enter current password"></div><p class="gv-account-error" id="gv-current-error" hidden></p></div><div class="gv-account-field"><label for="gv-new-password">New password <span>*</span></label><div class="gv-account-input"><input id="gv-new-password" type="password" autocomplete="new-password" required minlength="8" placeholder="Enter new password" aria-describedby="gv-password-hint gv-new-error"><button type="button" data-gv-eye="gv-new-password" aria-label="Show new password" aria-pressed="false"><svg viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="gv-eye-slash" d="m3 3 18 18" hidden/></svg></button></div><p class="gv-account-hint" id="gv-password-hint">Minimum 8 characters.</p><p class="gv-account-error" id="gv-new-error" hidden></p></div>
                <div class="gv-account-field"><label for="gv-repeat-password">Re-type password <span>*</span></label><div class="gv-account-input"><input id="gv-repeat-password" type="password" autocomplete="new-password" required minlength="8" placeholder="Repeat new password" aria-describedby="gv-repeat-error"><button type="button" data-gv-eye="gv-repeat-password" aria-label="Show confirmation password" aria-pressed="false"><svg viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="gv-eye-slash" d="m3 3 18 18" hidden/></svg></button></div><p class="gv-account-error" id="gv-repeat-error" hidden></p></div>
                <div class="gv-account-checks" aria-live="polite"><span id="gv-check-length"><i>✓</i> At least 8 characters</span><span id="gv-check-match"><i>✓</i> Passwords match</span></div>
                <div id="gv-password-result" class="gv-account-result" role="status" hidden></div>
                <div class="gv-account-actions flex flex-wrap items-center gap-3"><button type="submit" id="gv-password-save" disabled>Save changes</button><span></span></div>
                <noscript><p>Enable JavaScript to validate this form.</p></noscript>
            </form>
        </section>
    </div>
</div>
@endsection
@push('page-scripts')
<script defer src="{{ asset('assets/gridvoice/gridvoice-page-chrome.js') }}"></script>
<script defer src="{{ asset('assets/gridvoice/gridvoice-profile.js') . '?v=2' }}"></script>
@endpush
