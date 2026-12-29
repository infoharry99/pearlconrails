<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::query();

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->query('status') === 'active') {
                $query->where('is_active', true);
            } elseif ($request->query('status') === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $blogs = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        return view('admin.blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('admin.blogs.form', ['blog' => new Blog(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:5120',
            'description' => 'required|string',
            'is_active' => 'required|in:0,1',
        ]);

        $slug = $this->generateUniqueSlug($validated['slug'] ?: $validated['title']);
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $this->storeImage($request->file('image'));
        }

        Blog::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'image' => $imagePath,
            'description' => $validated['description'],
            'is_active' => (bool) ((int) $validated['is_active']),
        ]);

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog created successfully.');
    }

    public function edit(Blog $blog)
    {
        return view('admin.blogs.form', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:5120',
            'remove_image' => 'nullable|in:0,1',
            'description' => 'required|string',
            'is_active' => 'required|in:0,1',
        ]);

        $slug = $this->generateUniqueSlug($validated['slug'] ?: $validated['title'], $blog->id);
        $imagePath = $blog->image;

        if ($request->input('remove_image') === '1' && $imagePath) {
            $this->deleteImage($imagePath);
            $imagePath = null;
        }

        if ($request->hasFile('image')) {
            if ($blog->image) {
                $this->deleteImage($blog->image);
            }
            $imagePath = $this->storeImage($request->file('image'));
        }

        $blog->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'image' => $imagePath,
            'description' => $validated['description'],
            'is_active' => (bool) ((int) $validated['is_active']),
        ]);

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog updated successfully.');
    }

    public function toggleStatus(Blog $blog)
    {
        $blog->update(['is_active' => !$blog->is_active]);

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog status changed to ' . ($blog->is_active ? 'Active' : 'Inactive') . '.');
    }

    public function destroy(Blog $blog)
    {
        if ($blog->image) {
            $this->deleteImage($blog->image);
        }
        $blog->delete();

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog deleted successfully.');
    }

    public function uploadEditorImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:5120',
        ]);

        $path = $this->storeImage($request->file('image'));

        return response()->json([
            'url' => asset($path),
            'path' => $path,
        ]);
    }

    protected function storeImage($file): string
    {
        $dir = public_path('uploads/blogs');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = time() . '_' . Str::random(10) . '.' . $ext;
        $file->move($dir, $filename);

        return 'uploads/blogs/' . $filename;
    }

    protected function deleteImage(?string $relativePath): void
    {
        if (!$relativePath || Str::startsWith($relativePath, ['http://', 'https://', '//'])) {
            return;
        }

        $fullPath = public_path($relativePath);
        if (File::exists($fullPath)) {
            @File::delete($fullPath);
        }
    }

    protected function generateUniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source);
        if ($base === '') {
            $base = 'blog-' . time();
        }

        $slug = $base;
        $counter = 1;

        while (
            Blog::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
