<x-layout.portal portal="business" title="Applications">
    <div class="section-head"><div><span class="eyebrow">{{ $listing->opportunityDetails?->opportunity_type?->label() ?? 'Opportunity' }}</span><h2>{{ $listing->title }}</h2><p class="muted">Student applications submitted through Plexha.</p></div><a class="btn btn--secondary btn--sm" href="{{ route('business.listings.show', $listing->id) }}">Back to listing</a></div>
    @if ($applications->isNotEmpty())
        <div class="stack">
            @foreach ($applications as $application)
                <article class="card portal-form-card stack stack--sm">
                    <div class="row row--between"><div><h3>{{ $application->applicant_name }}</h3><a href="mailto:{{ $application->applicant_email }}">{{ $application->applicant_email }}</a><p class="small muted">{{ $application->phone }} · Applied {{ $application->created_at->format('d M Y, H:i') }}</p></div><x-ui.badge variant="cobalt">{{ ucfirst($application->status) }}</x-ui.badge></div>
                    @if ($application->answers)
                        <dl class="portal-facts">
                            @foreach (['experience' => 'Experience', 'institution' => 'Institution', 'course' => 'Course or programme', 'year_of_study' => 'Year of study', 'availability' => 'Availability'] as $key => $label)
                                @if (!empty($application->answers[$key]))<div><dt>{{ $label }}</dt><dd style="white-space:pre-line">{{ $application->answers[$key] }}</dd></div>@endif
                            @endforeach
                        </dl>
                    @endif
                    <div><strong>Motivation and relevant details</strong><p style="white-space:pre-line;margin-top:6px">{{ $application->cover_letter }}</p></div>
                    @if ($application->resume_url)<a href="{{ $application->resume_url }}" target="_blank" rel="noopener noreferrer nofollow">Open CV or portfolio ↗</a>@endif
                </article>
            @endforeach
        </div>
        {{ $applications->links('components.ui.pagination') }}
    @else
        <x-ui.empty title="No applications yet" description="Applications from students will show here when they apply." />
    @endif
</x-layout.portal>
