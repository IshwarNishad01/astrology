<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductCategoryController extends Controller
{
    public function index()
    {
        $categories = ProductCategory::withCount('products')->latest()->get();
        return view('admin.product-categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100|unique:product_categories,name',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'description' => 'nullable|string|max:500',
            'status'      => 'nullable|boolean',
        ]);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;
        while (ProductCategory::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('product-categories', 'public');
        }

        ProductCategory::create([
            'name'        => $validated['name'],
            'slug'        => $slug,
            'image'       => $imagePath,
            'description' => $validated['description'] ?? null,
            'status'      => $request->boolean('status', true),
        ]);

        return redirect()->route('admin.product-categories.index')->with('success', 'Product category created successfully.');
    }

    public function update(Request $request, ProductCategory $productCategory)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100|unique:product_categories,name,' . $productCategory->id,
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'description' => 'nullable|string|max:500',
            'status'      => 'nullable|boolean',
        ]);

        $slug = $productCategory->slug;
        if ($validated['name'] !== $productCategory->name) {
            $baseSlug = Str::slug($validated['name']);
            $slug = $baseSlug;
            $counter = 1;
            while (ProductCategory::where('slug', $slug)->where('id', '!=', $productCategory->id)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
        }

        $imagePath = $productCategory->image;
        if ($request->hasFile('image')) {
            if ($productCategory->image && Storage::disk('public')->exists($productCategory->image)) {
                Storage::disk('public')->delete($productCategory->image);
            }
            $imagePath = $request->file('image')->store('product-categories', 'public');
        }

        $productCategory->update([
            'name'        => $validated['name'],
            'slug'        => $slug,
            'image'       => $imagePath,
            'description' => $validated['description'] ?? null,
            'status'      => $request->boolean('status'),
        ]);

        return redirect()->route('admin.product-categories.index')->with('success', 'Product category updated successfully.');
    }

    public function destroy(ProductCategory $productCategory)
    {
        if ($productCategory->image && Storage::disk('public')->exists($productCategory->image)) {
            Storage::disk('public')->delete($productCategory->image);
        }

        $productCategory->delete();
        return redirect()->route('admin.product-categories.index')->with('success', 'Product category deleted successfully.');
    }
}

