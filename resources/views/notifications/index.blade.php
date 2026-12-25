<x-app-layout>
    <x-slot name="header">
        <div class="page-header-row">
            <h2 class="page-header-title">Semua notifikasi</h2>
            @if(auth()->user()->unreadNotifications->count() > 0)
                <form action="{{ route('notifications.readAll') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-kop btn-sm">
                        Tandai semua dibaca
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="page-section">
        <div class="page-inner page-inner--plain">
            <div class="notif-page-card">

                @if(session('success'))
                    <div class="alert alert--emerald mb-4" role="status">
                        <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if($notifications->count() > 0)
                    <div class="notif-list">
                        @foreach($notifications as $notification)
                            <div class="notif-card {{ $notification->read_at ? '' : 'notif-card--unread' }}">
                                <div class="notif-card-main">
                                    @if($notification->read_at)
                                        <div class="notif-card-icon">
                                            <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                                        </div>
                                    @else
                                        <div class="notif-card-icon notif-card-icon--unread">
                                            <span class="notif-unread-dot" aria-hidden="true"></span>
                                            <svg class="icon-md" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                                        </div>
                                    @endif
                                    <div>
                                        <h4 class="notif-card-title {{ $notification->read_at ? '' : 'notif-card-title--unread' }}">
                                            {{ $notification->data['title'] ?? 'Notifikasi' }}
                                        </h4>
                                        <p class="notif-card-msg {{ $notification->read_at ? '' : 'notif-card-msg--unread' }}">
                                            {{ $notification->data['message'] ?? '' }}
                                        </p>
                                        <span class="notif-card-time {{ $notification->read_at ? '' : 'notif-card-time--unread' }}">
                                            {{ $notification->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>

                                <div class="notif-card-action">
                                    @if(isset($notification->data['url']))
                                        @if(!$notification->read_at)
                                            <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-gray">
                                                    Lihat detail
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ $notification->data['url'] }}" class="btn btn-outline-gray">
                                                Lihat detail
                                            </a>
                                        @endif
                                    @elseif(!$notification->read_at)
                                        <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-soft-gray">
                                                Tandai dibaca
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6">
                        {{ $notifications->links() }}
                    </div>
                @else
                    <div class="empty-state-box empty-state-box--lg">
                        <div class="empty-state-icon empty-state-icon--lg">
                            <svg class="icon-xl" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        </div>
                        <h3 class="empty-state-title empty-state-title--lg">Belum ada notifikasi</h3>
                        <p class="empty-state-text">Anda tidak memiliki notifikasi saat ini</p>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
