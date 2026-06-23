@extends('layouts.app')
@section('title', 'Devices — RD Monitor')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">💻 Devices</div>
        <div class="page-sub">Add devices and get their agent token</div>
    </div>
    <button class="btn btn-primary"
        onclick="document.getElementById('addDeviceModal').classList.add('open')">
        + Add Device
    </button>
</div>

{{-- Token Alert after adding device --}}
@if(session('success') && str_contains(session('success'), 'Token:'))
<div style="background:#7c3aed22;border:1px solid #7c3aed55;border-radius:10px;padding:16px 20px;margin-bottom:20px">
    <div style="font-weight:600;margin-bottom:6px;color:#a78bfa">📋 Agent Token — Copy this now!</div>
    @php $tokenStr = explode('Token: ', session('success'))[1] ?? '' @endphp
    <code style="font-size:14px;background:var(--surface2);padding:8px 14px;border-radius:6px;display:block;word-break:break-all;color:var(--text)">
        {{ $tokenStr }}
    </code>
    <div style="font-size:12px;color:var(--muted);margin-top:8px">
        Paste this in screen_agent.py → AGENT_TOKEN variable on that device.
    </div>
</div>
@endif

<div class="card">
    @if($devices->isEmpty())
        <div style="text-align:center;padding:48px;color:var(--muted)">
            <div style="font-size:48px;margin-bottom:12px">💻</div>
            <p>No devices yet. Add your first device.</p>
        </div>
    @else
    <table>
        <thead>
            <tr>
                <th>Device</th>
                <th>Team</th>
                <th>RustDesk ID</th>
                <th>Status</th>
                <th>Last Seen</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($devices as $device)
            <tr>
                <td>
                    <strong>{{ $device->device_name }}</strong>
                    @if($device->ip_address)
                        <div style="font-size:11px;color:var(--muted)">{{ $device->ip_address }}</div>
                    @endif
                </td>
                <td><span class="badge badge-purple">{{ $device->team->name }}</span></td>
                <td><code style="font-size:13px;color:var(--accent)">{{ $device->rustdesk_id }}</code></td>
                <td>
                    @if($device->is_online)
                        <span class="badge badge-green">🟢 Online</span>
                    @else
                        <span class="badge badge-red">⚫ Offline</span>
                    @endif
                </td>
                <td style="color:var(--muted);font-size:13px">{{ $device->lastSeenHuman() }}</td>
                <td>
                    <div style="display:flex;gap:6px;flex-wrap:wrap">
                        <button class="btn btn-secondary btn-sm"
                            onclick="showToken({{ $device->id }}, '{{ addslashes($device->device_name) }}')">
                            🔑 Token
                        </button>
                        <button class="btn btn-secondary btn-sm"
                            onclick="openEditDevice(
                                {{ $device->id }},
                                '{{ addslashes($device->device_name) }}',
                                '{{ $device->rustdesk_id }}',
                                {{ $device->team_id }},
                                {{ $device->is_active ? 1 : 0 }}
                            )">Edit</button>
                        <a href="{{ $device->rustdeskUrl() }}" class="btn btn-primary btn-sm">Connect</a>
                        <form method="POST" action="{{ route('devices.destroy', $device) }}"
                              onsubmit="return confirm('Delete {{ $device->device_name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div style="margin-top:16px">{{ $devices->links() }}</div>
    @endif
</div>

{{-- Add Device Modal --}}
<div class="modal-overlay" id="addDeviceModal">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title">Add New Device</div>
            <button class="modal-close"
                onclick="document.getElementById('addDeviceModal').classList.remove('open')">✕</button>
        </div>
        <form method="POST" action="{{ route('devices.store') }}">
            @csrf
            <div class="form-group">
                <label>Device Name</label>
                <input type="text" name="device_name"
                       placeholder="e.g. PC-QA-01, Ahmed-PC" required>
                @error('device_name')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>RustDesk ID</label>
                <input type="text" name="rustdesk_id" placeholder="e.g. 123456789" required>
                <div style="font-size:12px;color:var(--muted);margin-top:4px">
                    Open RustDesk on that PC — ID shown on main screen
                </div>
                @error('rustdesk_id')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Assign to Team</label>
                <select name="team_id" required>
                    <option value="">-- Select Team --</option>
                    @foreach($teams as $team)
                        <option value="{{ $team->id }}">{{ $team->name }}</option>
                    @endforeach
                </select>
                @error('team_id')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div style="display:flex;gap:10px;margin-top:8px">
                <button type="submit" class="btn btn-primary">Add Device</button>
                <button type="button" class="btn btn-secondary"
                    onclick="document.getElementById('addDeviceModal').classList.remove('open')">Cancel</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Device Modal --}}
