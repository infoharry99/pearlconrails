@extends('admin.layouts.app')

@section('title', 'Visitor History - ' . $visitor->ip_address)
@section('page_title', 'Visitor Page History')

@section('content')
  <div style="margin-bottom:16px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
    <a href="{{ route('admin.analytics.index') }}" class="btn btn-outline btn-sm">
      <i class="fa-solid fa-arrow-left"></i> Back to Analytics
    </a>
    <form action="{{ route('admin.analytics.destroy', $visitor) }}" method="POST" onsubmit="return confirm('Delete this visitor and all page history?');">
      @csrf
      @method('DELETE')
      <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i> Delete Visitor Record</button>
    </form>
  </div>

  <!-- Visitor Profile -->
  <div class="panel">
    <div class="panel__head">
      <div class="panel__title">
        <i class="fa-solid fa-user-tag" style="color:var(--orange);"></i>
        Visitor IP: <span style="font-family:monospace;">{{ $visitor->ip_address }}</span>
      </div>
      <span class="badge badge-blue">{{ $visitor->visits_count }} Total Page Views</span>
    </div>
    <div class="panel__body">
      <div class="form-grid" style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;">
        <div>
          <div style="font-size:11.5px;color:var(--muted);text-transform:uppercase;font-weight:700;">Location</div>
          <div style="margin-top:4px;font-weight:600;"><i class="fa-solid fa-location-dot" style="color:var(--orange);"></i> {{ $visitor->location_label }}</div>
          @if($visitor->country_code)
            <div style="font-size:12px;color:var(--muted);">Code: {{ $visitor->country_code }}</div>
          @endif
        </div>
        <div>
          <div style="font-size:11.5px;color:var(--muted);text-transform:uppercase;font-weight:700;">ISP / Coordinates</div>
          <div style="margin-top:4px;font-weight:600;">{{ $visitor->isp ?? 'Unknown' }}</div>
          @if($visitor->latitude && $visitor->longitude)
            <div style="font-size:12px;color:var(--muted);">{{ $visitor->latitude }}, {{ $visitor->longitude }}</div>
          @endif
        </div>
        <div>
          <div style="font-size:11.5px;color:var(--muted);text-transform:uppercase;font-weight:700;">Device / Browser / OS</div>
          <div style="margin-top:4px;font-weight:600;">{{ $visitor->device ?? '-' }} · {{ $visitor->browser ?? '-' }} · {{ $visitor->platform ?? '-' }}</div>
        </div>
        <div>
          <div style="font-size:11.5px;color:var(--muted);text-transform:uppercase;font-weight:700;">First &amp; Last Visit</div>
          <div style="margin-top:4px;font-size:13px;">
            <div><strong>First:</strong> {{ $visitor->first_visited_at?->format('d M Y, h:i:s A') ?? '-' }}</div>
            <div><strong>Last:</strong> {{ $visitor->last_visited_at?->format('d M Y, h:i:s A') ?? '-' }}</div>
          </div>
        </div>
        <div>
          <div style="font-size:11.5px;color:var(--muted);text-transform:uppercase;font-weight:700;">First Entry Page</div>
          <div style="margin-top:4px;font-family:monospace;font-size:13px;">{{ $visitor->first_page ?? '-' }}</div>
        </div>
        <div>
          <div style="font-size:11.5px;color:var(--muted);text-transform:uppercase;font-weight:700;">Initial Referrer</div>
          <div style="margin-top:4px;font-size:12.5px;word-break:break-all;">{{ $visitor->referrer ?? 'Direct Visit' }}</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Pages Summary -->
  <div class="panel">
    <div class="panel__head">
      <div class="panel__title"><i class="fa-solid fa-layer-group" style="color:var(--orange);"></i> Pages Visited Summary</div>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Page Path</th>
            <th>Page Title</th>
            <th>Times Visited</th>
            <th>Last Viewed</th>
          </tr>
        </thead>
        <tbody>
          @forelse($visitedPagesSummary as $row)
            <tr>
              <td style="font-family:monospace;font-weight:600;">{{ $row->page_path }}</td>
              <td>{{ $row->page_title ?? '-' }}</td>
              <td><span class="badge badge-blue">{{ $row->view_count }}x</span></td>
              <td>{{ $row->last_viewed_at ? \Illuminate\Support\Carbon::parse($row->last_viewed_at)->format('d M Y, h:i A') : '-' }}</td>
            </tr>
          @empty
            <tr><td colspan="4" style="text-align:center;color:var(--muted);padding:20px;">No pages recorded.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Full Chronological Visit History -->
  <div class="panel">
    <div class="panel__head">
      <div class="panel__title"><i class="fa-solid fa-clock-rotate-left" style="color:var(--orange);"></i> Full Page Visit History</div>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Page Path</th>
            <th>Page Title</th>
            <th>Referrer</th>
            <th>Visited Date &amp; Time</th>
          </tr>
        </thead>
        <tbody>
          @forelse($pageVisits as $index => $visit)
            <tr>
              <td>{{ $pageVisits->firstItem() + $index }}</td>
              <td>
                <a href="{{ $visit->page_url }}" target="_blank" style="font-family:monospace;color:var(--info);font-weight:600;">
                  {{ $visit->page_path }} <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:10px;"></i>
                </a>
              </td>
              <td>{{ $visit->page_title ?? '-' }}</td>
              <td style="font-size:12px;color:var(--muted);max-width:260px;word-break:break-all;">{{ $visit->referrer ?? 'Direct' }}</td>
              <td>{{ $visit->visited_at?->format('d M Y, h:i:s A') ?? '-' }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="5" style="text-align:center;color:var(--muted);padding:24px;">No visit history recorded.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @include('admin.partials.pagination', ['paginator' => $pageVisits])
  </div>
@endsection
