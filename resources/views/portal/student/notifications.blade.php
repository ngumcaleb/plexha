<x-layout.student-app title="Notifications">
    @include('portal.partials.notifications-list', ['portal' => 'student', 'notifications' => $notifications])
</x-layout.student-app>
