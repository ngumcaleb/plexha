@props(['portal', 'title' => null])

@php
$isStudent = $portal === 'student';
$portalLabel = $isStudent ? 'Student space' : 'Business space';
$dashboardRoute = $portal.'.dashboard';
$current = request()->route()?->getName() ?? '';
$unread = auth()->user()->notifications()->unread()->count();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title ? $title.' | ' : '' }}{{ $portalLabel }} | Plexha</title>
    <link rel="stylesheet" href="{{ asset('css/plexa.css') }}@if(file_exists(public_path('css/plexa.css')))?v={{ filemtime(public_path('css/plexa.css')) }}@endif">
    <link rel="icon" type="image/png" href="{{ asset('images/plexha-app-icon.png') }}">
</head>
<body>
    <div class="portal-layout {{ $isStudent ? '' : 'portal-layout--business' }}">
        <aside class="portal-sidebar">
            <a href="{{ route('public.home') }}" class="brand"><x-brand /></a>
            <div class="portal-sidebar__identity"><span class="eyebrow">{{ $portalLabel }}</span><strong>{{ auth()->user()->name }}</strong>
                @if (!$isStudent && auth()->user()->business)<span class="small" style="color:#9AA8C7">{{ auth()->user()->business->name }}</span>@endif
            </div>
            <nav class="portal-nav">
                <a href="{{ route($dashboardRoute) }}" class="portal-nav__link {{ str_ends_with($current, '.dashboard') ? 'portal-nav__link--active' : '' }}">Overview</a>
                @if ($isStudent)
                    <a href="{{ route('student.saved') }}" class="portal-nav__link {{ $current === 'student.saved' ? 'portal-nav__link--active' : '' }}">Saved listings</a>
                @else
                    <a href="{{ route('business.listings.index') }}" class="portal-nav__link {{ str_starts_with($current, 'business.listings.') ? 'portal-nav__link--active' : '' }}">My listings</a>
                @endif
                <a href="{{ route($portal.'.profile') }}" class="portal-nav__link {{ $current === $portal.'.profile' ? 'portal-nav__link--active' : '' }}">Profile</a>
                <a href="{{ route($portal.'.notifications.index') }}" class="portal-nav__link {{ $current === $portal.'.notifications.index' ? 'portal-nav__link--active' : '' }}">Notifications @if ($unread)<span class="portal-nav__count">{{ $unread }}</span>@endif</a>
            </nav>
            <div class="portal-sidebar__footer"><a href="{{ route('public.explore') }}" class="portal-nav__link">Explore Plexha</a>
                <form method="POST" action="{{ route($portal.'.logout') }}">@csrf<button type="submit" class="btn btn--secondary btn--sm btn--block">Sign out</button></form>
            </div>
        </aside>
        <main class="portal-main">
            @unless ($isStudent)
                <header class="business-mobile-header">
                    <a href="{{ route('business.dashboard') }}" class="brand"><x-brand /></a>
                    <span class="business-mobile-header__name">{{ auth()->user()->business?->name ?? auth()->user()->name }}</span>
                    <div class="business-mobile-header__actions">
                        <a href="{{ route('business.notifications.index') }}" class="student-icon-button" aria-label="Notifications">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4" /></svg>
                            @if ($unread)<span class="student-notification-dot">{{ $unread > 9 ? '9+' : $unread }}</span>@endif
                        </a>
                        <form method="POST" action="{{ route('business.logout') }}">@csrf
                            <button type="submit" class="student-icon-button" aria-label="Sign out" title="Sign out">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3m9-8h6a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-6" /></svg>
                            </button>
                        </form>
                    </div>
                </header>
            @endunless
            <div class="portal-topbar"><div><span class="eyebrow">{{ $portalLabel }}</span><h1>{{ $title ?? 'Overview' }}</h1></div><a class="portal-brand-mobile brand" href="{{ route('public.home') }}"><x-brand /></a></div>
            @if (session('status'))<div class="alert alert--success" style="margin-bottom:20px">{{ session('status') }}</div>@endif
            @if ($errors->any())<div class="alert alert--error" style="margin-bottom:20px"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            {{ $slot }}
        </main>
    </div>
    @unless ($isStudent)
        <nav class="business-bottom-nav" aria-label="Business navigation">
            <a href="{{ route('business.dashboard') }}" class="{{ $current === 'business.dashboard' ? 'is-active' : '' }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 10h8V3H3zm10 11h8v-9h-8zM3 21h8v-9H3zm10-13h8V3h-8z" /></svg><span>Overview</span></a>
            <a href="{{ route('business.listings.index') }}" class="{{ str_starts_with($current, 'business.listings.') && $current !== 'business.listings.create' ? 'is-active' : '' }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16M4 12h16M4 19h16" /></svg><span>Listings</span></a>
            <a href="{{ route('business.listings.create') }}" class="business-bottom-nav__create {{ $current === 'business.listings.create' ? 'is-active' : '' }}"><span class="business-bottom-nav__plus" aria-hidden="true">+</span><span>Create</span></a>
            <a href="{{ route('business.profile') }}" class="{{ $current === 'business.profile' ? 'is-active' : '' }}"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0" /></svg><span>Profile</span></a>
        </nav>
    @endunless
</body>
</html>
