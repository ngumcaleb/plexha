<x-layout.app>
    <section class="pub-article" style="max-width:520px;margin:48px auto;">
        <span class="pub-eyebrow">Account recovery</span>
        <h1 style="font-size:28px;margin:10px 0 8px;">Reset your password</h1>
        <p class="pub-muted" style="margin-bottom:24px;">Choose a new password for your Plexha account.</p>

        <form method="POST" action="{{ route('password.update') }}" class="stack">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <x-ui.field name="email" label="Email address" type="email" :value="$email" required />

            <x-ui.field name="password" label="New password" type="password" required autocomplete="new-password" />

            <x-ui.field name="password_confirmation" label="Confirm new password" type="password" required autocomplete="new-password" />

            <button type="submit" class="btn btn--primary">Reset password</button>
        </form>
    </section>
</x-layout.app>
