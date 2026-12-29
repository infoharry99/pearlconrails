@extends('admin.layouts.app')

@section('title', 'Enquiries')
@section('page_title', 'Contact Enquiries')

@section('content')
  <div class="stats-grid">
    <div class="stat-card">
      <div>
        <div class="stat-card__label">All Enquiries</div>
        <div class="stat-card__value">{{ $counts['all'] }}</div>
      </div>
      <div class="stat-card__icon ic-navy"><i class="fa-solid fa-inbox"></i></div>
    </div>
    <div class="stat-card">
      <div>
        <div class="stat-card__label">New / Unread</div>
        <div class="stat-card__value">{{ $counts['new'] }}</div>
      </div>
      <div class="stat-card__icon ic-orange"><i class="fa-solid fa-bell"></i></div>
    </div>
    <div class="stat-card">
      <div>
        <div class="stat-card__label">Replied</div>
        <div class="stat-card__value">{{ $counts['replied'] }}</div>
      </div>
      <div class="stat-card__icon ic-green"><i class="fa-solid fa-reply"></i></div>
    </div>
    <div class="stat-card">
      <div>
        <div class="stat-card__label">Closed</div>
        <div class="stat-card__value">{{ $counts['closed'] }}</div>
      </div>
      <div class="stat-card__icon ic-blue"><i class="fa-solid fa-circle-check"></i></div>
    </div>
  </div>

  <div class="panel">
    <div class="panel__head">
      <div class="panel__title"><i class="fa-solid fa-envelope-open-text" style="color:var(--orange);"></i> Enquiries List</div>
      <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
        <form method="GET" action="{{ route('admin.enquiries.index') }}" class="filters">
          <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search name, company, email...">
          <select name="status" class="form-control" style="min-width:130px;">
            <option value="">All Status</option>
            <option value="new" {{ request('status') === 'new' ? 'selected' : '' }}>New</option>
            <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Read</option>
            <option value="replied" {{ request('status') === 'replied' ? 'selected' : '' }}>Replied</option>
            <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
          </select>
          <button type="submit" class="btn btn-navy btn-sm"><i class="fa-solid fa-magnifying-glass"></i> Filter</button>
          @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('admin.enquiries.index') }}" class="btn btn-outline btn-sm">Reset</a>
          @endif
        </form>
        <a href="{{ route('admin.enquiries.create') }}" class="btn btn-primary btn-sm">
          <i class="fa-solid fa-plus"></i> Add Enquiry
        </a>
      </div>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Full Name</th>
            <th>Company / Country</th>
            <th>Contact</th>
            <th>Subject</th>
            <th>Status</th>
            <th>Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($enquiries as $index => $enquiry)
            <tr>
              <td>{{ $enquiries->firstItem() + $index }}</td>
              <td><strong>{{ $enquiry->full_name }}</strong></td>
              <td>
                <div>{{ $enquiry->company_name }}</div>
                <div style="font-size:12px;color:var(--muted);">{{ $enquiry->country ?? '-' }}</div>
              </td>
              <td style="font-size:12.5px;">
                <div>{{ $enquiry->email_address }}</div>
                <div style="color:var(--muted);">{{ $enquiry->phone_number ?? '-' }}</div>
              </td>
              <td>{{ \Illuminate\Support\Str::limit($enquiry->subject ?? $enquiry->message, 40) }}</td>
              <td>
                @php
                  $cls = match($enquiry->status) {
                    'new' => 'badge-amber',
                    'replied' => 'badge-green',
                    'closed' => 'badge-slate',
                    default => 'badge-blue',
                  };
                @endphp
                <span class="badge {{ $cls }}">{{ $enquiry->status }}</span>
              </td>
              <td style="font-size:12.5px;white-space:nowrap;">{{ $enquiry->created_at?->format('d M Y, h:i A') }}</td>
              <td>
                <div class="actions">
                  <a href="{{ route('admin.enquiries.edit', $enquiry) }}" class="icon-btn icon-btn--edit" title="View / Edit Enquiry">
                    <i class="fa-solid fa-pen-to-square"></i>
                  </a>
                  <form action="{{ route('admin.enquiries.destroy', $enquiry) }}" method="POST" onsubmit="return confirm('Delete this enquiry?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="icon-btn icon-btn--delete" title="Delete Enquiry">
                      <i class="fa-solid fa-trash"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" style="text-align:center;color:var(--muted);padding:32px;">No enquiries found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @include('admin.partials.pagination', ['paginator' => $enquiries])
  </div>
@endsection
