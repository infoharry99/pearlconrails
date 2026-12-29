@extends('admin.layouts.app')

@section('title', 'Blog Details - ' . $blog->title)
@section('page_title', 'Blog Details & SEO')

@push('styles')
  <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
  <style>
    .detail-kv-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 18px;
    }
    .detail-kv-label {
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--muted);
      margin-bottom: 5px;
    }
    .detail-kv-val {
      font-size: 14px;
      color: var(--navy);
      background: #F8FAFC;
      border: 1px solid #E2E8F0;
      border-radius: 8px;
      padding: 10px 13px;
      word-break: break-word;
    }
    .detail-kv-val--muted { color: #94A3B8; font-style: italic; }
    .kw-chip {
      display: inline-flex;
      align-items: center;
      padding: 3px 10px;
      background: #EFF6FF;
      color: #1E40AF;
      border: 1px solid #BFDBFE;
      border-radius: 999px;
      font-size: 12px;
      font-weight: 600;
      margin: 2px 4px 2px 0;
    }
    .blog-preview-content.ql-editor {
      height: auto !important;
      padding: 0;
      font-size: 15px;
      line-height: 1.75;
      color: #1E293B;
    }
    .blog-preview-content.ql-editor img { max-width: 100%; height: auto; border-radius: 8px; }
    @media (max-width: 800px) { .detail-kv-grid { grid-template-columns: 1fr; } }
  </style>
@endpush

@section('content')
  <div style="margin-bottom:16px;display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
    <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline btn-sm">
      <i class="fa-solid fa-arrow-left"></i> Back to Blogs
    </a>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
      @if($blog->is_active)
        <a href="{{ route('blogs.show', $blog->slug) }}" target="_blank" class="btn btn-navy btn-sm">
          <i class="fa-solid fa-arrow-up-right-from-square"></i> View Live
        </a>
      @endif
      <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-primary btn-sm">
        <i class="fa-solid fa-pen-to-square"></i> Edit Blog
      </a>
    </div>
  </div>

  <!-- Main Blog Info -->
  <div class="panel">
    <div class="panel__head">
      <div class="panel__title"><i class="fa-solid fa-newspaper" style="color:var(--orange);"></i> {{ $blog->title }}</div>
      <span class="badge {{ $blog->is_active ? 'badge-green' : 'badge-red' }}">
        <i class="fa-solid {{ $blog->is_active ? 'fa-circle-check' : 'fa-circle-xmark' }}"></i>
        {{ $blog->is_active ? 'Active' : 'Inactive' }}
      </span>
    </div>
    <div class="panel__body">
      @if($blog->image_url)
        <div style="margin-bottom:20px;">
          <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" style="max-width:460px;width:100%;max-height:280px;object-fit:cover;border-radius:10px;border:1px solid var(--border);">
        </div>
      @endif

      <div class="detail-kv-grid">
        <div>
          <div class="detail-kv-label">URL Slug</div>
          <div class="detail-kv-val" style="font-family:monospace;">/blogs/{{ $blog->slug }}</div>
        </div>
        <div>
          <div class="detail-kv-label">Created / Last Updated</div>
          <div class="detail-kv-val">
            {{ $blog->created_at?->format('d M Y, h:i A') ?? '-' }}
            <span style="color:var(--muted);font-size:12px;"> / {{ $blog->updated_at?->format('d M Y, h:i A') ?? '-' }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- SEO, ARO (Audience Optimization) & GEO Targeting -->
  <div class="panel">
    <div class="panel__head">
      <div class="panel__title">
        <i class="fa-solid fa-bullseye" style="color:#0F766E;"></i>
        SEO, ARO (Audience Optimization) &amp; GEO Targeting
      </div>
    </div>
    <div class="panel__body">
      <div class="detail-kv-grid">
        <div>
          <div class="detail-kv-label">Meta Title (SEO / ARO)</div>
          <div class="detail-kv-val {{ $blog->meta_title ? '' : 'detail-kv-val--muted' }}">
            {{ $blog->meta_title ?: 'Not set (defaults to blog title)' }}
          </div>
        </div>

        <div>
          <div class="detail-kv-label">SEO Keywords</div>
          <div class="detail-kv-val {{ $blog->seo_keywords ? '' : 'detail-kv-val--muted' }}">
            @if(count($blog->seo_keywords_list) > 0)
              @foreach($blog->seo_keywords_list as $kw)
                <span class="kw-chip">{{ $kw }}</span>
              @endforeach
            @else
              Not set
            @endif
          </div>
        </div>

        <div>
          <div class="detail-kv-label">GEO Region (Location Targeting)</div>
          <div class="detail-kv-val {{ $blog->geo_region ? '' : 'detail-kv-val--muted' }}">
            {{ $blog->geo_region ?: 'Not set' }}
          </div>
        </div>

        <div>
          <div class="detail-kv-label">GEO Place Name</div>
          <div class="detail-kv-val {{ $blog->geo_place_name ? '' : 'detail-kv-val--muted' }}">
            {{ $blog->geo_place_name ?: 'Not set' }}
          </div>
        </div>

        <div style="grid-column:1 / -1;">
          <div class="detail-kv-label">Meta Description</div>
          <div class="detail-kv-val {{ $blog->meta_description ? '' : 'detail-kv-val--muted' }}">
            {{ $blog->meta_description ?: 'Not set' }}
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Full Description Preview -->
  <div class="panel">
    <div class="panel__head">
      <div class="panel__title"><i class="fa-solid fa-align-left" style="color:var(--orange);"></i> Description Content</div>
    </div>
    <div class="panel__body">
      <div class="ql-snow">
        <div class="ql-editor blog-preview-content">
          {!! $blog->safe_html !!}
        </div>
      </div>
    </div>
  </div>
@endsection