<div class="modal-overlay" id="editDeviceModal">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title">Edit Device</div>
            <button class="modal-close"
                onclick="document.getElementById('editDeviceModal').classList.remove('open')">✕</button>
        </div>
        <form method="POST" id="editDeviceForm">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Device Name</label>
                <input type="text" name="device_name" id="edit-dev-name" required>
            </div>
            <div class="form-group">
                <label>RustDesk ID</label>
                <input type="text" name="rustdesk_id" id="edit-dev-rdid" required>
            </div>
            <div class="form-group">
                <label>Team</label>
                <select name="team_id" id="edit-dev-team" required>
                    @foreach($teams as $team)
                        <option value="{{ $team->id }}">{{ $team->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label style="display:flex;align-items:center;gap:8px">
                    <input type="checkbox" name="is_active" id="edit-dev-active"
                           value="1" style="width:auto">
                    Active
                </label>
            </div>
            <div style="display:flex;gap:10px;margin-top:8px">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <button type="button" class="btn btn-secondary"
                    onclick="document.getElementById('editDeviceModal').classList.remove('open')">Cancel</button>
            </div>
        </form>
    </div>
</div>

{{-- Token Modal --}}
<div class="modal-overlay" id="tokenModal">
    <div class="modal" style="max-width:500px">
        <div class="modal-header">
            <div class="modal-title">🔑 Agent Token</div>
            <button class="modal-close"
                onclick="document.getElementById('tokenModal').classList.remove('open')">✕</button>
        </div>
        <div style="margin-bottom:12px;color:var(--muted);font-size:13px">
            Device: <strong id="token-device-name" style="color:var(--text)"></strong>
        </div>
        <code id="token-value"
              style="font-size:13px;background:var(--surface2);padding:12px 16px;border-radius:8px;display:block;word-break:break-all;color:var(--accent)">
            Loading...
        </code>
        <div style="margin-top:12px;font-size:12px;color:var(--muted)">
            📌 Paste this in <strong>screen_agent.py</strong> → <code>AGENT_TOKEN</code> variable
        </div>
        <div style="display:flex;gap:10px;margin-top:16px">
            <button class="btn btn-primary" onclick="copyToken()">📋 Copy Token</button>
            <form method="POST" id="regenerate-token-form" style="display:inline">
                @csrf
                <button type="submit" class="btn btn-secondary"
                    onclick="return confirm('Regenerate? Old token will stop working!')">
                    🔄 Regenerate
                </button>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function openEditDevice(id, name, rdid, teamId, isActive) {
    document.getElementById('editDeviceForm').action  = '/devices/' + id;
    document.getElementById('edit-dev-name').value   = name;
    document.getElementById('edit-dev-rdid').value   = rdid;
    document.getElementById('edit-dev-team').value   = teamId;
    document.getElementById('edit-dev-active').checked = isActive === 1;
    document.getElementById('editDeviceModal').classList.add('open');
}

function showToken(deviceId, deviceName) {
    document.getElementById('token-device-name').textContent = deviceName;
    document.getElementById('token-value').textContent = 'Loading...';
    document.getElementById('regenerate-token-form').action = '/devices/' + deviceId + '/regenerate-token';
    document.getElementById('tokenModal').classList.add('open');

    fetch('/devices/' + deviceId + '/token')
        .then(r => r.json())
        .then(data => {
            document.getElementById('token-value').textContent = data.token;
        });
}

function copyToken() {
    const token = document.getElementById('token-value').textContent;
    navigator.clipboard.writeText(token).then(() => {
        alert('Token copied!');
    });
}
</script>
@endpush