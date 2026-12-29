@extends('admin.layouts.app')

@section('title', $blog->exists ? 'Edit Blog' : 'Add Blog')
@section('page_title', $blog->exists ? 'Edit Blog' : 'Add New Blog')

@push('styles')
  <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
  <style>
    .quill-wrapper {
      position: relative;
      z-index: 1;
      width: 100%;
    }
    .ql-toolbar.ql-snow {
      border-color: #CBD5E1;
      border-radius: 8px 8px 0 0;
      background: #F8FAFC;
    }
    .ql-container.ql-snow {
      height: auto !important;
      min-height: 280px;
      max-height: 550px;
      overflow-y: auto;
      border-color: #CBD5E1;
      border-radius: 0 0 8px 8px;
      font-size: 15px;
      font-family: 'Space Grotesk', sans-serif;
      background: #FFFFFF;
    }
    .ql-editor {
      height: auto !important;
      min-height: 280px;
      line-height: 1.7;
    }
    .blog-form-actions {
      position: relative;
      z-index: 10;
      display: flex;
      gap: 10px;
      margin-top: 22px;
      padding-top: 18px;
      border-top: 1px solid var(--border);
      flex-wrap: wrap;
    }
    .img-preview-box {
      margin-top: 10px;
      display: flex;
      align-items: center;
      gap: 14px;
      flex-wrap: wrap;
    }
    .img-preview-box img {
      max-width: 240px;
      max-height: 150px;
      border-radius: 8px;
      border: 1px solid var(--border);
      object-fit: cover;
    }
    .form-grid > * { min-width: 0; }
    .seo-card {
      margin-top: 24px;
      background: #FFFFFF;
      border: 1px solid #E2E8F0;
      border-radius: 12px;
      padding: 22px 24px;
    }
    .seo-card__head {
      display: flex;
      align-items: center;
      gap: 9px;
      font-size: 16px;
      font-weight: 700;
      color: #0D1F3C;
      padding-bottom: 14px;
      margin-bottom: 18px;
      border-bottom: 1px solid #F1F5F9;
    }
    .seo-card__head i {
      color: #0F766E;
      font-size: 18px;
    }
    .seo-label {
      display: block;
      font-size: 11.5px;
      font-weight: 700;
      color: #334155;
      letter-spacing: 0.04em;
      text-transform: uppercase;
      margin-bottom: 6px;
    }
  </style>
@endpush

