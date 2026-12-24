<div class="section-head"><div><span class="eyebrow">Updates</span><h2>Your notifications</h2><p class="muted">Review important changes to your account and listings.</p></div>
    @if ($notifications->getCollection()->contains(fn ($notification) => ! $notification->read_at))<form method="POST" action="{{ route($portal.'.notifications.read-all') }}">@csrf<button class="btn btn--secondary btn--sm" type="submit">Mark all as read</button></form>@endif
</div>
@if ($notifications->isNotEmpty())
    <div class="stack">@foreach ($notifications as $notification)
        <article class="card portal-notification {{ $notification->read_at ? '' : 'portal-notification--unread' }}"><div class="row row--between"><div><div class="row"><h3>{{ $notification->title }}</h3>@if (!$notification->read_at)<x-ui.badge variant="cobalt">New</x-ui.badge>@endif</div><p>{{ $notification->body }}</p><span class="small muted">{{ $notification->created_at->diffForHumans() }}</span>@if ($portal === 'business' && $notification->type === 'new_opportunity_application' && !empty($notification->data['listing_id']))<a class="small" href="{{ route('business.listings.applications', $notification->data['listing_id']) }}">View applications</a>@endif</div>
            @if (!$notification->read_at)<form method="POST" action="{{ route($portal.'.notifications.read', $notification->id) }}">@csrf<button class="btn btn--ghost btn--sm" type="submit">Mark read</button></form>@endif
        </div></article>
    @endforeach</div>
    {{ $notifications->links('components.ui.pagination') }}
@else<x-ui.empty title="No notifications yet" description="Account updates and activity will appear here." />@endif
