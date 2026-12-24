<x-layout.portal portal="business" title="Notifications">
    @include('portal.partials.notifications-list', ['portal' => 'business', 'notifications' => $notifications])
</x-layout.portal>
