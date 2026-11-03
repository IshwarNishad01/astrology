<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = ProductCategory::where('status', true)->orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'       => 'nullable|exists:product_categories,id',
            'name'              => 'required|string|max:255',
            'price'             => 'required|numeric|min:0',
            'mrp'               => 'nullable|numeric|min:0',
            'stock'             => 'required|integer|min:0',
            'short_description' => 'nullable|string|max:500',
            'description'       => 'nullable|string',
            'image'             => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status'            => 'nullable|boolean',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        Product::create([
            'category_id'       => $validated['category_id'] ?? null,
            'name'              => $validated['name'],
            'slug'              => $slug,
            'image'             => $imagePath,
            'price'             => $validated['price'],
            'mrp'               => $validated['mrp'] ?? null,
            'stock'             => $validated['stock'],
            'short_description' => $validated['short_description'] ?? null,
            'description'       => $validated['description'] ?? null,
            'status'            => $request->boolean('status', true),
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $categories = ProductCategory::where('status', true)->orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id'       => 'nullable|exists:product_categories,id',
            'name'              => 'required|string|max:255',
            'price'             => 'required|numeric|min:0',
            'mrp'               => 'nullable|numeric|min:0',
            'stock'             => 'required|integer|min:0',
            'short_description' => 'nullable|string|max:500',
            'description'       => 'nullable|string',
            'image'             => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status'            => 'nullable|boolean',
        ]);

        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $slug = $product->slug;
        if ($validated['name'] !== $product->name) {
            $baseSlug = Str::slug($validated['name']);
            $slug = $baseSlug;
            $counter = 1;
            while (Product::where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
        }

        $product->update([
            'category_id'       => $validated['category_id'] ?? null,
            'name'              => $validated['name'],
            'slug'              => $slug,
            'image'             => $imagePath,
            'price'             => $validated['price'],
            'mrp'               => $validated['mrp'] ?? null,
            'stock'             => $validated['stock'],
            'short_description' => $validated['short_description'] ?? null,
            'description'       => $validated['description'] ?? null,
            'status'            => $request->boolean('status'),
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }
}

