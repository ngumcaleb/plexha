<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Sign in | Plexha Admin</title>
    <link rel="stylesheet" href="{{ asset('css/plexa.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/plexha-app-icon.png') }}">
</head>
<body style="display:flex;align-items:center;justify-content:center;min-height:100vh;padding:24px">
    <div style="width:100%;max-width:420px" class="stack stack--lg">
        <div class="row" style="justify-content:center">
            <a href="{{ route('public.home') }}" class="brand"><x-brand /></a>
        </div>
        <x-ui.card>
            <div class="stack">
                <div class="stack stack--sm">
                    <span class="eyebrow">Administration</span>
                    <h1 style="font-size:24px">Sign in</h1>
                    <p class="small muted">This portal is for Plexha administrators and moderators.</p>
                </div>
                @if (session('status'))<x-ui.alert :message="session('status')" />@endif
                <form method="POST" action="{{ route('admin.login.attempt') }}" class="stack">
                    @csrf
                    <x-ui.field label="Email" name="email" type="email" :required="true" :value="old('email')" />
                    <x-ui.field label="Password" name="password" type="password" :required="true" />
                    <label class="row small" style="gap:8px;cursor:pointer"><input type="checkbox" name="remember" value="1"> Remember me</label>
                    <x-ui.button type="submit" block>Sign in</x-ui.button>
                </form>
            </div>
        </x-ui.card>
        <p class="small muted" style="text-align:center"><a href="{{ route('public.home') }}">← Back to public site</a></p>
    </div>
</body>
</html>