@section('content')
  <div style="margin-bottom:16px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
    <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline btn-sm">
      <i class="fa-solid fa-arrow-left"></i> Back to Blogs
    </a>
    @if($blog->exists && $blog->is_active)
      <a href="{{ route('blogs.show', $blog->slug) }}" target="_blank" class="btn btn-navy btn-sm">
        <i class="fa-solid fa-eye"></i> Preview Live Blog
      </a>
    @endif
  </div>

  <div class="panel">
    <div class="panel__head">
      <div class="panel__title">
        <i class="fa-solid fa-pen-nib" style="color:var(--orange);"></i>
        {{ $blog->exists ? 'Edit Blog Post' : 'Create Blog Post' }}
      </div>
    </div>
    <div class="panel__body">
      <form id="blogForm" method="POST" enctype="multipart/form-data" action="{{ $blog->exists ? route('admin.blogs.update', $blog) : route('admin.blogs.store') }}">
        @csrf
        @if($blog->exists)
          @method('PUT')
        @endif

        <div class="form-grid">
          <div class="form-group full">
            <label class="form-label" for="title">Blog Title *</label>
            <input type="text" id="title" name="title" value="{{ old('title', $blog->title) }}" class="form-control" placeholder="Enter blog title..." required>
          </div>

          <div class="form-group">
            <label class="form-label" for="slug">URL Slug (auto-generated if blank)</label>
            <input type="text" id="slug" name="slug" value="{{ old('slug', $blog->slug) }}" class="form-control" placeholder="my-blog-post-url">
            <div class="form-help">Frontend URL: /blogs/<span id="slugPreview">{{ old('slug', $blog->slug ?: 'your-slug') }}</span></div>
          </div>

          <div class="form-group">
            <label class="form-label" for="is_active">Status *</label>
            <select id="is_active" name="is_active" class="form-control" required>
              <option value="1" {{ (string) old('is_active', $blog->is_active ? '1' : '0') === '1' ? 'selected' : '' }}>Active (Visible on Website)</option>
              <option value="0" {{ (string) old('is_active', $blog->is_active ? '1' : '0') === '0' ? 'selected' : '' }}>Inactive (Hidden / Draft)</option>
            </select>
          </div>

          <div class="form-group full">
            <label class="form-label" for="image">Featured Image</label>
            <input type="file" id="image" name="image" class="form-control" accept="image/png,image/jpeg,image/webp,image/gif">
            <div class="form-help">JPG, PNG, WEBP, or GIF (Max 5 MB). Saved directly to <code>public/uploads/blogs/</code>.</div>

            <div class="img-preview-box" id="imagePreviewBox">
              @if($blog->image_url)
                <img src="{{ $blog->image_url }}" alt="Current Blog Image" id="imagePreview">
                <label style="display:inline-flex;align-items:center;gap:6px;font-size:13px;color:var(--danger);cursor:pointer;">
                  <input type="checkbox" name="remove_image" value="1"> Remove current image
                </label>
              @else
                <img src="" alt="Preview" id="imagePreview" style="display:none;">
              @endif
            </div>
          </div>

          <div class="form-group full">
            <label class="form-label">Description (Rich Text Editor) *</label>
            <div class="quill-wrapper">
              <div id="quillEditor">{!! old('description', $blog->description) !!}</div>
            </div>
            <textarea name="description" id="descriptionInput" style="display:none;">{{ old('description', $blog->description) }}</textarea>
            <div class="form-help">Jo formatting, heading, bold, color, list, link, alignment ya image aap editor me dalenge, website par bilkul same show hoga.</div>
          </div>
        </div>

        <!-- SEO, ARO (Audience Optimization) & GEO Targeting -->
        <div class="seo-card">
          <div class="seo-card__head">
            <i class="fa-solid fa-bullseye"></i>
            <span>SEO, ARO (Audience Optimization) &amp; GEO Targeting</span>
          </div>

          <div class="form-grid">
            <div class="form-group">
              <label class="seo-label" for="meta_title">Meta Title (SEO / ARO)</label>
              <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $blog->meta_title) }}" class="form-control" placeholder="Custom browser title (defaults to article title)">
            </div>

            <div class="form-group">
              <label class="seo-label" for="seo_keywords">SEO Keywords</label>
              <input type="text" id="seo_keywords" name="seo_keywords" value="{{ old('seo_keywords', $blog->seo_keywords) }}" class="form-control" placeholder="e.g. UK networking, enterprise, London business">
            </div>

            <div class="form-group">
              <label class="seo-label" for="geo_region">GEO Region (Location Targeting)</label>
              <input type="text" id="geo_region" name="geo_region" value="{{ old('geo_region', $blog->geo_region) }}" class="form-control" placeholder="GB-UKM">
            </div>

            <div class="form-group">
              <label class="seo-label" for="geo_place_name">GEO Place Name</label>
              <input type="text" id="geo_place_name" name="geo_place_name" value="{{ old('geo_place_name', $blog->geo_place_name) }}" class="form-control" placeholder="United Kingdom">
            </div>

            <div class="form-group full" style="margin-bottom:0;">
              <label class="seo-label" for="meta_description">Meta Description</label>
              <textarea id="meta_description" name="meta_description" class="form-control" rows="3" style="min-height:84px;" placeholder="Search engine snippet description...">{{ old('meta_description', $blog->meta_description) }}</textarea>
            </div>
          </div>
        </div>

        <div class="blog-form-actions">
          <button type="submit" class="btn btn-primary" id="saveBlogBtn">
            <i class="fa-solid fa-floppy-disk"></i> {{ $blog->exists ? 'Update Blog' : 'Publish / Save Blog' }}
          </button>
          <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline">Cancel</a>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
  <script>
    (function () {
      const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

      const quill = new Quill('#quillEditor', {
        theme: 'snow',
        placeholder: 'Write your blog content here...',
        modules: {
          toolbar: {
            container: [
              [{ header: [1, 2, 3, 4, false] }],
              [{ size: ['small', false, 'large', 'huge'] }],
              ['bold', 'italic', 'underline', 'strike'],
              [{ color: [] }, { background: [] }],
              [{ align: [] }],
              [{ list: 'ordered' }, { list: 'bullet' }],
              [{ indent: '-1' }, { indent: '+1' }],
              ['blockquote', 'code-block'],
              ['link', 'image'],
              ['clean']
            ],
            handlers: {
              image: function () {
                const fileInput = document.createElement('input');
                fileInput.setAttribute('type', 'file');
                fileInput.setAttribute('accept', 'image/png,image/jpeg,image/webp,image/gif');
                fileInput.click();

                fileInput.onchange = async () => {
                  const file = fileInput.files[0];
                  if (!file) return;
                  const formData = new FormData();
                  formData.append('image', file);
                  try {
                    const res = await fetch('{{ route('admin.blogs.upload-image') }}', {
                      method: 'POST',
                      headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                      body: formData
                    });
                    const data = await res.json();
                    if (res.ok && data.url) {
                      const range = quill.getSelection(true);
                      quill.insertEmbed(range.index, 'image', data.url);
                      quill.setSelection(range.index + 1);
                    } else {
                      alert(data.message || 'Image upload failed.');
                    }
                  } catch (e) {
                    alert('Could not upload image.');
                  }
                };
              }
            }
          }
        }
      });

      const form = document.getElementById('blogForm');
      const descInput = document.getElementById('descriptionInput');

      function syncDescription() {
        const html = quill.root.innerHTML;
        const text = quill.getText().trim();
        descInput.value = (text === '' && !html.includes('<img')) ? '' : html;
      }

      quill.on('text-change', syncDescription);

      form.addEventListener('submit', function () {
        syncDescription();
      });

      // Live slug preview
      const titleEl = document.getElementById('title');
      const slugEl = document.getElementById('slug');
      const slugPreview = document.getElementById('slugPreview');
      function toSlug(v) {
        return v.toLowerCase().trim().replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-').replace(/-+/g, '-');
      }
      titleEl.addEventListener('input', function () {
        if (!slugEl.dataset.touched && !{{ $blog->exists ? 'true' : 'false' }}) {
          const s = toSlug(titleEl.value);
          slugEl.value = s;
          slugPreview.textContent = s || 'your-slug';
        }
      });
      slugEl.addEventListener('input', function () {
        slugEl.dataset.touched = '1';
        slugPreview.textContent = toSlug(slugEl.value) || 'your-slug';
      });

      // Featured image preview
      const imgInput = document.getElementById('image');
      const imgPreview = document.getElementById('imagePreview');
      imgInput.addEventListener('change', function () {
        const file = this.files && this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (e) {
          imgPreview.src = e.target.result;
          imgPreview.style.display = 'block';
        };
        reader.readAsDataURL(file);
      });
    })();
  </script>
@endpush
