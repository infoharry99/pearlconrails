@extends('admin.layouts.app')

@section('title', 'Admin Users')
@section('page_title', 'Manage Admin Users')

@section('content')
  <div class="panel">
    <div class="panel__head">
      <div class="panel__title"><i class="fa-solid fa-user-shield" style="color:var(--orange);"></i> Admin Accounts</div>
      <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">
        <i class="fa-solid fa-plus"></i> Add Admin User
      </a>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
            <th>Last Login</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($users as $index => $user)
            <tr>
              <td>{{ $users->firstItem() + $index }}</td>
              <td>
                <strong>{{ $user->name }}</strong>
                @if((int) $user->id === (int) session('admin_user_id'))
                  <span class="badge badge-slate" style="margin-left:4px;">You</span>
                @endif
              </td>
              <td>{{ $user->email }}</td>
              <td><span class="badge badge-blue">{{ str_replace('_', ' ', $user->role) }}</span></td>
              <td>
                <span class="badge {{ $user->is_active ? 'badge-green' : 'badge-red' }}">
                  {{ $user->is_active ? 'Active' : 'Inactive' }}
                </span>
              </td>
              <td style="font-size:12.5px;">{{ $user->last_login_at?->format('d M Y, h:i A') ?? 'Never' }}</td>
              <td>
                <div class="actions">
                  <a href="{{ route('admin.users.edit', $user) }}" class="icon-btn icon-btn--edit" title="Edit Admin">
                    <i class="fa-solid fa-pen-to-square"></i>
                  </a>
                  @if((int) $user->id !== (int) session('admin_user_id'))
                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete this admin user?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="icon-btn icon-btn--delete" title="Delete Admin">
                        <i class="fa-solid fa-trash"></i>
                      </button>
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" style="text-align:center;color:var(--muted);padding:24px;">No admin users found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @include('admin.partials.pagination', ['paginator' => $users])
  </div>
@endsection
