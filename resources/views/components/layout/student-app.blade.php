@props(['title' => 'Plexha'])

@php
$unreadCount = auth()->user()->notifications()->unread()->count();
$currentRoute = request()->route()?->getName() ?? '';
$isDiscovery = in_array($currentRoute, ['student.discover', 'public.explore', 'public.listings.show', 'public.businesses.show'], true);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} | Plexha</title>
    <link rel="stylesheet" href="{{ asset('css/plexa.css') }}@if(file_exists(public_path('css/plexa.css')))?v={{ filemtime(public_path('css/plexa.css')) }}@endif"><link rel="icon" type="image/png" href="{{ asset('images/plexha-app-icon.png') }}">
</head>
<body class="student-app-shell">
    <header class="student-app-header">
        <div class="student-app-header__inner">
            <a href="{{ route('student.dashboard') }}" class="brand"><x-brand /></a>
            <span class="student-app-location"><span aria-hidden="true">⌖</span> Buea, Cameroon</span>
            <nav class="student-app-desktop-nav" aria-label="Main navigation">
                <a href="{{ route('student.dashboard') }}" class="{{ $currentRoute === 'student.dashboard' ? 'is-active' : '' }}">Home</a>
                <a href="{{ route('student.discover') }}" class="{{ $isDiscovery ? 'is-active' : '' }}">Discover</a>
                <a href="{{ route('student.saved') }}" class="{{ $currentRoute === 'student.saved' ? 'is-active' : '' }}">Saved</a>
            </nav>
            <div class="student-app-header__actions">
                <a href="{{ route('student.notifications.index') }}" class="student-icon-button" aria-label="Notifications">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4" /></svg>
                    @if ($unreadCount)<span class="student-notification-dot">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>@endif
                </a>
                <a href="{{ route('student.profile') }}" class="student-avatar" aria-label="Your profile">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</a>
                <form method="POST" action="{{ route('student.logout') }}" class="student-app-logout-form">
                    @csrf
                    <button type="submit" class="student-icon-button" aria-label="Sign out" title="Sign out">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3m9-8h6a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-6" /></svg>
                    </button>
                </form>
            </div>
        </div>
    </header>
    <main class="student-app-main"><div class="student-app-content">
        @if (session('status'))<div class="alert alert--success" style="margin-bottom:20px">{{ session('status') }}</div>@endif
        @if ($errors->any())<div class="alert alert--error" style="margin-bottom:20px"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        {{ $slot }}
    </div></main>
    <nav class="student-bottom-nav" aria-label="App navigation">
        <a href="{{ route('student.dashboard') }}" class="{{ $currentRoute === 'student.dashboard' ? 'is-active' : '' }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z" /></svg><span>Home</span></a>
        <a href="{{ route('student.discover') }}" class="{{ $isDiscovery ? 'is-active' : '' }}"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5" /></svg><span>Discover</span></a>
        <a href="{{ route('student.saved') }}" class="{{ $currentRoute === 'student.saved' ? 'is-active' : '' }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.8 8.8c0 5.2-8.8 11-8.8 11s-8.8-5.8-8.8-11A4.8 4.8 0 0 1 12 6a4.8 4.8 0 0 1 8.8 2.8Z" /></svg><span>Saved</span></a>
        <a href="{{ route('student.profile') }}" class="{{ $currentRoute === 'student.profile' ? 'is-active' : '' }}"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0" /></svg><span>Profile</span></a>
    </nav>
</body>
</html>
