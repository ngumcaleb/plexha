<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Discover Buea' }} — Plexha</title>
    <meta name="description" content="{{ $description ?? 'Discover local businesses, student discounts, internships, scholarships and events in Buea, Cameroon.' }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $ogTitle ?? $title ?? 'Plexha — Discover Buea' }}">
    <meta property="og:description" content="{{ $ogDescription ?? $description ?? 'Discover local businesses, discounts and opportunities in Buea.' }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage ?? asset('images/plexa-share.png') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $ogTitle ?? $title ?? 'Plexha — Discover Buea' }}">
    <meta name="twitter:description" content="{{ $ogDescription ?? $description ?? 'Discover local businesses and opportunities in Buea.' }}">
    <link rel="icon" type="image/png" href="{{ asset('images/plexha-app-icon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/plexa.css') }}@if(file_exists(public_path('css/plexa.css')))?v={{ filemtime(public_path('css/plexa.css')) }}@endif">
</head>
@php
    $home = request()->routeIs('public.home');
    $explore = request()->routeIs('public.explore', 'public.listings.show', 'public.businesses.show');
    $user = auth()->user();
@endphp
<body class="plexha-public">
    <header class="pub-header">
        <div class="pub-header__inner">
            <a href="{{ route('public.home') }}" class="brand pub-brand" aria-label="Plexha home"><x-brand /></a>
            <div class="pub-header__place">
                <x-icon name="pin" :size="17" />
                <span><strong>Buea</strong>, Cameroon</span>
            </div>
            <nav class="pub-header__nav" aria-label="Main navigation">
                <a class="{{ $home ? 'is-active' : '' }}" href="{{ route('public.home') }}">Home</a>
                <a class="{{ $explore && ! request()->query('type') ? 'is-active' : '' }}" href="{{ route('public.explore') }}">Explore</a>
                <a class="{{ request()->query('type') === 'offer' ? 'is-active' : '' }}" href="{{ route('public.explore', ['type' => 'offer']) }}">Offers</a>
                <a class="{{ request()->query('type') === 'opportunity' ? 'is-active' : '' }}" href="{{ route('public.explore', ['type' => 'opportunity']) }}">Opportunities</a>
                <a class="{{ request()->query('type') === 'event' ? 'is-active' : '' }}" href="{{ route('public.explore', ['type' => 'event']) }}">Events</a>
            </nav>
            @if ($user && $user->role->value === 'business')
                <a class="pub-header__account" href="{{ route('business.dashboard') }}">Business portal</a>
            @elseif ($user && $user->isAdmin())
                <a class="pub-header__account" href="{{ route('admin.dashboard') }}">Admin portal</a>
            @elseif ($user && $user->role->value === 'student')
                <a class="pub-header__account pub-header__account--outline" href="{{ route('student.saved') }}">Saved</a>
            @else
                <a class="pub-header__account" href="{{ route('portal.login') }}">Sign in <x-icon name="arrow-right" :size="15" /></a>
            @endif
        </div>
        <nav class="pub-header__mobile-nav" aria-label="Browse navigation">
            <a class="{{ $home ? 'is-active' : '' }}" href="{{ route('public.home') }}">Home</a>
            <a class="{{ $explore && ! request()->query('type') ? 'is-active' : '' }}" href="{{ route('public.explore') }}">Explore</a>
            <a class="{{ request()->query('type') === 'offer' ? 'is-active' : '' }}" href="{{ route('public.explore', ['type' => 'offer']) }}">Offers</a>
            <a class="{{ request()->query('type') === 'opportunity' ? 'is-active' : '' }}" href="{{ route('public.explore', ['type' => 'opportunity']) }}">Opportunities</a>
            <a class="{{ request()->query('type') === 'event' ? 'is-active' : '' }}" href="{{ route('public.explore', ['type' => 'event']) }}">Events</a>
        </nav>
    </header>

    <main>{{ $slot }}</main>

    <footer class="pub-footer">
        <div class="pub-wrap">
            <div class="pub-footer__grid">
                <div>
                    <a href="{{ route('public.home') }}" class="brand pub-footer__brand"><x-brand /></a>
                    <p>A local discovery board for students and businesses in Buea. Every listing is reviewed before it goes live.</p>
                </div>
                <div>
                    <h3>Browse</h3>
                    <ul>
                        <li><a href="{{ route('public.home') }}">Home</a></li>
                        <li><a href="{{ route('public.explore') }}">All listings</a></li>
                        <li><a href="{{ route('public.explore', ['type' => 'offer']) }}">Offers &amp; discounts</a></li>
                        <li><a href="{{ route('public.explore', ['type' => 'opportunity']) }}">Opportunities</a></li>
                        <li><a href="{{ route('public.explore', ['type' => 'event']) }}">Events</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Get involved</h3>
                    <ul>
                        <li><a href="{{ route('student.register') }}">Student account</a></li>
                        <li><a href="{{ route('business.register') }}">List your business</a></li>
                        <li><a href="{{ route('portal.login') }}">Sign in</a></li>
                        @if ($user && $user->isAdmin() && $user->isActive())
                            <li><a href="{{ route('admin.dashboard') }}">Admin portal</a></li>
                        @else
                            <li><a href="{{ route('admin.login') }}">Admin portal</a></li>
                        @endif
                    </ul>
                </div>
            </div>
            <div class="pub-footer__bottom">
                <span>© {{ date('Y') }} Plexha · Buea, Cameroon</span>
                <span>Listings are submitted by local businesses and moderated by the Plexha team.</span>
            </div>
        </div>
    </footer>
</body>
</html>
