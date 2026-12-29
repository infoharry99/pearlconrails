@extends('admin.layouts.app')

@section('title', 'Visitor Analytics')
@section('page_title', 'Visitor Analytics (Unique IP)')

@section('content')
  <div class="stats-grid">
    <div class="stat-card">
      <div>
        <div class="stat-card__label">Unique Visitors (IP)</div>
        <div class="stat-card__value">{{ number_format($summary['unique_visitors']) }}</div>
        <div class="stat-card__sub">1 IP counted once</div>
      </div>
      <div class="stat-card__icon ic-orange"><i class="fa-solid fa-fingerprint"></i></div>
    </div>
    <div class="stat-card">
      <div>
        <div class="stat-card__label">Today Active IPs</div>
        <div class="stat-card__value">{{ number_format($summary['today_visitors']) }}</div>
        <div class="stat-card__sub">Visited today</div>
      </div>
      <div class="stat-card__icon ic-green"><i class="fa-solid fa-calendar-day"></i></div>
    </div>
    <div class="stat-card">
      <div>
        <div class="stat-card__label">Total Page Views</div>
        <div class="stat-card__value">{{ number_format($summary['total_page_views']) }}</div>
        <div class="stat-card__sub">Across all pages</div>
      </div>
      <div class="stat-card__icon ic-blue"><i class="fa-solid fa-file-lines"></i></div>
    </div>
    <div class="stat-card">
      <div>
        <div class="stat-card__label">Countries</div>
        <div class="stat-card__value">{{ number_format($summary['countries_count']) }}</div>
        <div class="stat-card__sub">Unique visitor countries</div>
      </div>
      <div class="stat-card__icon ic-navy"><i class="fa-solid fa-earth-americas"></i></div>
    </div>
  </div>

  <!-- Visitors Table -->
  <div class="panel">
    <div class="panel__head">
      <div class="panel__title"><i class="fa-solid fa-globe" style="color:var(--orange);"></i> All Visitors &amp; Locations</div>
      <form method="GET" action="{{ route('admin.analytics.index') }}" class="filters">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search IP, city, country, page...">
        <select name="country" class="form-control" style="min-width:150px;">
          <option value="">All Countries</option>
          @foreach($countries as $country)
            <option value="{{ $country }}" {{ request('country') === $country ? 'selected' : '' }}>{{ $country }}</option>
          @endforeach
        </select>
        <input type="date" name="date" value="{{ request('date') }}" class="form-control" style="min-width:150px;">
        <button type="submit" class="btn btn-navy btn-sm"><i class="fa-solid fa-magnifying-glass"></i> Filter</button>
        @if(request()->hasAny(['search', 'country', 'date']))
          <a href="{{ route('admin.analytics.index') }}" class="btn btn-outline btn-sm">Reset</a>
        @endif
      </form>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>IP Address</th>
            <th>Location</th>
            <th>Device / Browser</th>
            <th>Last Page</th>
            <th>Total Pages</th>
            <th>First / Last Visit</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($visitors as $index => $visitor)
            <tr>
              <td>{{ $visitors->firstItem() + $index }}</td>
              <td>
                <strong style="font-family:monospace;color:var(--navy);">{{ $visitor->ip_address }}</strong>
                @if($visitor->isp)
                  <div style="font-size:11.5px;color:var(--muted);">{{ \Illuminate\Support\Str::limit($visitor->isp, 28) }}</div>
                @endif
              </td>
              <td>
                <div>
                  <i class="fa-solid fa-location-dot" style="color:var(--orange);margin-right:4px;"></i>
                  {{ $visitor->location_label }}
                </div>
                @if($visitor->country_code && $visitor->country_code !== 'LOCAL')
                  <div style="font-size:11.5px;color:var(--muted);">Code: {{ $visitor->country_code }}</div>
                @endif
              </td>
              <td>
                <div>{{ $visitor->device ?? 'Unknown' }}</div>
                <div style="font-size:12px;color:var(--muted);">{{ $visitor->browser ?? '-' }} · {{ $visitor->platform ?? '-' }}</div>
              </td>
              <td>
                <span style="font-family:monospace;font-size:12.5px;color:#334155;">{{ \Illuminate\Support\Str::limit($visitor->last_page, 30) }}</span>
              </td>
              <td>
                <a href="{{ route('admin.analytics.show', $visitor) }}" class="badge badge-blue" title="View full page history">
                  {{ $visitor->page_visits_count }} views
                </a>
              </td>
              <td style="font-size:12px;">
                <div><strong>First:</strong> {{ $visitor->first_visited_at?->format('d M Y, h:i A') ?? '-' }}</div>
                <div style="color:var(--muted);"><strong>Last:</strong> {{ $visitor->last_visited_at?->format('d M Y, h:i A') ?? '-' }}</div>
              </td>
              <td>
                <div class="actions">
                  <a href="{{ route('admin.analytics.show', $visitor) }}" class="icon-btn icon-btn--view" title="View Full Page Visit History">
                    <i class="fa-solid fa-eye"></i>
                  </a>
                  <form action="{{ route('admin.analytics.destroy', $visitor) }}" method="POST" onsubmit="return confirm('Delete this visitor and all page history?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="icon-btn icon-btn--delete" title="Delete Visitor">
                      <i class="fa-solid fa-trash"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" style="text-align:center;color:var(--muted);padding:32px;">No visitor analytics records found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @include('admin.partials.pagination', ['paginator' => $visitors])
  </div>

  <!-- Top Pages & Top Countries -->
  <div class="split-2">
    <div class="panel">
      <div class="panel__head">
        <div class="panel__title"><i class="fa-solid fa-ranking-star" style="color:var(--orange);"></i> Top Visited Pages</div>
      </div>
      <div class="table-wrap">
        <table style="min-width:360px;">
          <thead>
            <tr>
              <th>Page Path</th>
              <th>Unique IPs</th>
              <th>Total Views</th>
            </tr>
          </thead>
          <tbody>
            @forelse($topPages as $page)
              <tr>
                <td style="font-family:monospace;font-size:13px;">{{ $page->page_path }}</td>
                <td><span class="badge badge-slate">{{ $page->unique_ips }}</span></td>
                <td><span class="badge badge-blue">{{ $page->total_views }}</span></td>
              </tr>
            @empty
              <tr><td colspan="3" style="text-align:center;color:var(--muted);padding:20px;">No data yet.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="panel">
      <div class="panel__head">
        <div class="panel__title"><i class="fa-solid fa-flag" style="color:var(--orange);"></i> Visitors by Country</div>
      </div>
      <div class="table-wrap">
        <table style="min-width:360px;">
          <thead>
            <tr>
              <th>Country</th>
              <th>Unique Visitors</th>
            </tr>
          </thead>
          <tbody>
            @forelse($topCountries as $c)
              <tr>
                <td><strong>{{ $c->country }}</strong></td>
                <td><span class="badge badge-green">{{ $c->total_visitors }}</span></td>
              </tr>
            @empty
              <tr><td colspan="2" style="text-align:center;color:var(--muted);padding:20px;">No data yet.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection
