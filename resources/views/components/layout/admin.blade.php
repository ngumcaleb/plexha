<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title ?? 'Admin' }} | Plexha Admin</title>
    <link rel="stylesheet" href="{{ asset('css/plexa.css') }}@if(file_exists(public_path('css/plexa.css')))?v={{ filemtime(public_path('css/plexa.css')) }}@endif">
    <link rel="icon" type="image/png" href="{{ asset('images/plexha-app-icon.png') }}">
</head>
<body>
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <a href="{{ route('admin.dashboard') }}" class="brand"><x-brand /></a>
            <nav class="admin-nav">
                @auth
                    @if (auth()->user()->can('view admin dashboard'))
                        <a href="{{ route('admin.dashboard') }}" class="admin-nav__link {{ request()->routeIs('admin.dashboard') ? 'admin-nav__link--active' : '' }}">Dashboard</a>
                    @endif
                    @if (auth()->user()->can('moderate businesses'))
                        <a href="{{ route('admin.businesses.index') }}" class="admin-nav__link {{ request()->routeIs('admin.businesses.*') ? 'admin-nav__link--active' : '' }}">
                            Businesses
                            @if ($pendingBusinesses ?? 0) <span class="admin-nav__count">{{ $pendingBusinesses }}</span> @endif
                        </a>
                    @endif
                    @if (auth()->user()->can('moderate listings'))
                        <a href="{{ route('admin.listings.index', ['status' => 'pending_review']) }}" class="admin-nav__link {{ request()->routeIs('admin.listings.*') ? 'admin-nav__link--active' : '' }}">
                            Listings
                            @if ($pendingListings ?? 0) <span class="admin-nav__count">{{ $pendingListings }}</span> @endif
                        </a>
                    @endif
                    @if (auth()->user()->can('feature listings'))
                        <a href="{{ route('admin.featured.index') }}" class="admin-nav__link {{ request()->routeIs('admin.featured.*') ? 'admin-nav__link--active' : '' }}">Featured</a>
                    @endif
                    @if (auth()->user()->can('moderate reports'))
                        <a href="{{ route('admin.reports.index') }}" class="admin-nav__link {{ request()->routeIs('admin.reports.*') ? 'admin-nav__link--active' : '' }}">
                            Reports
                            @if ($openReports ?? 0) <span class="admin-nav__count">{{ $openReports }}</span> @endif
                        </a>
                    @endif
                    @if (auth()->user()->can('manage categories'))
                        <a href="{{ route('admin.categories.index') }}" class="admin-nav__link {{ request()->routeIs('admin.categories.*') ? 'admin-nav__link--active' : '' }}">Categories</a>
                    @endif
                    @if (auth()->user()->can('manage users'))
                        <a href="{{ route('admin.users.index') }}" class="admin-nav__link {{ request()->routeIs('admin.users.*') ? 'admin-nav__link--active' : '' }}">Users</a>
                    @endif
                    @if (auth()->user()->can('manage settings'))
                        <a href="{{ route('admin.settings.index') }}" class="admin-nav__link {{ request()->routeIs('admin.settings.*') ? 'admin-nav__link--active' : '' }}">Settings</a>
                    @endif
                @endauth
            </nav>
            <div style="margin-top:auto" class="stack stack--sm">
                @auth
                    <div class="small" style="color:#9AA8C7">{{ auth()->user()->name }}<br>{{ auth()->user()->getRoleNames()->implode(', ') }}</div>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="btn btn--secondary btn--sm btn--block" type="submit">Sign out</button>
                    </form>
                @endauth
                <a href="{{ route('public.home') }}" class="small" style="color:#9AA8C7">View public site ↗</a>
            </div>
        </aside>
        <div class="admin-main">
            <div class="admin-topbar">
                <div>
                    <span class="eyebrow">Plexha Administration</span>
                    <h1 style="font-size:24px">{{ $title ?? 'Dashboard' }}</h1>
                </div>
                {{ $topbar ?? '' }}
            </div>
            @if (session('status'))
                <div class="alert alert--success" style="margin-bottom:20px">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert--error" style="margin-bottom:20px">
                    <ul style="padding-left:18px;margin:0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            {{ $slot }}
        </div>
    </div>
</body>
</html>
