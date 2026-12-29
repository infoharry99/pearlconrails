@extends('admin.layouts.app')

@section('title', 'Blogs')
@section('page_title', 'Manage Blogs')

@section('content')
  <div class="panel">
    <div class="panel__head">
      <div class="panel__title"><i class="fa-solid fa-newspaper" style="color:var(--orange);"></i> All Blogs</div>
      <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
        <form method="GET" action="{{ route('admin.blogs.index') }}" class="filters">
          <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search title or slug...">
          <select name="status" class="form-control" style="min-width:130px;">
            <option value="">All Status</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
          </select>
          <button type="submit" class="btn btn-navy btn-sm"><i class="fa-solid fa-magnifying-glass"></i> Filter</button>
          @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline btn-sm">Reset</a>
          @endif
        </form>
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary btn-sm">
          <i class="fa-solid fa-plus"></i> Add Blog
        </a>
      </div>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Image</th>
            <th>Title</th>
            <th>SEO / GEO Targeting</th>
            <th>Status</th>
            <th>Created</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($blogs as $index => $blog)
            <tr>
              <td>{{ $blogs->firstItem() + $index }}</td>
              <td>
                @if($blog->image_url)
                  <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="thumb">
                @else
                  <span class="thumb-empty"><i class="fa-solid fa-image"></i></span>
                @endif
              </td>
              <td>
                <strong style="color:var(--navy);">{{ $blog->title }}</strong>
                <div style="font-size:12px;color:var(--muted);font-family:monospace;">/blogs/{{ $blog->slug }}</div>
              </td>
              <td style="font-size:12px;max-width:260px;">
                @if($blog->meta_title)
                  <div style="color:var(--navy);font-weight:600;margin-bottom:3px;" title="Meta Title">
                    <i class="fa-solid fa-heading" style="color:#0F766E;width:14px;"></i>
                    {{ \Illuminate\Support\Str::limit($blog->meta_title, 36) }}
                  </div>
                @endif
                @if($blog->geo_region || $blog->geo_place_name)
                  <div style="margin-bottom:3px;">
                    <span class="badge badge-slate" style="font-size:10.5px;padding:2px 8px;">
                      <i class="fa-solid fa-location-dot" style="color:var(--orange);"></i>
                      {{ trim(($blog->geo_region ?? '') . ($blog->geo_region && $blog->geo_place_name ? ' · ' : '') . ($blog->geo_place_name ?? '')) }}
                    </span>
                  </div>
                @endif
                @if($blog->seo_keywords)
                  <div style="color:var(--muted);" title="{{ $blog->seo_keywords }}">
                    <i class="fa-solid fa-tags" style="width:14px;"></i>
                    {{ \Illuminate\Support\Str::limit($blog->seo_keywords, 36) }}
                  </div>
                @endif
                @if(!$blog->meta_title && !$blog->geo_region && !$blog->geo_place_name && !$blog->seo_keywords && !$blog->meta_description)
                  <span style="color:#94A3B8;">Not set</span>
                @endif
              </td>
              <td>
                <form action="{{ route('admin.blogs.toggle-status', $blog) }}" method="POST" style="display:inline;">
                  @csrf
                  @method('PATCH')
                  <button type="submit" class="badge badge-btn {{ $blog->is_active ? 'badge-green' : 'badge-red' }}" title="Click to toggle status">
                    <i class="fa-solid {{ $blog->is_active ? 'fa-circle-check' : 'fa-circle-xmark' }}"></i>
                    {{ $blog->is_active ? 'Active' : 'Inactive' }}
                  </button>
                </form>
              </td>
              <td style="font-size:12.5px;white-space:nowrap;">{{ $blog->created_at?->format('d M Y') }}</td>
              <td>
                <div class="actions">
                  <a href="{{ route('admin.blogs.show', $blog) }}" class="icon-btn icon-btn--view" title="Show Blog &amp; SEO Details">
                    <i class="fa-solid fa-eye"></i>
                  </a>
                  @if($blog->is_active)
                    <a href="{{ route('blogs.show', $blog->slug) }}" target="_blank" class="icon-btn" style="color:#0F766E;" title="Open Live Blog on Website">
                      <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>
                  @endif
                  <a href="{{ route('admin.blogs.edit', $blog) }}" class="icon-btn icon-btn--edit" title="Edit Blog">
                    <i class="fa-solid fa-pen-to-square"></i>
                  </a>
                  <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST" onsubmit="return confirm('Delete this blog permanently?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="icon-btn icon-btn--delete" title="Delete Blog">
                      <i class="fa-solid fa-trash"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" style="text-align:center;color:var(--muted);padding:32px;">
                No blogs added yet. <a href="{{ route('admin.blogs.create') }}" style="color:var(--orange-dark);font-weight:700;">Create your first blog →</a>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @include('admin.partials.pagination', ['paginator' => $blogs])
  </div>
@endsection
