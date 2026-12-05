<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign In | GridVoice</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('assets/gridvoice/gridvoice-auth.css') }}">
    <script src="{{ asset('assets/gridvoice/gridvoice-auth.js') }}" defer></script>
    <script src="{{ asset('assets/gridvoice/gridvoice-photo-orbit.js') }}" defer></script>
</head>
<body class="gv-auth font-sans antialiased">
    <main class="gv-auth-shell">
        <section class="gv-auth-visual" aria-label="GridVoice creator workspace">
            <div class="gv-blob" aria-hidden="true"></div>
            <div class="gv-ambient gv-ambient-one" aria-hidden="true"></div><div class="gv-ambient gv-ambient-two" aria-hidden="true"></div>
            <header class="gv-visual-header"><span class="gv-edition"><i></i> The creator ecosystem</span><span>01 / ACCESS</span></header>
            <div class="gv-visual-title"><h2>Creators.<br>Connected.</h2><p>Where influence meets opportunity.</p></div>
            <div class="gv-stage gv-photo-stage" id="gv-stage" aria-label="Interactive creator photo carousel" tabindex="0" aria-describedby="gv-orbit-hint">
                <div class="gv-orbit-ring" aria-hidden="true"></div>
                <div class="gv-stage-shadow" aria-hidden="true"></div>
                <div class="gv-orbit-track">
                    <figure class="gv-orbit-item" data-subject="Creator team"><img src="{{ asset('assets/gridvoice/creator-team.webp') }}" alt="Two content creators working together at a desk" draggable="false"><figcaption>Creator team</figcaption></figure>
                    <figure class="gv-orbit-item" data-subject="Creator gear"><img src="{{ asset('assets/gridvoice/creator-tripod.webp') }}" alt="Camera on a flexible tripod" draggable="false"><figcaption>Creator gear</figcaption></figure>
                    <figure class="gv-orbit-item" data-subject="YouTuber"><img src="{{ asset('assets/gridvoice/creator-vlogger.webp') }}" alt="Smiling video creator holding a camera" draggable="false"><figcaption>YouTuber</figcaption></figure>
                </div>
                <span class="gv-float-tag gv-float-kol"><span>✳</span> KOL</span>
                <span class="gv-float-tag gv-float-video"><span>▷</span> YouTuber</span>
                <span class="gv-float-tag gv-float-social"><span>◎</span> Influencer</span>
            </div>
            <div class="gv-visual-bottom">
                <div><strong>One creator network.</strong><p>Discover, organize and connect with your talent database.</p></div>
                <div class="gv-motion-dock" aria-label="3D illustration controls">
                    <button id="gv-motion-toggle" type="button" aria-label="Pause rotation" aria-pressed="false"><svg viewBox="0 0 24 24"><path d="M9 5v14M15 5v14"/></svg></button>
                    <button id="gv-motion-reset" type="button" aria-label="Reset rotation"><svg viewBox="0 0 24 24"><path d="M4 10a8 8 0 1 1 2 8M4 4v6h6"/></svg></button>
                    <span id="gv-orbit-hint">Drag to rotate</span>
                </div>
            </div>
        </section>
        <section class="gv-auth-pane flex flex-col" aria-labelledby="gv-login-title">
            <header class="gv-auth-top flex items-center justify-between">
                <img src="{{ asset('assets/gridvoice/gridvoice-logo.png') }}" alt="GridVoice" class="gv-auth-logo">
                <span class="gv-auth-top-label">Database / Access</span>
            </header>
            <div class="gv-auth-content w-full">
                <div class="gv-auth-kicker"><span></span> YOUR WORKSPACE</div>
                <h1 id="gv-login-title">Welcome back<span>.</span></h1>
                <p class="gv-auth-sub">Sign in to start your session.</p>
                @if ($errors->any())
                    <div class="gv-auth-server-error" role="alert">{{ $errors->first() }}</div>
                @endif
                <form id="gv-login-form" class="gv-auth-form" method="POST" action="{{ $loginAction ?? url('/login-preview') }}" data-preview="{{ isset($loginAction) ? 'false' : 'true' }}" data-dashboard="{{ url('/dashboard-preview') }}" novalidate>
                    @csrf
                    <div class="gv-auth-field">
                        <label for="gv-username">Username <span>*</span></label>
                        <div class="gv-auth-input-wrap">
                            <svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5"/><path d="M5 20v-2a7 7 0 0 1 14 0v2"/></svg>
                            <input id="gv-username" name="username" type="text" placeholder="Enter your username" autocomplete="username" value="{{ old('username') }}" required aria-describedby="gv-username-error">
                        </div>
                        <p class="gv-auth-error" id="gv-username-error" aria-live="polite" hidden>Username is required.</p>
                    </div>
                    <div class="gv-auth-field">
                        <label for="gv-password">Password <span>*</span></label>
                        <div class="gv-auth-input-wrap">
                            <svg aria-hidden="true" viewBox="0 0 24 24"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/></svg>
                            <input id="gv-password" name="password" type="password" placeholder="Enter your password" autocomplete="current-password" required aria-describedby="gv-password-error">
                            <button id="gv-password-toggle" type="button" class="gv-auth-eye" aria-label="Show password" aria-pressed="false"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/><path class="gv-eye-slash" d="M3 3l18 18"/></svg></button>
                        </div>
                        <p class="gv-auth-error" id="gv-password-error" aria-live="polite" hidden>Password is required.</p>
                    </div>
                    <div class="gv-auth-options flex items-center justify-between gap-3">
                        <label class="gv-auth-remember"><input name="remember" type="checkbox" value="1"> Remember Me</label>
                        <a href="{{ $forgotUrl ?? '#' }}" @if(!isset($forgotUrl)) data-auth-next="Forgot Password" @endif>I forgot my password</a>
                    </div>
                    <button type="submit" class="gv-auth-submit w-full font-semibold">Sign In <span aria-hidden="true">↗</span></button>
                    <div id="gv-auth-status" class="gv-auth-status" role="status" hidden></div>
                    <a id="gv-auth-preview-link" class="gv-auth-preview-link" href="{{ url('/dashboard-preview') }}" hidden>Open Dashboard preview ↗</a>
                </form>
                <div class="gv-auth-register">New to GridVoice? <a href="{{ $registerUrl ?? '#' }}" @if(!isset($registerUrl)) data-auth-next="Register" @endif>Register a new access</a></div>
            </div>
            <footer class="gv-auth-footer"><span>GridVoice Database</span><span>Frontend preview · 01</span></footer>
        </section>
    </main>
</body>
</html>
