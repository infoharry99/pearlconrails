<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Support\Facades\Schema;

class BlogController extends Controller
{
    public function index()
    {
        if (!Schema::hasTable('blogs')) {
            $blogs = collect();
            return view('pages.blogs.index', ['blogs' => null]);
        }

        $blogs = Blog::active()
            ->orderByDesc('created_at')
            ->paginate(9);

        return view('pages.blogs.index', compact('blogs'));
    }

    public function show(string $slug)
    {
        abort_unless(Schema::hasTable('blogs'), 404);

        $blog = Blog::active()
            ->where('slug', $slug)
            ->firstOrFail();

        $recentBlogs = Blog::active()
            ->where('id', '!=', $blog->id)
            ->orderByDesc('created_at')
            ->limit(4)
            ->get();

        return view('pages.blogs.show', compact('blog', 'recentBlogs'));
    }
}
