<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Sign in | Plexha</title>
    <link rel="stylesheet" href="{{ asset('css/plexa.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/plexha-app-icon.png') }}">
</head>
<body class="portal-auth-page">
    <div class="portal-auth-wrap">
        <a href="{{ route('public.home') }}" class="brand"><x-brand /></a>
        <x-ui.card>
            <div class="stack">
                <div class="stack stack--sm">
                    <span class="eyebrow">Student and business access</span>
                    <h1>Welcome back</h1>
                    <p class="muted">Sign in once. We’ll take you to the right Plexha space for your account.</p>
                </div>
                @if (session('status'))
                    <div class="alert alert--success">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert--error">{{ $errors->first() }}</div>
                @endif
                <form method="POST" action="{{ route('portal.login.attempt') }}" class="stack">
                    @csrf
                    <x-ui.field label="Email" name="email" type="email" :required="true" :value="old('email')" />
                    <x-ui.field label="Password" name="password" type="password" :required="true" />
                    <label class="row small" style="gap:8px"><input type="checkbox" name="remember" value="1"> Remember me</label>
                    <x-ui.button type="submit" block>Sign in</x-ui.button>
                </form>
                <p class="small muted">Administrator? <a href="{{ route('admin.login') }}">Use the admin sign-in</a></p>
            </div>
        </x-ui.card>
        <p class="small muted">New to Plexha?</p>
        <div class="row row--center small">
            <a href="{{ route('student.register') }}">Create a student account</a>
            <span aria-hidden="true">·</span>
            <a href="{{ route('business.register') }}">Register a business</a>
        </div>
        <p class="small"><a href="{{ route('public.home') }}">← Back to Plexha</a></p>
    </div>
</body>
</html>
