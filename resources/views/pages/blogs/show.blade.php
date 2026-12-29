@extends('layouts.app')

@section('title', $blog->meta_title ?: ($blog->title . ' — Blogs | Pearlcon Rail Services'))
@section('meta_description', $blog->meta_description ?: $blog->excerpt)

@push('meta')
  @if($blog->seo_keywords)
    <meta name="keywords" content="{{ $blog->seo_keywords }}">
  @endif
  @if($blog->geo_region)
    <meta name="geo.region" content="{{ $blog->geo_region }}">
  @endif
  @if($blog->geo_place_name)
    <meta name="geo.placename" content="{{ $blog->geo_place_name }}">
  @endif
  <meta property="og:title" content="{{ $blog->meta_title ?: $blog->title }}">
  <meta property="og:description" content="{{ $blog->meta_description ?: $blog->excerpt }}">
  @if($blog->image_url)
    <meta property="og:image" content="{{ $blog->image_url }}">
  @endif
@endpush

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<style>
  .blog-detail-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 320px;
    gap: 36px;
    align-items: start;
  }
  .blog-article {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    overflow: hidden;
  }
  .blog-article__hero-img {
    width: 100%;
    max-height: 460px;
    object-fit: cover;
    display: block;
    background: #0D1F3C;
  }
  .blog-article__content {
    padding: 34px 36px;
  }
  .blog-article__meta {
    display: flex;
    align-items: center;
    gap: 16px;
    color: #E98423;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 18px;
  }
  /* Preserve exact Quill rich-text editor appearance on frontend */
  .blog-rich-content.ql-editor {
    padding: 0;
    font-size: 16px;
    line-height: 1.8;
    color: #1E293B;
    overflow: visible;
  }
  .blog-rich-content.ql-editor h1,
  .blog-rich-content.ql-editor h2,
  .blog-rich-content.ql-editor h3,
  .blog-rich-content.ql-editor h4 {
    color: #0D1F3C;
    margin-top: 1.1em;
    margin-bottom: 0.45em;
  }
  .blog-rich-content.ql-editor p {
    margin-bottom: 0.85em;
  }
  .blog-rich-content.ql-editor ul,
  .blog-rich-content.ql-editor ol {
    padding-left: 1.6em;
    margin-bottom: 0.9em;
  }
  .blog-rich-content.ql-editor li {
    margin-bottom: 0.35em;
  }
  .blog-rich-content.ql-editor strong { font-weight: 700; }
  .blog-rich-content.ql-editor em { font-style: italic; }
  .blog-rich-content.ql-editor u { text-decoration: underline; }
  .blog-rich-content.ql-editor img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 14px 0;
  }
  .blog-rich-content.ql-editor a {
    color: #E98423;
    text-decoration: underline;
  }
  .blog-rich-content.ql-editor blockquote {
    border-left: 4px solid #E98423;
    background: #F8FAFC;
    padding: 12px 18px;
    margin: 16px 0;
    color: #334155;
  }
  .blog-sidebar-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 24px;
    position: sticky;
    top: 100px;
  }
  .blog-sidebar-card h3 {
    color: #0D1F3C;
    font-size: 1.1rem;
    margin-bottom: 16px;
    padding-bottom: 10px;
    border-bottom: 2px solid #E98423;
  }
  .recent-blog-item {
    display: flex;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid #F1F5F9;
    align-items: center;
  }
  .recent-blog-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
  }
  .recent-blog-item img {
    width: 64px;
    height: 48px;
    border-radius: 6px;
    object-fit: cover;
    flex-shrink: 0;
  }
  .recent-blog-item__placeholder {
    width: 64px;
    height: 48px;
    border-radius: 6px;
    background: #0D1F3C;
    color: rgba(255,255,255,0.45);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .recent-blog-item__title {
    font-size: 0.9rem;
    font-weight: 600;
    color: #0D1F3C;
    line-height: 1.35;
  }
  .recent-blog-item:hover .recent-blog-item__title {
    color: #E98423;
  }
  .recent-blog-item__date {
    font-size: 11.5px;
    color: #64748B;
    margin-top: 3px;
  }
  @media (max-width: 992px) {
    .blog-detail-layout { grid-template-columns: 1fr; }
    .blog-article__content { padding: 24px 20px; }
    .blog-sidebar-card { position: static; }
  }
</style>
@endpush

@section('content')
<!-- Inner Hero -->
<section class="hero--inner" aria-label="Blog Header">
  <div class="container">
    <div class="breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span>/</span>
      <a href="{{ route('blogs.index') }}">Blogs</a>
      <span>/</span>
      <span>{{ \Illuminate\Support\Str::limit($blog->title, 45) }}</span>
    </div>
    <h1 style="font-size:clamp(1.85rem, 3.2vw, 2.75rem);line-height:1.2;">{{ $blog->title }}</h1>
  </div>
</section>

<section class="section section--light">
  <div class="container">
    <div class="blog-detail-layout">
      <article class="blog-article">
        @if($blog->image_url)
          <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="blog-article__hero-img">
        @endif

        <div class="blog-article__content">
          <div class="blog-article__meta">
            <span><i class="fa-regular fa-calendar"></i> {{ $blog->created_at?->format('d F Y') }}</span>
          </div>

          <div class="ql-snow">
            <div class="ql-editor blog-rich-content">
              {!! $blog->safe_html !!}
            </div>
          </div>

          @if($blog->geo_region || $blog->geo_place_name || count($blog->seo_keywords_list) > 0)
            <div style="margin-top:28px;padding:16px 18px;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:10px;display:flex;flex-direction:column;gap:10px;">
              @if($blog->geo_region || $blog->geo_place_name)
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;font-size:13px;color:#334155;">
                  <i class="fa-solid fa-location-dot" style="color:#E98423;"></i>
                  <strong style="color:#0D1F3C;">GEO Targeting:</strong>
                  @if($blog->geo_place_name)
                    <span>{{ $blog->geo_place_name }}</span>
                  @endif
                  @if($blog->geo_region)
                    <span style="background:#E2E8F0;color:#0D1F3C;padding:2px 8px;border-radius:999px;font-size:11.5px;font-weight:700;">{{ $blog->geo_region }}</span>
                  @endif
                </div>
              @endif

              @if(count($blog->seo_keywords_list) > 0)
                <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                  <i class="fa-solid fa-tags" style="color:#0F766E;font-size:13px;margin-right:2px;"></i>
                  @foreach($blog->seo_keywords_list as $kw)
                    <span style="background:#FFFFFF;border:1px solid #CBD5E1;color:#334155;padding:3px 10px;border-radius:999px;font-size:12px;font-weight:600;">{{ $kw }}</span>
                  @endforeach
                </div>
              @endif
            </div>
          @endif

          <div style="margin-top:32px;padding-top:20px;border-top:1px solid #E2E8F0;">
            <a href="{{ route('blogs.index') }}" class="btn btn--outline" style="border-color:#0D1F3C;color:#0D1F3C;">
              <i class="fa-solid fa-arrow-left"></i> Back to All Blogs
            </a>
          </div>
        </div>
      </article>

      <aside class="blog-sidebar-card">
        <h3>Recent Blogs</h3>
        @forelse($recentBlogs as $recent)
          <a href="{{ route('blogs.show', $recent->slug) }}" class="recent-blog-item">
            @if($recent->image_url)
              <img src="{{ $recent->image_url }}" alt="{{ $recent->title }}" loading="lazy">
            @else
              <span class="recent-blog-item__placeholder"><i class="fa-solid fa-newspaper"></i></span>
            @endif
            <div>
              <div class="recent-blog-item__title">{{ \Illuminate\Support\Str::limit($recent->title, 52) }}</div>
              <div class="recent-blog-item__date">{{ $recent->created_at?->format('d M Y') }}</div>
            </div>
          </a>
        @empty
          <p style="font-size:13.5px;color:#64748B;">No other articles yet.</p>
        @endforelse
      </aside>
    </div>
  </div>
</section>
@endsection
