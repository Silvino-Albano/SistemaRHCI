@extends('layouts.app')
@section('title', 'Notifikasaun')
@section('page-title', 'Notifikasaun')
@section('page-subtitle', 'Hotu-hotu notifikasaun ita-nian')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-bell-fill" aria-hidden="true"></i></span>
      <div>
        <h1 class="h3 mb-1">Notifikasaun</h1>
        <p class="text-muted mb-0">
          @if($unreadCount > 0)
            Ita iha <strong>{{ $unreadCount }}</strong> notifikasaun seidauk lidu.
          @else
            Hotu-hotu notifikasaun ona lidu.
          @endif
        </p>
      </div>
    </div>
    @if($unreadCount > 0)
    <form method="POST" action="{{ route('notifications.read-all') }}">
      @csrf
      <button type="submit" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-check2-all"></i> Marka Hotu Nu'udar Lidu
      </button>
    </form>
    @endif
  </div>

  @if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
  @endif

  <section class="panel">
    <div class="p-0">
      @forelse($notifications as $notification)
        <form method="POST" action="{{ route('notifications.read', $notification) }}" class="notif-row-form">
          @csrf
          <button type="submit" class="notif-row {{ $notification->is_read ? '' : 'notif-row-unread' }}">
            <i class="bi {{ $notification->iconClass() }} notif-row-icon"></i>
            <div class="notif-row-body">
              <div class="notif-row-title">{{ $notification->title }}</div>
              <div class="notif-row-message">{{ $notification->message }}</div>
              <!-- <div class="notif-row-time">{{ $notification->created_at->translatedFormat('d/m/Y H:i') }} · {{ $notification->created_at->diffForHumans() }}</div> -->
            </div>
            @unless($notification->is_read)
              <span class="badge text-bg-primary align-self-center">Foun</span>
            @endunless
          </button>
        </form>
      @empty
        <div class="text-center text-muted py-5">
          <i class="bi bi-inbox" style="font-size:2rem;"></i>
          <p class="mt-2 mb-0">Seidauk iha notifikasaun.</p>
        </div>
      @endforelse
    </div>

    @if($notifications->hasPages())
      <div class="p-3 border-top">
        {{ $notifications->links() }}
      </div>
    @endif
  </section>
</div>

<style>
  .notif-row-form { display: block; }
  .notif-row {
    display: flex; gap: 14px; width: 100%; text-align: left; padding: 14px 18px;
    border: none; border-bottom: 1px solid #eef0f3; background: #fff; cursor: pointer;
    transition: background-color .15s ease;
  }
  .notif-row:hover { background: #f8f9fb; }
  .notif-row-unread { background: rgba(29,92,166,.05); }
  .notif-row-unread .notif-row-title { font-weight: 700; }
  .notif-row-icon { font-size: 1.2rem; margin-top: 2px; flex-shrink: 0; }
  .notif-row-body { flex: 1; min-width: 0; }
  .notif-row-title { font-size: .95rem; margin-bottom: 3px; color: #122446; }
  .notif-row-message { font-size: .85rem; color: #5b6b74; line-height: 1.4; }
  .notif-row-time { font-size: .75rem; color: #8a97a0; margin-top: 5px; }
</style>
@endsection
