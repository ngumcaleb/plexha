<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex, nofollow"><title>Create account | Plexha {{ ucfirst($portal) }}</title><link rel="stylesheet" href="{{ asset('css/plexa.css') }}"><link rel="icon" type="image/png" href="{{ asset('images/plexha-app-icon.png') }}"></head>
<body class="portal-auth-page"><div class="portal-auth-wrap portal-auth-wrap--wide"><a href="{{ route('public.home') }}" class="brand"><x-brand /></a>
    <x-ui.card><div class="stack"><div class="stack stack--sm"><span class="eyebrow">{{ ucfirst($portal) }} portal</span><h1>Create your account</h1><p class="muted">Verify your email after registration to keep your account secure.</p></div>
        @if ($errors->any())<div class="alert alert--error"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="POST" action="{{ route($portal.'.register.store') }}" class="stack">@csrf<input type="hidden" name="role" value="{{ $portal }}">
            <div class="grid grid--2"><x-ui.field label="Your name" name="name" :required="true" :value="old('name')" /><x-ui.field label="Email" name="email" type="email" :required="true" :value="old('email')" /><x-ui.field label="Password" name="password" type="password" :required="true" help="Use at least 8 characters." /><x-ui.field label="Confirm password" name="password_confirmation" type="password" :required="true" /></div>
            @if ($portal === 'business')
                <hr class="divider"><h2>Business details</h2>
                <div class="grid grid--2"><x-ui.field label="Business name" name="business_name" :required="true" :value="old('business_name')" /><x-ui.field label="Category" name="business_category_id" type="select" :required="true" :options="$categories->pluck('name', 'id')->all()" :value="old('business_category_id')" /><x-ui.field label="Business email" name="business_email" type="email" :value="old('business_email')" help="Leave blank to use your account email." /><x-ui.field label="Phone" name="business_phone" type="tel" :value="old('business_phone')" /><x-ui.field label="Address" name="business_address" :value="old('business_address')" /></div>
                <x-ui.field label="About the business" name="business_description" type="textarea" :value="old('business_description')" /><p class="small muted">New businesses are reviewed before their listings can appear publicly.</p>
            @else <p class="small muted">Add your institution and course from your profile after signing in.</p>@endif
            <x-ui.button type="submit" block>Create account</x-ui.button>
        </form>
    </div></x-ui.card>
    <p class="small muted">Already registered? <a href="{{ route($portal.'.login') }}">Sign in</a></p>
    <p class="small"><a href="{{ route('public.home') }}">← Back to Plexha</a> · <a href="{{ route($portal === 'student' ? 'business.register' : 'student.register') }}">Create a {{ $portal === 'student' ? 'business' : 'student' }} account</a></p>
</div></body></html>
