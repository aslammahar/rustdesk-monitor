@extends('layouts.app')

@section('title', 'Dashboard — RD Monitor')

@push('styles')
<style>
    .stats-bar {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .stat-pill {
        display: flex;
        align-items: center;
        gap: 8px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 14px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .stat-pill strong { font-size: 18px; font-weight: 700; color: var(--accent); }
    .stat-pill span   { color: var(--muted); font-size: 13px; }
    .refresh-info {
        margin-left: auto;
        color: var(--muted);
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .refresh-dot {
        width: 8px; height: 8px;
        border-radius: 50%;
        background: var(--green);
        animation: pulse 2s infinite;
    }

    .team-section { margin-bottom: 36px; }
    .team-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 2px solid var(--accent);
    }
    .team-color-bar { width: 4px; height: 28px; border-radius: 2px; }
    .team-name  { font-size: 17px; font-weight: 700; color: var(--text); }
    .team-count { color: var(--muted); font-size: 14px; margin-left: auto; }

    .screen-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 16px;
    }
    .screen-card {
        background: var(--surface);
        border: 2px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.2s;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .screen-card:hover  { border-color: var(--accent); box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15); }
    .screen-card.online { border-color: var(--green); }
    .screen-card.offline { opacity: 0.6; }
    .screen-card.readonly { cursor: default !important; }

    .screen-thumb {
        width: 100%;
        aspect-ratio: 16/9;
        background: var(--surface2);
        position: relative;
        overflow: hidden;
    }
    .screen-thumb img {
        width: 100%; height: 100%;
        object-fit: cover;
        display: block;
    }
    .no-screenshot {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        color: var(--muted);
        gap: 6px;
        font-size: 13px;
    }
    .no-screenshot .icon { font-size: 32px; }
    .offline-overlay {
        position: absolute; inset: 0;
        background: rgba(0,0,0,0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 13px;
        font-weight: 600;
        gap: 6px;
    }
    .screen-info {
        padding: 12px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .screen-name {
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .screen-meta { font-size: 11px; color: var(--muted); margin-top: 3px; }
    .btn-connect {
        background: var(--accent);
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.15s;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .btn-connect:hover { background: var(--accent-h); }
    .btn-connect:disabled {
        background: var(--muted);
        cursor: not-allowed;
        opacity: 0.5;
    }

    .modal-screenshot {
        width: 100%;
        border-radius: 8px;
        border: 1px solid var(--border);
        margin-bottom: 16px;
    }
    .modal-device-info {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 16px;
        padding: 12px;
        background: var(--surface2);
        border-radius: 8px;
    }
    .modal-info-item { font-size: 13px; }
    .modal-info-item span { color: var(--muted); }

    .empty-state {
        text-align: center;
        padding: 48px;
        color: var(--muted);
    }
    .empty-state .icon { font-size: 48px; margin-bottom: 12px; }

    .manager-notice {
        background: #dbeafe;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 24px;
        color: #1e40af;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
</style>
@endpush

@section('content')

{{-- Manager Notice --}}
@if(auth()->user()->isManager())
<div class="manager-notice">
    <span>👁️</span>
    <span>You can view your team's screens. Contact owner to monitor or control devices.</span>
</div>
@endif

{{-- Stats Bar --}}
<div class="stats-bar">
    <div class="stat-pill">
        <strong id="stat-online" style="color:var(--green)">{{ $onlineDevices }}</strong>
        <span>Online</span>
    </div>
    <div class="stat-pill">
        <strong>{{ $totalDevices }}</strong>
        <span>Total Devices</span>
    </div>
    <div class="stat-pill">
        <strong>{{ $teams->count() }}</strong>
        <span>Teams</span>
    </div>
    <div class="refresh-info">
        <div class="refresh-dot"></div>
        <span>Auto-refresh every <strong>5s</strong></span>
        <span id="last-refresh" style="margin-left:6px">—</span>
    </div>
</div>

{{-- Teams + Screens --}}
@forelse($teams as $team)
<div class="team-section" id="team-{{ $team->id }}">
    <div class="team-header">
        <div class="team-color-bar" style="background:{{ $team->color }}"></div>
        <div class="team-name">{{ $team->name }}</div>
        <div class="team-count">
            <span class="badge badge-green" id="team-{{ $team->id }}-online">
                {{ $team->devices->where('is_online', true)->count() }} online
            </span>
            &nbsp;
            <span style="color:var(--muted);font-size:13px">
                / {{ $team->devices->count() }} total
            </span>
        </div>
    </div>

    @if($team->devices->isEmpty())
        <div class="empty-state" style="padding:24px">
            <p>No devices in this team yet.</p>
        </div>
    @else
    <div class="screen-grid">
        @foreach($team->devices as $device)
        <div class="screen-card {{ $device->is_online ? 'online' : 'offline' }} {{ auth()->user()->isManager() ? 'readonly' : '' }}"
             id="device-card-{{ $device->id }}"
             @if(auth()->user()->isOwner())
             onclick="openModal(
                 {{ $device->id }},
                 '{{ addslashes($device->device_name) }}',
                 '{{ $device->rustdeskUrl() }}',
                 '{{ $device->rustdesk_id }}',
                 '{{ $device->ip_address ?? 'N/A' }}',
                 '{{ $device->lastSeenHuman() }}'
             )"
             @endif>

            <div class="screen-thumb" id="thumb-{{ $device->id }}">
                @if($device->screenshotUrl())
                    <img id="img-{{ $device->id }}"
                         src="{{ $device->screenshotUrl() }}?t={{ time() }}"
                         alt="{{ $device->device_name }}"
                         loading="lazy">
                @else
                    <div class="no-screenshot">
                        <div class="icon">🖥</div>
                        <span>No screenshot yet</span>
                    </div>
                @endif

                @if(!$device->is_online)
                    <div class="offline-overlay">⚫ OFFLINE</div>
                @endif
            </div>

            <div class="screen-info">
                <div style="overflow:hidden;flex:1">
                    <div class="screen-name">{{ $device->device_name }}</div>
                    <div class="screen-meta" id="meta-{{ $device->id }}">
                        {{ $device->is_online ? '🟢 Online' : '🔴 Offline' }}
                        · {{ $device->lastSeenHuman() }}
                    </div>
                </div>
                @if(auth()->user()->isOwner())
                <a href="{{ $device->rustdeskUrl() }}"
                   class="btn-connect"
                   onclick="event.stopPropagation()">
                    🔗 Connect
                </a>
                @else
                <span class="btn-connect" style="background:var(--muted);cursor:default" disabled title="Managers cannot connect">
                    🔒 View Only
                </span>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@empty
    <div class="empty-state">
        <div class="icon">📭</div>
        <p>No teams assigned yet.</p>
        @if(auth()->user()->isOwner())
            <a href="{{ route('teams.index') }}"
               class="btn btn-primary"
               style="margin-top:16px;display:inline-flex">
                Create a Team
            </a>
        @endif
    </div>
@endforelse

{{-- Screenshot Modal (Owner Only) --}}
@if(auth()->user()->isOwner())
<div class="modal-overlay" id="screenModal">
    <div class="modal" style="max-width:900px;width:95vw">
        <div class="modal-header">
            <div class="modal-title" id="modal-title">Device</div>
            <button class="modal-close" onclick="closeModal()">✕</button>
        </div>
        <img id="modal-img" src="" alt="" class="modal-screenshot" style="display:none">
        <div class="modal-device-info">
            <div class="modal-info-item">
                <span>RustDesk ID:</span>
                <strong id="modal-rdid">—</strong>
            </div>
            <div class="modal-info-item">
                <span>IP:</span>
                <strong id="modal-ip">—</strong>
            </div>
            <div class="modal-info-item">
                <span>Last seen:</span>
                <strong id="modal-lastseen">—</strong>
            </div>
        </div>
        <div style="display:flex;gap:10px">
            <a id="modal-connect-btn" href="#" class="btn btn-primary">
                🖥 Open RustDesk
            </a>
            <button onclick="closeModal()" class="btn btn-secondary">Close</button>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
let currentDeviceId = null;

function openModal(id, name, rdUrl, rdId, ip, lastSeen) {
    currentDeviceId = id;
    document.getElementById('modal-title').textContent = name;
    document.getElementById('modal-rdid').textContent  = rdId;
    document.getElementById('modal-ip').textContent    = ip;
    document.getElementById('modal-lastseen').textContent = lastSeen;
    document.getElementById('modal-connect-btn').href  = rdUrl;

    const img       = document.getElementById('modal-img');
    const deviceImg = document.getElementById('img-' + id);
    if (deviceImg) {
        img.src = deviceImg.src;
        img.style.display = 'block';
    } else {
        img.style.display = 'none';
    }
    document.getElementById('screenModal').classList.add('open');
}

function closeModal() {
    document.getElementById('screenModal').classList.remove('open');
    currentDeviceId = null;
}

if (document.getElementById('screenModal')) {
    document.getElementById('screenModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });
}

// Auto Refresh every 5 seconds
function refreshScreenshots() {
    fetch('{{ route("dashboard.feed") }}', {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(devices => {
        let onlineCount = 0;

        devices.forEach(d => {
            if (d.is_online) onlineCount++;

            const card = document.getElementById('device-card-' + d.id);
            if (!card) return;

            card.className = 'screen-card ' + (d.is_online ? 'online' : 'offline');
            if (document.body.classList.contains('manager')) card.classList.add('readonly');

            const meta = document.getElementById('meta-' + d.id);
            if (meta) {
                meta.textContent = (d.is_online ? '🟢 Online' : '🔴 Offline') + ' · ' + d.last_seen;
            }

            if (d.screenshot_url) {
                const thumb = document.getElementById('thumb-' + d.id);
                let img     = document.getElementById('img-' + d.id);

                if (!img) {
                    thumb.innerHTML = `<img id="img-${d.id}" src="${d.screenshot_url}?t=${Date.now()}" style="width:100%;height:100%;object-fit:cover;display:block">`;
                    img = document.getElementById('img-' + d.id);
                } else {
                    img.src = d.screenshot_url + '?t=' + Date.now();
                }

                const overlay = thumb.querySelector('.offline-overlay');
                if (!d.is_online && !overlay) {
                    const el = document.createElement('div');
                    el.className = 'offline-overlay';
                    el.innerHTML = '⚫ OFFLINE';
                    thumb.appendChild(el);
                } else if (d.is_online && overlay) {
                    overlay.remove();
                }
            }

            if (currentDeviceId === d.id && d.screenshot_url) {
                const modalImg = document.getElementById('modal-img');
                if (modalImg && modalImg.style.display !== 'none') {
                    modalImg.src = d.screenshot_url + '?t=' + Date.now();
                }
            }
        });

        document.getElementById('stat-online').textContent = onlineCount;
        document.getElementById('last-refresh').textContent =
            'Last refresh: ' + new Date().toLocaleTimeString();
    })
    .catch(err => console.error('Feed error:', err));
}

setInterval(refreshScreenshots, 5000);
refreshScreenshots();
</script>
@endpush