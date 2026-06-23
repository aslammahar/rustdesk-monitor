@extends('layouts.app')
@section('title', 'Managers — RD Monitor')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">🧑‍💼 Managers</div>
        <div class="page-sub">Each manager sees only their assigned team's screens</div>
    </div>
    <button class="btn btn-primary"
        onclick="document.getElementById('addManagerModal').classList.add('open')">
        + Add Manager
    </button>
</div>

<div class="card">
    @if($managers->isEmpty())
        <div style="text-align:center;padding:48px;color:var(--muted)">
            <div style="font-size:48px;margin-bottom:12px">🧑‍💼</div>
            <p>No managers yet.</p>
        </div>
    @else
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Team</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($managers as $manager)
            <tr>
                <td><strong>{{ $manager->name }}</strong></td>
                <td style="color:var(--muted)">{{ $manager->email }}</td>
                <td>
                    @foreach($manager->teams as $team)
                        <span class="badge badge-blue">{{ $team->name }}</span>
                    @endforeach
                    @if($manager->teams->isEmpty())
                        <span style="color:var(--muted);font-size:12px">No team</span>
                    @endif
                </td>
                <td>
                    @if($manager->is_active)
                        <span class="badge badge-green">Active</span>
                    @else
                        <span class="badge badge-red">Inactive</span>
                    @endif
                </td>
                <td>
                    <div style="display:flex;gap:8px">
                        <button class="btn btn-secondary btn-sm"
                            onclick="openEditManager(
                                {{ $manager->id }},
                                '{{ addslashes($manager->name) }}',
                                '{{ $manager->email }}',
                                {{ $manager->teams->first()?->id ?? 'null' }},
                                {{ $manager->is_active ? 1 : 0 }}
                            )">Edit</button>
                        <form method="POST" action="{{ route('managers.toggle', $manager) }}">
                            @csrf
                            <button type="submit" class="btn btn-secondary btn-sm">
                                {{ $manager->is_active ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('managers.destroy', $manager) }}"
                              onsubmit="return confirm('Delete {{ $manager->name }}?')">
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

{{-- Add Manager Modal --}}
<div class="modal-overlay" id="addManagerModal">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title">Add New Manager</div>
            <button class="modal-close"
                onclick="document.getElementById('addManagerModal').classList.remove('open')">✕</button>
        </div>
        <form method="POST" action="{{ route('managers.store') }}">
            @csrf
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Manager Name" required>
                @error('name')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="manager@company.com" required>
                @error('email')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Min 6 characters" required>
                @error('password')<div class="form-error">{{ $message }}</div>@enderror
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
                <button type="submit" class="btn btn-primary">Create Manager</button>
                <button type="button" class="btn btn-secondary"
                    onclick="document.getElementById('addManagerModal').classList.remove('open')">Cancel</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Manager Modal --}}
<div class="modal-overlay" id="editManagerModal">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title">Edit Manager</div>
            <button class="modal-close"
                onclick="document.getElementById('editManagerModal').classList.remove('open')">✕</button>
        </div>
        <form method="POST" id="editManagerForm">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" id="edit-mgr-name" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" id="edit-mgr-email" required>
            </div>
            <div class="form-group">
                <label>New Password <span style="color:var(--muted)">(leave blank to keep)</span></label>
                <input type="password" name="password" placeholder="Leave blank to keep current">
            </div>
            <div class="form-group">
                <label>Assign to Team</label>
                <select name="team_id" id="edit-mgr-team" required>
                    @foreach($teams as $team)
                        <option value="{{ $team->id }}">{{ $team->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label style="display:flex;align-items:center;gap:8px">
                    <input type="checkbox" name="is_active" id="edit-mgr-active"
                           value="1" style="width:auto">
                    Active
                </label>
            </div>
            <div style="display:flex;gap:10px;margin-top:8px">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <button type="button" class="btn btn-secondary"
                    onclick="document.getElementById('editManagerModal').classList.remove('open')">Cancel</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openEditManager(id, name, email, teamId, isActive) {
    document.getElementById('editManagerForm').action = '/managers/' + id;
    document.getElementById('edit-mgr-name').value   = name;
    document.getElementById('edit-mgr-email').value  = email;
    document.getElementById('edit-mgr-active').checked = isActive === 1;
    if (teamId) document.getElementById('edit-mgr-team').value = teamId;
    document.getElementById('editManagerModal').classList.add('open');
}
</script>
@endpush