@extends('layouts.app')

@section('title', 'Blogs — Pearlcon Rail Services Ltd')
@section('meta_description', 'Read the latest insights, updates, and industry articles from Pearlcon Rail Services Ltd on global railway procurement and sourcing.')

@push('styles')
<style>
  .blogs-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
  }
  .blog-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
  }
  .blog-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 32px rgba(13, 31, 60, 0.09);
    border-color: #E98423;
  }
  .blog-card__media {
    aspect-ratio: 16 / 10;
    background: #0D1F3C;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .blog-card__media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.35s ease;
  }
  .blog-card:hover .blog-card__media img {
    transform: scale(1.04);
  }
  .blog-card__placeholder {
    color: rgba(255,255,255,0.35);
    font-size: 40px;
  }
  .blog-card__body {
    padding: 22px;
    display: flex;
    flex-direction: column;
    flex: 1;
  }
  .blog-card__date {
    font-size: 12.5px;
    color: #E98423;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 6px;
  }
  .blog-card__title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #0D1F3C;
    line-height: 1.35;
    margin-bottom: 10px;
  }
  .blog-card__title a:hover {
    color: #E98423;
  }
  .blog-card__excerpt {
    font-size: 0.94rem;
    color: #475569;
    line-height: 1.65;
    margin-bottom: 18px;
    flex: 1;
  }
  .blog-card__cta {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #0D1F3C;
    font-weight: 700;
    font-size: 0.92rem;
    border-top: 1px solid #F1F5F9;
    padding-top: 14px;
  }
  .blog-card__cta:hover {
    color: #E98423;
  }
  .blog-pagination {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-top: 40px;
    flex-wrap: wrap;
  }
  .blog-pagination a,
  .blog-pagination span {
    padding: 8px 14px;
    border: 1px solid #CBD5E1;
    border-radius: 7px;
    font-size: 14px;
    font-weight: 600;
    color: #0D1F3C;
    background: #FFFFFF;
  }
  .blog-pagination .is-active {
    background: #0D1F3C;
    color: #FFFFFF;
    border-color: #0D1F3C;
  }
  .blog-pagination .is-disabled {
    opacity: 0.45;
  }
  @media (max-width: 992px) {
    .blogs-grid { grid-template-columns: repeat(2, 1fr); }
  }
  @media (max-width: 640px) {
    .blogs-grid { grid-template-columns: 1fr; }
  }
</style>
@endpush

@section('content')
<!-- Inner Hero -->
<section class="hero--inner" aria-label="Page Header">
  <div class="container">
    <div class="breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span>/</span>
      <span>Blogs</span>
    </div>
    <h1>Blogs</h1>
    <p>Insights, updates, and industry perspectives from Pearlcon Rail Services.</p>
  </div>
</section>

<!-- Blogs Grid -->
<section class="section section--light" aria-label="Blog Articles">
  <div class="container">
    @if($blogs && $blogs->count() > 0)
      <div class="blogs-grid">
        @foreach($blogs as $blog)
          <article class="blog-card">
            <a href="{{ route('blogs.show', $blog->slug) }}" class="blog-card__media" aria-label="{{ $blog->title }}">
              @if($blog->image_url)
                <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" loading="lazy">
              @else
                <i class="fa-solid fa-newspaper blog-card__placeholder"></i>
              @endif
            </a>
            <div class="blog-card__body">
              <div class="blog-card__date">
                <i class="fa-regular fa-calendar"></i>
                <span>{{ $blog->created_at?->format('d M Y') }}</span>
              </div>
              <h2 class="blog-card__title">
                <a href="{{ route('blogs.show', $blog->slug) }}">{{ $blog->title }}</a>
              </h2>
              <p class="blog-card__excerpt">{{ $blog->excerpt }}</p>
              <a href="{{ route('blogs.show', $blog->slug) }}" class="blog-card__cta">
                Read More <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
          </article>
        @endforeach
      </div>

      @if($blogs->hasPages())
        <div class="blog-pagination">
          @if($blogs->onFirstPage())
            <span class="is-disabled">&laquo; Prev</span>
          @else
            <a href="{{ $blogs->previousPageUrl() }}">&laquo; Prev</a>
          @endif

          @foreach($blogs->getUrlRange(1, $blogs->lastPage()) as $page => $url)
            @if($page == $blogs->currentPage())
              <span class="is-active">{{ $page }}</span>
            @else
              <a href="{{ $url }}">{{ $page }}</a>
            @endif
          @endforeach

          @if($blogs->hasMorePages())
            <a href="{{ $blogs->nextPageUrl() }}">Next &raquo;</a>
          @else
            <span class="is-disabled">Next &raquo;</span>
          @endif
        </div>
      @endif
    @else
      <div style="text-align:center;padding:64px 20px;background:#FFFFFF;border:1px solid #E2E8F0;border-radius:12px;">
        <i class="fa-regular fa-newspaper" style="font-size:48px;color:#94A3B8;margin-bottom:16px;"></i>
        <h2 style="color:#0D1F3C;font-size:1.5rem;margin-bottom:8px;">No Blog Posts Published Yet</h2>
        <p style="color:#64748B;max-width:460px;margin:0 auto 24px;">Check back soon for new articles and updates.</p>
        <a href="{{ route('home') }}" class="btn btn--primary">Back to Home</a>
      </div>
    @endif
  </div>
</section>
@endsection
