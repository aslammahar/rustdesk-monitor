@extends('layouts.app')
@section('title', 'Teams — RD Monitor')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">👥 Teams</div>
        <div class="page-sub">Manage teams — each team groups related devices</div>
    </div>
    <button class="btn btn-primary"
        onclick="document.getElementById('addTeamModal').classList.add('open')">
        + Add Team
    </button>
</div>

<div class="card">
    @if($teams->isEmpty())
        <div style="text-align:center;padding:48px;color:var(--muted)">
            <div style="font-size:48px;margin-bottom:12px">👥</div>
            <p>No teams yet. Create your first team.</p>
        </div>
    @else
    <table>
        <thead>
            <tr>
                <th>Team</th>
                <th>Devices</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($teams as $team)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="width:12px;height:12px;border-radius:3px;background:{{ $team->color }}"></div>
                        <strong>{{ $team->name }}</strong>
                    </div>
                </td>
                <td>{{ $team->devices_count }} devices</td>
                <td>
                    @if($team->is_active)
                        <span class="badge badge-green">Active</span>
                    @else
                        <span class="badge badge-red">Inactive</span>
                    @endif
                </td>
                <td>
                    <div style="display:flex;gap:8px">
                        <button class="btn btn-secondary btn-sm"
                            onclick="openEditTeam({{ $team->id }}, '{{ addslashes($team->name) }}', '{{ $team->color }}', {{ $team->is_active ? 1 : 0 }})">
                            Edit
                        </button>
                        <form method="POST" action="{{ route('teams.destroy', $team) }}"
                              onsubmit="return confirm('Delete team {{ $team->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>

{{-- Add Team Modal --}}
<div class="modal-overlay" id="addTeamModal">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title">Add New Team</div>
            <button class="modal-close"
                onclick="document.getElementById('addTeamModal').classList.remove('open')">✕</button>
        </div>
        <form method="POST" action="{{ route('teams.store') }}">
            @csrf
            <div class="form-group">
                <label>Team Name</label>
                <input type="text" name="name" placeholder="e.g. QA, Closer, Avatar" required>
                @error('name')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Team Color</label>
                <input type="color" name="color" value="#6366f1" style="height:44px;padding:4px">
            </div>
            <div style="display:flex;gap:10px;margin-top:8px">
                <button type="submit" class="btn btn-primary">Create Team</button>
                <button type="button" class="btn btn-secondary"
                    onclick="document.getElementById('addTeamModal').classList.remove('open')">Cancel</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Team Modal --}}
<div class="modal-overlay" id="editTeamModal">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title">Edit Team</div>
            <button class="modal-close"
                onclick="document.getElementById('editTeamModal').classList.remove('open')">✕</button>
        </div>
        <form method="POST" id="editTeamForm">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Team Name</label>
                <input type="text" name="name" id="edit-team-name" required>
            </div>
            <div class="form-group">
                <label>Team Color</label>
                <input type="color" name="color" id="edit-team-color" style="height:44px;padding:4px">
            </div>
            <div class="form-group">
                <label style="display:flex;align-items:center;gap:8px">
                    <input type="checkbox" name="is_active" id="edit-team-active"
                           value="1" style="width:auto">
                    Active
                </label>
            </div>
            <div style="display:flex;gap:10px;margin-top:8px">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <button type="button" class="btn btn-secondary"
                    onclick="document.getElementById('editTeamModal').classList.remove('open')">Cancel</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openEditTeam(id, name, color, isActive) {
    document.getElementById('editTeamForm').action = '/teams/' + id;
    document.getElementById('edit-team-name').value  = name;
    document.getElementById('edit-team-color').value = color;
    document.getElementById('edit-team-active').checked = isActive === 1;
    document.getElementById('editTeamModal').classList.add('open');
}
</script>
@endpush