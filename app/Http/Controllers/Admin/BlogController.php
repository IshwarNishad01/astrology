<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::with('category');

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status === '1');
        }

        $blogs = $query->latest()->get();
        $categories = BlogCategory::orderBy('name')->get(['id', 'name']);

        return view('admin.blogs.index', compact('blogs', 'categories'));
    }

    public function create()
    {
        $categories = BlogCategory::where('status', true)->orderBy('name')->get();
        return view('admin.blogs.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'       => 'nullable|exists:blog_categories,id',
            'title'             => 'required|string|max:255',
            'short_description' => 'nullable|string|max:500',
            'content'           => 'required|string',
            'author'            => 'nullable|string|max:100',
            'image'             => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status'            => 'nullable|boolean',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('blogs', 'public');
        }

        // Generate unique slug
        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug;
        $counter = 1;
        while (Blog::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        Blog::create([
            'category_id'       => $validated['category_id'] ?? null,
            'title'             => $validated['title'],
            'slug'              => $slug,
            'image'             => $imagePath,
            'short_description' => $validated['short_description'] ?? null,
            'content'           => $validated['content'],
            'author'            => $validated['author'] ?: 'Admin',
            'status'            => $request->boolean('status', true),
        ]);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog created successfully.');
    }

    public function edit(Blog $blog)
    {
        $categories = BlogCategory::where('status', true)->orderBy('name')->get();
        return view('admin.blogs.edit', compact('blog', 'categories'));
    }

    public function update(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'category_id'       => 'nullable|exists:blog_categories,id',
            'title'             => 'required|string|max:255',
            'short_description' => 'nullable|string|max:500',
            'content'           => 'required|string',
            'author'            => 'nullable|string|max:100',
            'image'             => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status'            => 'nullable|boolean',
        ]);

        $imagePath = $blog->image;
        if ($request->hasFile('image')) {
            if ($blog->image && Storage::disk('public')->exists($blog->image)) {
                Storage::disk('public')->delete($blog->image);
            }
            $imagePath = $request->file('image')->store('blogs', 'public');
        }

        // Update slug if title changed
        $slug = $blog->slug;
        if ($validated['title'] !== $blog->title) {
            $baseSlug = Str::slug($validated['title']);
            $slug = $baseSlug;
            $counter = 1;
            while (Blog::where('slug', $slug)->where('id', '!=', $blog->id)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
        }

        $blog->update([
            'category_id'       => $validated['category_id'] ?? null,
            'title'             => $validated['title'],
            'slug'              => $slug,
            'image'             => $imagePath,
            'short_description' => $validated['short_description'] ?? null,
            'content'           => $validated['content'],
            'author'            => $validated['author'] ?: 'Admin',
            'status'            => $request->boolean('status'),
        ]);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog updated successfully.');
    }

    public function destroy(Blog $blog)
    {
        if ($blog->image && Storage::disk('public')->exists($blog->image)) {
            Storage::disk('public')->delete($blog->image);
        }

        $blog->delete();

        return redirect()->route('admin.blogs.index')->with('success', 'Blog deleted successfully.');
    }
}

