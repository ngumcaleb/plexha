<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Plexha' }} | Plexha — Discover Buea</title>
    <meta name="description" content="{{ $description ?? 'Discover local businesses, discounts, internships, scholarships, training and events in Buea, Cameroon.' }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $ogTitle ?? $title ?? 'Plexha — Discover Buea' }}">
    <meta property="og:description" content="{{ $ogDescription ?? $description ?? 'Discover local businesses, discounts and opportunities in Buea.' }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage ?? asset('images/plexa-share.png') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $ogTitle ?? $title ?? 'Plexha' }}">
    <meta name="twitter:description" content="{{ $ogDescription ?? $description ?? 'Discover local businesses, discounts and opportunities in Buea.' }}">
    <link rel="icon" type="image/png" href="{{ asset('images/plexha-app-icon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/plexa.css') }}">
</head>
@php($studentApp = auth()->check() && auth()->user()->role->value === 'student')
@php($businessApp = auth()->check() && auth()->user()->role->value === 'business')
@php($publicHome = request()->routeIs('public.home'))
@php($publicPage = request()->routeIs('public.*') && ! $studentApp)
@php($studentUnread = $studentApp ? auth()->user()->notifications()->unread()->count() : 0)
@php($studentHomeActive = request()->routeIs('student.dashboard', 'public.home'))
@php($studentDiscoverActive = request()->routeIs('student.discover', 'public.explore', 'public.listings.show', 'public.businesses.show'))
@php($studentSavedActive = request()->routeIs('student.saved'))
<body class="{{ $studentApp ? 'student-app-shell' : ($publicPage ? 'public-social-shell'.($publicHome ? ' public-home-shell' : '') : '') }}">
    @if ($studentApp)
        <header class="student-app-header">
            <div class="student-app-header__inner">
                <a href="{{ route('student.dashboard') }}" class="brand"><x-brand /></a>
                <span class="student-app-location"><span aria-hidden="true">⌖</span> Buea, Cameroon</span>
                <nav class="student-app-desktop-nav" aria-label="Main navigation"><a class="{{ $studentHomeActive ? 'is-active' : '' }}" href="{{ route('student.dashboard') }}">Home</a><a class="{{ $studentDiscoverActive ? 'is-active' : '' }}" href="{{ route('student.discover') }}">Discover</a><a class="{{ $studentSavedActive ? 'is-active' : '' }}" href="{{ route('student.saved') }}">Saved</a></nav>
                <div class="student-app-header__actions"><a href="{{ route('student.notifications.index') }}" class="student-icon-button" aria-label="Notifications"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4" /></svg>@if ($studentUnread)<span class="student-notification-dot">{{ $studentUnread > 9 ? '9+' : $studentUnread }}</span>@endif</a><a href="{{ route('student.profile') }}" class="student-avatar" aria-label="Your profile">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</a><form method="POST" action="{{ route('student.logout') }}" class="student-app-logout-form">@csrf<button type="submit" class="student-icon-button" aria-label="Sign out" title="Sign out"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3m9-8h6a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-6" /></svg></button></form></div>
            </div>
        </header>
    @elseif ($publicPage)
        <header class="discovery-topbar">
            <div class="discovery-topbar__inner">
                <a href="{{ route('public.home') }}" class="brand"><x-brand /></a>
                <div class="discovery-topbar__location" aria-label="Your discovery area: Buea, Cameroon">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2.2"/></svg>
                    <span><strong>Buea</strong><small>Cameroon</small></span>
                </div>
                <nav class="discovery-topbar__nav" aria-label="Main navigation">
                    <a class="{{ $publicHome ? 'is-active' : '' }}" href="{{ route('public.home') }}">Home</a>
                    <a class="{{ request()->routeIs('public.explore', 'public.listings.show', 'public.businesses.show') ? 'is-active' : '' }}" href="{{ route('public.explore') }}">Explore</a>
                    <a class="{{ request()->query('type') === 'opportunity' ? 'is-active' : '' }}" href="{{ route('public.explore', ['type' => 'opportunity']) }}">Opportunities</a>
                </nav>
                @if ($businessApp)
                    <a class="discovery-topbar__account" href="{{ route('business.dashboard') }}">My business</a>
                @elseif (auth()->check() && auth()->user()->isAdmin())
                    <a class="discovery-topbar__account" href="{{ route('admin.dashboard') }}">Admin</a>
                @else
                    <a class="discovery-topbar__account" href="{{ route('portal.login') }}">Sign in</a>
                @endif
            </div>
        </header>
    @else
    <header class="site-header">
        <div class="container site-header__inner">
            <a href="{{ route('public.home') }}" class="brand"><x-brand /></a>
            <nav class="nav">
                <a href="{{ route('public.home') }}" class="nav__link {{ request()->routeIs('public.home') ? 'nav__link--active' : '' }}">Home</a>
                <a href="{{ route('public.explore') }}" class="nav__link {{ request()->routeIs('public.explore') ? 'nav__link--active' : '' }}">Explore</a>
                @if ($businessApp)
                    <a href="{{ route('business.dashboard') }}" class="nav__link">Business portal</a>
                @else
                    <a href="{{ route('student.login') }}" class="nav__link">Student sign in</a>
                    <a href="{{ route('business.login') }}" class="btn btn--secondary btn--sm">Business portal</a>
                @endif
            </nav>
        </div>
    </header>
    @endif

    <main>
        {{ $slot }}
    </main>

    @if (!$studentApp)<footer class="site-footer">
        <div class="container">
            <div class="row row--between">
                <div class="stack stack--sm">
                    <a href="{{ route('public.home') }}" class="brand"><x-brand /></a>
                    <p class="small">Discover local businesses, discounts and meaningful opportunities in {{ config('plexa.city') }}.</p>
                </div>
                <div class="row small">
                    <a href="{{ route('public.home') }}">Home</a>
                    <a href="{{ route('public.explore') }}">Explore</a>
                    <a href="{{ auth()->check() && auth()->user()->isAdmin() && auth()->user()->isActive() ? route('admin.dashboard') : route('admin.login') }}">Admin portal</a>
                </div>
            </div>
            <hr style="border:0;border-top:1px solid rgba(255,255,255,0.12);margin:24px 0">
            <p class="small">© {{ date('Y') }} Plexha. Listings are submitted by businesses and reviewed before publication.</p>
        </div>
    </footer>@else
        <nav class="student-bottom-nav" aria-label="App navigation"><a class="{{ $studentHomeActive ? 'is-active' : '' }}" href="{{ route('student.dashboard') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z" /></svg><span>Home</span></a><a href="{{ route('student.discover') }}" class="{{ $studentDiscoverActive ? 'is-active' : '' }}"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5" /></svg><span>Discover</span></a><a href="{{ route('student.saved') }}" class="{{ $studentSavedActive ? 'is-active' : '' }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.8 8.8c0 5.2-8.8 11-8.8 11s-8.8-5.8-8.8-11A4.8 4.8 0 0 1 12 6a4.8 4.8 0 0 1 8.8 2.8Z" /></svg><span>Saved</span></a><a class="{{ request()->routeIs('student.profile') ? 'is-active' : '' }}" href="{{ route('student.profile') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0" /></svg><span>Profile</span></a></nav>
    @endif
    @if ($publicPage)
        <nav class="discovery-bottom-nav" aria-label="Discovery navigation">
            <a class="{{ $publicHome ? 'is-active' : '' }}" href="{{ route('public.home') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg><span>Home</span></a>
            <a class="{{ request()->routeIs('public.explore', 'public.listings.show', 'public.businesses.show') ? 'is-active' : '' }}" href="{{ route('public.explore') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg><span>Explore</span></a>
            <a class="{{ request()->query('type') === 'opportunity' ? 'is-active' : '' }}" href="{{ route('public.explore', ['type' => 'opportunity']) }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19V5m0 14h16M7 15l4-4 3 2 5-6"/></svg><span>Opportunities</span></a>
            <a href="{{ $businessApp ? route('business.dashboard') : (auth()->check() && auth()->user()->isAdmin() ? route('admin.dashboard') : route('portal.login')) }}"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg><span>{{ $businessApp || (auth()->check() && auth()->user()->isAdmin()) ? 'My portal' : 'Sign in' }}</span></a>
        </nav>
    @endif
</body>
</html>
