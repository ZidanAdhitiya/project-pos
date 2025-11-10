<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));

        $categories = Category::query()
            ->when($q, function ($qry) use ($q) {
                $qry->where('name', 'like', "%{$q}%");
            })
            ->orderBy('position')
            ->orderBy('name')
            ->paginate(10, ['*'], 'categories_page')
            ->withQueryString();

        $products = Product::with('category')
            ->when($q, function ($qry) use ($q) {
                $qry->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('product_code', 'like', "%{$q}%")
                        ->orWhere('barcode', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'products_page')
            ->withQueryString();

        return view('admin.catalog.index', [
            'q' => $q,
            'categories' => $categories,
            'products' => $products,
        ]);
    }

    // Categories
    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'integer'],
        ]);
        $slug = Str::slug($data['name']);
        // Ensure unique slug
        $original = $slug; $i = 1;
        while (Category::where('slug', $slug)->exists()) {
            $slug = $original.'-'.($i++);
        }
        $cat = new Category();
        $cat->name = $data['name'];
        $cat->slug = $slug;
        $cat->description = $data['description'] ?? null;
        $cat->image = $data['image'] ?? null;
        $cat->position = $data['position'] ?? 0;
        $cat->save();

        return back()->with('status', 'Category created.');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'integer'],
        ]);
        // Update slug if name changed
        if ($category->name !== $data['name']) {
            $slug = Str::slug($data['name']);
            $original = $slug; $i = 1;
            while (Category::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
                $slug = $original.'-'.($i++);
            }
            $category->slug = $slug;
        }
        $category->name = $data['name'];
        $category->description = $data['description'] ?? null;
        $category->image = $data['image'] ?? null;
        $category->position = $data['position'] ?? 0;
        $category->save();

        return back()->with('status', 'Category updated.');
    }

    public function destroyCategory(Category $category)
    {
        // Optional: prevent delete if has products
        if (Product::where('category_id', $category->id)->exists()) {
            return back()->with('status', 'Cannot delete category with products.');
        }
        $category->delete();
        return back()->with('status', 'Category deleted.');
    }

    // Products
    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'status_active' => ['nullable', 'boolean'],
        ]);
        $slug = Str::slug($data['name']);
        $original = $slug; $i = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $original.'-'.($i++);
        }
        $p = new Product();
        $p->name = $data['name'];
        $p->slug = $slug;
        $p->category_id = $data['category_id'];
        $p->description = $data['description'] ?? null;
        $p->status_active = $request->boolean('status_active');
        $p->save();

        return back()->with('status', 'Product created.');
    }

    public function updateProduct(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'status_active' => ['nullable', 'boolean'],
        ]);
        if ($product->name !== $data['name']) {
            $slug = Str::slug($data['name']);
            $original = $slug; $i = 1;
            while (Product::where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
                $slug = $original.'-'.($i++);
            }
            $product->slug = $slug;
        }
        $product->name = $data['name'];
        $product->category_id = $data['category_id'];
        $product->description = $data['description'] ?? null;
        $product->status_active = $request->boolean('status_active');
        $product->save();

        return back()->with('status', 'Product updated.');
    }

    public function destroyProduct(Product $product)
    {
        $product->delete();
        return back()->with('status', 'Product deleted.');
    }
}
