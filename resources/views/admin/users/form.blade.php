@extends('admin.layouts.app')

@section('title', $user->exists ? 'Edit Admin User' : 'Add Admin User')
@section('page_title', $user->exists ? 'Edit Admin User' : 'Add New Admin User')

@section('content')
  <div style="margin-bottom:16px;">
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline btn-sm">
      <i class="fa-solid fa-arrow-left"></i> Back to Admin Users
    </a>
  </div>

  <div class="panel">
    <div class="panel__head">
      <div class="panel__title"><i class="fa-solid fa-user-shield" style="color:var(--orange);"></i> Account Details</div>
    </div>
    <div class="panel__body">
      <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
        @csrf
        @if($user->exists)
          @method('PUT')
        @endif

        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">Full Name *</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Email Address *</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Role *</label>
            <select name="role" class="form-control" required>
              <option value="super_admin" {{ old('role', $user->role) === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
              <option value="admin" {{ old('role', $user->role ?: 'admin') === 'admin' ? 'selected' : '' }}>Admin</option>
              <option value="editor" {{ old('role', $user->role) === 'editor' ? 'selected' : '' }}>Editor</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Status *</label>
            <select name="is_active" class="form-control" required>
              <option value="1" {{ (string) old('is_active', $user->is_active ? '1' : '0') === '1' ? 'selected' : '' }}>Active</option>
              <option value="0" {{ (string) old('is_active', $user->is_active ? '1' : '0') === '0' ? 'selected' : '' }}>Inactive</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">{{ $user->exists ? 'New Password (leave blank to keep current)' : 'Password *' }}</label>
            <input type="password" name="password" class="form-control" {{ $user->exists ? '' : 'required' }} minlength="6">
          </div>
          <div class="form-group">
            <label class="form-label">Confirm Password {{ $user->exists ? '' : '*' }}</label>
            <input type="password" name="password_confirmation" class="form-control" {{ $user->exists ? '' : 'required' }} minlength="6">
          </div>
        </div>

        <div style="display:flex;gap:10px;margin-top:8px;">
          <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-floppy-disk"></i> {{ $user->exists ? 'Update Admin User' : 'Create Admin User' }}
          </button>
          <a href="{{ route('admin.users.index') }}" class="btn btn-outline">Cancel</a>
        </div>
      </form>
    </div>
  </div>
@endsection
