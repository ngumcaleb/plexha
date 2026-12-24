@php
$preferences = $profile?->preferences ?? [];
$selectedInterests = old('interests', $preferences['interests'] ?? []);
$notificationSettings = $preferences['notification_settings'] ?? [];
$initialStep = (int) old('onboarding_step', 1);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Get started | Plexha</title>
    <link rel="stylesheet" href="{{ asset('css/plexa.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/plexha-app-icon.png') }}">
</head>
<body class="student-onboarding-page">
    <header class="student-onboarding-header"><a href="{{ route('student.dashboard') }}" class="brand"><x-brand /></a><span class="student-onboarding-location">⌖ Buea, Cameroon</span><form method="POST" action="{{ route('student.onboarding.complete') }}">@csrf<button class="student-onboarding-skip" type="submit" name="skip" value="1">Skip for now</button></form></header>
    <main class="student-onboarding-main" data-onboarding-wizard data-initial-step="{{ $initialStep }}">
        <div class="student-onboarding-card">
            <div class="student-onboarding-progress"><div class="student-onboarding-progress__meta"><span data-onboarding-label>Step 1 of 4</span><span>About a minute</span></div><div class="student-onboarding-progress__track"><span data-onboarding-progress></span></div></div>
            @if ($errors->any())<div class="alert alert--error" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <form method="POST" action="{{ route('student.onboarding.complete') }}" class="student-onboarding-form">
                @csrf<input type="hidden" name="onboarding_step" value="{{ $initialStep }}" data-onboarding-current>
                <section class="student-onboarding-screen" data-onboarding-screen="1">
                    <div class="student-onboarding-illustration" aria-hidden="true"><span>✦</span><span>⌕</span><span>↗</span></div>
                    <span class="eyebrow">Welcome to Plexha</span><h1>Good things are closer than you think.</h1>
                    <p>Find student offers, career opportunities, and events around Buea. Let’s make your home feed feel like yours.</p>
                    <button class="btn btn--primary student-onboarding-next" type="button" data-onboarding-next>Let’s go <span aria-hidden="true">→</span></button>
                </section>
                <section class="student-onboarding-screen" data-onboarding-screen="2">
                    <span class="eyebrow">A little about you</span><h1>What are you studying?</h1><p>This helps us surface useful local opportunities. You can skip any field.</p>
                    <div class="student-onboarding-fields"><label class="field"><span class="label">School or institution</span><input class="input" type="text" name="institution" maxlength="160" value="{{ old('institution', $profile?->institution) }}" placeholder="e.g. University of Buea">@error('institution')<span class="error-text">{{ $message }}</span>@enderror</label>
                        <label class="field"><span class="label">Course or programme</span><input class="input" type="text" name="course" maxlength="160" value="{{ old('course', $profile?->course) }}" placeholder="e.g. Computer Science">@error('course')<span class="error-text">{{ $message }}</span>@enderror</label>
                        <label class="field"><span class="label">Year of study <span class="muted">· optional</span></span><select class="select" name="year_of_study"><option value="">Choose your year</option>@foreach (['1' => 'Year 1', '2' => 'Year 2', '3' => 'Year 3', '4' => 'Year 4', '5+' => 'Year 5 or above', 'graduate' => 'Graduate student'] as $year => $label)<option value="{{ $year }}" @selected(old('year_of_study', $profile?->year_of_study) === $year)>{{ $label }}</option>@endforeach</select>@error('year_of_study')<span class="error-text">{{ $message }}</span>@enderror</label>
                    </div>
                    <div class="student-onboarding-actions"><button class="btn btn--ghost" type="button" data-onboarding-back>Back</button><button class="btn btn--primary" type="button" data-onboarding-next>Continue <span aria-hidden="true">→</span></button></div>
                </section>
                <section class="student-onboarding-screen" data-onboarding-screen="3">
                    <span class="eyebrow">Choose what matters</span><h1>What do you want to find?</h1><p>Pick a few interests. We’ll use them to shape your Home feed.</p>
                    <div class="student-interest-grid">@foreach ($categories as $category)<label class="student-interest-option"><input type="checkbox" name="interests[]" value="{{ $category->slug }}" @checked(in_array($category->slug, $selectedInterests, true))><span class="student-interest-option__check">✓</span><span class="student-interest-option__initial">{{ strtoupper(substr($category->name, 0, 1)) }}</span><span class="student-interest-option__name">{{ $category->name }}</span></label>@endforeach</div>
                    @error('interests')<span class="error-text">{{ $message }}</span>@enderror @error('interests.*')<span class="error-text">{{ $message }}</span>@enderror
                    <div class="student-onboarding-actions"><button class="btn btn--ghost" type="button" data-onboarding-back>Back</button><button class="btn btn--primary" type="button" data-onboarding-next>Continue <span aria-hidden="true">→</span></button></div>
                </section>
                <section class="student-onboarding-screen" data-onboarding-screen="4">
                    <div class="student-onboarding-illustration student-onboarding-illustration--bell" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4" /></svg></div>
                    <span class="eyebrow">Stay in the loop</span><h1>Only the updates you want.</h1><p>Choose what Plexha should let you know about. You can change these any time in your profile.</p>
                    <div class="student-notification-options">
                        @foreach (['new_listings' => ['New listings', 'Offers and opportunities matching your interests'], 'expiry_reminders' => ['Ending soon', 'A reminder before something you saved expires'], 'announcements' => ['Plexha updates', 'Occasional news about the app'] ] as $key => [$label, $description])
                            <label class="student-notification-option"><span><strong>{{ $label }}</strong><small>{{ $description }}</small></span><input type="hidden" name="notification_settings[{{ $key }}]" value="0"><input type="checkbox" name="notification_settings[{{ $key }}]" value="1" @checked(old('notification_settings.'.$key, $notificationSettings[$key] ?? true))></label>
                        @endforeach
                    </div>
                    <div class="student-onboarding-actions"><button class="btn btn--ghost" type="button" data-onboarding-back>Back</button><button class="btn btn--primary" type="submit">Show me Plexha <span aria-hidden="true">→</span></button></div>
                </section>
            </form>
        </div>
        <p class="student-onboarding-footnote">Your details stay private. You can update your profile and preferences any time.</p>
    </main>
    <script>
        (() => {
            const wizard = document.querySelector('[data-onboarding-wizard]');
            const screens = [...wizard.querySelectorAll('[data-onboarding-screen]')];
            const progress = wizard.querySelector('[data-onboarding-progress]');
            const label = wizard.querySelector('[data-onboarding-label]');
            const current = wizard.querySelector('[data-onboarding-current]');
            let step = Math.min(4, Math.max(1, Number(wizard.dataset.initialStep) || 1));
            document.body.classList.add('student-onboarding-js');
            const render = () => {
                screens.forEach(screen => screen.hidden = Number(screen.dataset.onboardingScreen) !== step);
                progress.style.width = `${step * 25}%`;
                label.textContent = `Step ${step} of ${screens.length}`;
                current.value = step;
            };
            wizard.querySelectorAll('[data-onboarding-next]').forEach(button => button.addEventListener('click', () => { step = Math.min(4, step + 1); render(); window.scrollTo({ top: 0, behavior: 'smooth' }); }));
            wizard.querySelectorAll('[data-onboarding-back]').forEach(button => button.addEventListener('click', () => { step = Math.max(1, step - 1); render(); window.scrollTo({ top: 0, behavior: 'smooth' }); }));
            render();
        })();
    </script>
</body>
</html>
