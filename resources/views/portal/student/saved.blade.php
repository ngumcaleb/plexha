<x-layout.student-app title="Saved">
    <div class="student-page-heading"><span class="eyebrow">Your shortlist</span><h1>Saved</h1><p>Keep the places and opportunities you want to come back to.</p></div>
    @if ($listings->isNotEmpty())<div class="grid grid--cards">@foreach ($listings as $listing)<div class="stack stack--sm"><x-listing.card :listing="$listing" /><form method="POST" action="{{ route('student.saved.destroy', $listing->id) }}">@csrf @method('DELETE')<button class="student-save-button" type="submit">Remove from saved</button></form></div>@endforeach</div>{{ $listings->links('components.ui.pagination') }}
    @else<x-ui.empty title="Nothing saved yet" description="When you find an offer or opportunity you like, tap the save button and it will be waiting here." label="Discover Plexha" :href="route('student.discover')" />@endif
</x-layout.student-app>
