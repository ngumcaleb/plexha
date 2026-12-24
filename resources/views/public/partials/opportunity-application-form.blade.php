<x-ui.card>
    <div class="stack">
        <span class="pub-eyebrow">{{ $opportunity->opportunity_type->label() }} · Apply in Plexha</span>
        <h2 class="pub-apply-title">{{ $hasApplied ? 'Application received' : 'Apply for this opportunity' }}</h2>
        @if ($opportunity->organisation_name)<p>Applying to {{ $opportunity->organisation_name }} through {{ $listing->business->name }}.</p>@endif
        @if ($opportunity->eligibility)<div><strong>Eligibility and requirements</strong><p style="white-space:pre-line;margin-top:6px">{{ $opportunity->eligibility }}</p></div>@endif

        @if ($hasApplied)
            <div class="alert alert--success"><p>You have already applied. The business will review your application.</p></div>
        @elseif (auth()->check() && auth()->user()->role->value === 'student')
            <p class="small muted">Your name and email from your Plexha account will be shared with {{ $listing->business->name }}.</p>
            <form method="POST" action="{{ route('public.listings.apply', $listing->slug) }}" class="stack">
                @csrf
                <input type="hidden" name="opportunity_type" value="{{ $opportunity->opportunity_type->value }}">
                <div class="application-account-summary"><strong>{{ auth()->user()->name }}</strong><span>{{ auth()->user()->email }}</span></div>
                <x-ui.field label="Phone number" name="phone" type="tel" :required="true" :value="old('phone')" placeholder="e.g. +237 6XX XXX XXX" />

                @if (in_array($opportunity->opportunity_type, [\App\Enums\OpportunityType::Job, \App\Enums\OpportunityType::Internship], true))
                    <x-ui.field label="Relevant experience" name="experience" type="textarea" :value="old('experience')" placeholder="Tell them about skills or experience relevant to this role." />
                    <x-ui.field label="CV or portfolio link" name="resume_url" type="url" :value="old('resume_url')" placeholder="https://" help="Add a shareable link to your CV or portfolio." />
                @elseif (in_array($opportunity->opportunity_type, [\App\Enums\OpportunityType::Scholarship, \App\Enums\OpportunityType::Grant], true))
                    <x-ui.field label="Institution" name="institution" :required="true" :value="old('institution', auth()->user()->studentProfile?->institution)" />
                    <x-ui.field label="Course or programme" name="course" :required="true" :value="old('course', auth()->user()->studentProfile?->course)" />
                    <x-ui.field label="Year of study" name="year_of_study" :value="old('year_of_study', auth()->user()->studentProfile?->year_of_study)" />
                @elseif (in_array($opportunity->opportunity_type, [\App\Enums\OpportunityType::Training, \App\Enums\OpportunityType::Mentorship, \App\Enums\OpportunityType::Volunteer], true))
                    <x-ui.field label="Availability and schedule" name="availability" type="textarea" :required="true" :value="old('availability')" placeholder="When are you available?" />
                @endif

                <x-ui.field label="Motivation and relevant details" name="cover_letter" type="textarea" :required="true" :value="old('cover_letter')" placeholder="Tell the organisation why you are interested and how you meet the requirements." />
                @if ($errors->any())<div class="alert alert--error"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
                <x-ui.button type="submit">Send application</x-ui.button>
            </form>
        @elseif (auth()->check())
            <div class="application-signin-card"><p>Applications are for student accounts. Sign out and sign in with your student account to apply.</p><form method="POST" action="{{ route(auth()->user()->role->value.'.logout') }}">@csrf<button class="btn btn--secondary" type="submit">Sign out</button></form></div>
        @else
            <div class="application-signin-card"><p>Sign in with a student account to apply in Plexha.</p><a class="btn btn--primary" href="{{ route('student.login') }}">Student sign in to apply</a></div>
        @endif
    </div>
</x-ui.card>
