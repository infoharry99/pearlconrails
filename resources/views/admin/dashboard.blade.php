@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Overview')

@section('content')
  <!-- KPI Cards -->
  <div class="stats-grid">
    <div class="stat-card">
      <div>
        <div class="stat-card__label">Unique Visitors (IP)</div>
        <div class="stat-card__value">{{ number_format($stats['unique_visitors']) }}</div>
        <div class="stat-card__sub">Today active: {{ number_format($stats['today_visitors']) }}</div>
      </div>
      <div class="stat-card__icon ic-orange"><i class="fa-solid fa-users"></i></div>
    </div>

    <div class="stat-card">
      <div>
        <div class="stat-card__label">Total Page Views</div>
        <div class="stat-card__value">{{ number_format($stats['total_page_views']) }}</div>
        <div class="stat-card__sub">All tracked page hits</div>
      </div>
      <div class="stat-card__icon ic-blue"><i class="fa-solid fa-eye"></i></div>
    </div>

    <div class="stat-card">
      <div>
        <div class="stat-card__label">Enquiries</div>
        <div class="stat-card__value">{{ number_format($stats['total_enquiries']) }}</div>
        <div class="stat-card__sub">New unread: {{ number_format($stats['new_enquiries']) }}</div>
      </div>
      <div class="stat-card__icon ic-navy"><i class="fa-solid fa-envelope-open-text"></i></div>
    </div>

    <div class="stat-card">
      <div>
        <div class="stat-card__label">Blogs</div>
        <div class="stat-card__value">{{ number_format($stats['total_blogs']) }}</div>
        <div class="stat-card__sub">Active: {{ number_format($stats['active_blogs']) }}</div>
      </div>
      <div class="stat-card__icon ic-green"><i class="fa-solid fa-newspaper"></i></div>
    </div>
  </div>

  <!-- Recent Visitors -->
  <div class="panel">
    <div class="panel__head">
      <div class="panel__title"><i class="fa-solid fa-chart-line" style="color:var(--orange);"></i> Recent Visitors (Unique IP)</div>
      <a href="{{ route('admin.analytics.index') }}" class="btn btn-outline btn-sm">View All Analytics <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>IP Address</th>
            <th>Location</th>
            <th>Device / Browser</th>
            <th>Pages Visited</th>
            <th>Last Visit</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($recentVisitors as $visitor)
            <tr>
              <td><strong style="font-family:monospace;">{{ $visitor->ip_address }}</strong></td>
              <td>{{ $visitor->location_label }}</td>
              <td>{{ $visitor->device ?? '-' }} / {{ $visitor->browser ?? '-' }}</td>
              <td><span class="badge badge-blue">{{ $visitor->page_visits_count }} pages</span></td>
              <td>{{ $visitor->last_visited_at ? $visitor->last_visited_at->format('d M Y, h:i A') : '-' }}</td>
              <td>
                <a href="{{ route('admin.analytics.show', $visitor) }}" class="icon-btn icon-btn--view" title="View Visit History">
                  <i class="fa-solid fa-clock-rotate-left"></i>
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" style="text-align:center;color:var(--muted);padding:26px;">No visitors tracked yet.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="split-2">
    <!-- Recent Enquiries -->
    <div class="panel">
      <div class="panel__head">
        <div class="panel__title"><i class="fa-solid fa-inbox" style="color:var(--orange);"></i> Recent Enquiries</div>
        <a href="{{ route('admin.enquiries.index') }}" class="btn btn-outline btn-sm">Manage</a>
      </div>
      <div class="table-wrap">
        <table style="min-width:420px;">
          <thead>
            <tr>
              <th>Name / Company</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse($recentEnquiries as $enq)
              <tr>
                <td>
                  <strong>{{ $enq->full_name }}</strong><br>
                  <span style="font-size:12px;color:var(--muted);">{{ $enq->company_name }}</span>
                </td>
                <td>
                  @php
                    $cls = match($enq->status) {
                      'new' => 'badge-amber',
                      'replied' => 'badge-green',
                      'closed' => 'badge-slate',
                      default => 'badge-blue',
                    };
                  @endphp
                  <span class="badge {{ $cls }}">{{ $enq->status }}</span>
                </td>
                <td>
                  <a href="{{ route('admin.enquiries.edit', $enq) }}" class="icon-btn icon-btn--edit" title="View / Edit">
                    <i class="fa-solid fa-pen-to-square"></i>
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="3" style="text-align:center;color:var(--muted);padding:24px;">No enquiries yet.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <!-- Recent Blogs -->
    <div class="panel">
      <div class="panel__head">
        <div class="panel__title"><i class="fa-solid fa-newspaper" style="color:var(--orange);"></i> Recent Blogs</div>
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Add Blog</a>
      </div>
      <div class="table-wrap">
        <table style="min-width:420px;">
          <thead>
            <tr>
              <th>Title</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse($recentBlogs as $blog)
              <tr>
                <td>
                  <strong>{{ \Illuminate\Support\Str::limit($blog->title, 42) }}</strong><br>
                  <span style="font-size:12px;color:var(--muted);">{{ $blog->created_at?->format('d M Y') }}</span>
                </td>
                <td>
                  <span class="badge {{ $blog->is_active ? 'badge-green' : 'badge-red' }}">
                    {{ $blog->is_active ? 'Active' : 'Inactive' }}
                  </span>
                </td>
                <td>
                  <a href="{{ route('admin.blogs.edit', $blog) }}" class="icon-btn icon-btn--edit" title="Edit Blog">
                    <i class="fa-solid fa-pen-to-square"></i>
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="3" style="text-align:center;color:var(--muted);padding:24px;">No blogs yet.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection
