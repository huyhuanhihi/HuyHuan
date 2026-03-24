<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $keyword    = $request->input('keyword');
        $categoryId = $request->input('category_id');

        $products = Product::query()
            ->where('is_delete', false)
            ->with('category')
            ->when($keyword, fn($q) => $q->where('name', 'like', '%' . $keyword . '%'))
            ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::where('is_delete', false)->orderBy('name')->get();

        return view('admin.product.index', compact('products', 'categories', 'keyword', 'categoryId'));
    }

    public function create()
    {
        $categories = Category::where('is_delete', false)->orderBy('name')->get();
        return view('admin.product.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['nullable', Rule::exists('categories', 'id')],
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'sale_price'  => 'nullable|numeric|min:0|lte:price',
            'stock'       => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image'       => 'nullable|string|max:255',
        ]);

        Product::create([
            'category_id' => $validated['category_id'] ?? null,
            'name'        => $validated['name'],
            'price'       => $validated['price'],
            'sale_price'  => $validated['sale_price'] ?? null,
            'stock'       => $validated['stock'],
            'description' => $validated['description'] ?? null,
            'image'       => $validated['image'] ?? null,
            'is_active'   => $request->has('is_active'),
            'is_delete'   => false,
        ]);

        return redirect()->route('product.index')->with('success', 'Sản phẩm đã được thêm thành công!');
    }

    public function edit($id)
    {
        $product    = Product::where('is_delete', false)->findOrFail($id);
        $categories = Category::where('is_delete', false)->orderBy('name')->get();
        return view('admin.product.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'category_id' => ['nullable', Rule::exists('categories', 'id')],
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'sale_price'  => 'nullable|numeric|min:0|lte:price',
            'stock'       => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image'       => 'nullable|string|max:255',
        ]);

        $product = Product::where('is_delete', false)->findOrFail($id);
        $product->update([
            'category_id' => $validated['category_id'] ?? null,
            'name'        => $validated['name'],
            'price'       => $validated['price'],
            'sale_price'  => $validated['sale_price'] ?? null,
            'stock'       => $validated['stock'],
            'description' => $validated['description'] ?? null,
            'image'       => $validated['image'] ?? null,
            'is_active'   => $request->has('is_active'),
        ]);

        return redirect()->route('product.index')->with('success', 'Sản phẩm đã được cập nhật thành công!');
    }

    public function destroy($id)
    {
        $product = Product::where('is_delete', false)->findOrFail($id);
        $product->update(['is_delete' => true]);

        return redirect()->route('product.index')->with('success', 'Sản phẩm đã được xóa thành công!');
    }
}
