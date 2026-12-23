
<header class="gv-navbar">

    <div class="gv-nav-left">

        <button type="button"
                class="gv-icon-button"
                id="gv-toggle"
                aria-label="Toggle sidebar"
                aria-controls="gv-sidebar"
                aria-expanded="true">
            <svg>
                <use href="{{ asset('assets/gridvoice/icons.svg') }}#menu"/>
            </svg>
        </button>

        <a href="{{ url('/dashboard-preview') }}" class="gv-top-brand">
            <img src="{{ asset('assets/gridvoice/gridvoice-logo.png') }}" alt="GridVoice">
        </a>

        <span class="gv-breadcrumb">
            @if(request()->is('profile-preview'))
                Account / Profile
            @elseif(request()->is('entry-preview'))
                Talent workspace / Entry
            @elseif(request()->is('database'))
                Talent workspace / Database
            @elseif(request()->is('users-preview'))
                User Management
            @else
                Talent workspace
            @endif
        </span>

    </div>

    <div class="gv-nav-right">

        <div class="gv-profile-wrap">

            <button type="button"
                    class="gv-profile"
                    id="gv-profile"
                    aria-expanded="false"
                    aria-controls="gv-profile-menu">

                <span class="gv-avatar">@if(\App\Http\Controllers\ProfilePhotoController::hasPhoto(auth()->user()))<img src="{{ route('profile.photo') }}" alt="Foto profil" style="width:100%;height:100%;object-fit:cover;border-radius:50%;display:block;">@else{{ collect(explode(' ', auth()->user()->nama_lengkap ?: auth()->user()->username))->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('') }}@endif</span>

                <span class="gv-profile-copy">
                    <strong>{{ auth()->user()->nama_lengkap ?: auth()->user()->username }}</strong>
                    <small>{{ auth()->user()->role?->role_name }}</small>
                </span>

                <svg class="gv-chevron">
                    <use href="{{ asset('assets/gridvoice/icons.svg') }}#chevron"/>
                </svg>

            </button>

            <div id="gv-profile-menu" class="gv-dropdown" hidden>

                @if(\Illuminate\Support\Facades\Route::has('profile.preview'))

                    <a href="{{ route('profile.preview') }}"
                       class="gv-profile-link"
                       style="display:block;padding:10px;border-radius:6px;font-size:15px;"
                       @if(request()->routeIs('profile.preview'))
                           aria-current="page"
                       @endif>
                        My profile
                    </a>

                @else

                    <button type="button" data-preview="Profile">
                        My profile
                    </button>

                @endif

                <button type="button" data-logout>
                    Logout
                </button>

            </div>

        </div>

    </div>

</header>
