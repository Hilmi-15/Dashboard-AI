<li class="nav-item dropdown no-arrow mx-1" wire:poll.5s="loadNotifications" id="notifDropdownContainer">
    <a class="nav-link dropdown-toggle"
       href="#"
       id="alertsDropdown"
       role="button"
       data-toggle="dropdown"
       aria-haspopup="true"
       aria-expanded="false">
        <i class="fas fa-bell fa-fw"></i>

        @if($unreadCount > 0)
            <span class="badge badge-danger badge-counter"
                  style="transition: opacity 0.4s ease;">
                {{ $unreadCount }}
            </span>
        @endif
    </a>

    <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
         aria-labelledby="alertsDropdown">
        <h6 class="dropdown-header">Notifikasi</h6>

        @forelse($notifications as $notif)
            <a wire:click="readNotification({{ $notif->id }})"
               class="dropdown-item d-flex align-items-center"
               style="cursor:pointer;">
                <div class="mr-3">
                    <div class="icon-circle bg-success">
                        <i class="fas fa-user text-white"></i>
                    </div>
                </div>
                <div>
                    <div class="small text-gray-500">{{ $notif->created_at->format('d M Y H:i') }}</div>
                    {{ $notif->pesan }}
                </div>
            </a>
        @empty
            <div class="text-center small text-gray-500 py-3">Belum ada notifikasi</div>
        @endforelse
    </div>
</li>
