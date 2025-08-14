<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
 public function index()
    {
        $query = request()->input('query');
        
        $products = Product::query()
            ->when($query, function($q) use ($query) {
                $q->where(function($subQuery) use ($query) {
                    $subQuery->where('title', 'LIKE', "%{$query}%")
                             ->orWhere('description', 'LIKE', "%{$query}%");
                });
            })
            ->with(['category', 'favorites'])
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('products.index', compact('products'));
    }
public function search(Request $request)
{
    $query = $request->input('query');
    
    $products = Product::when($query, function($q) use ($query) {
            $q->where('title', 'like', "%{$query}%")
              ->orWhere('description', 'like', "%{$query}%");
        })
        ->with(['category', 'favorites'])
        ->latest()
        ->paginate(12)
        ->appends(['query' => $query]);

    return view('products.index', [
        'products' => $products,
        'query' => $query
    ]);
}
public function show(Product $product)
{
    return view('products.show', compact('product'));
}

    public function create()
    {
        
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

          $imagePath = $request->file('image')->store('products', 'public');
    
    $validated['image'] = $imagePath;

    Product::create($validated);

    return redirect()->route('admin.products.index')
        ->with('success', 'Product created successfully');
}

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

public function ShowByCategory($id)
{
    $category = Category::findOrFail($id);
    
    $products = $category->products()
        ->with(['category'])
        ->when(method_exists(Product::class, 'favorites'), function ($query) {
            $query->with('favorites');
        })
        ->latest()
        ->paginate(12);

    return view('products.index', [
        'products' => $products,
        'currentCategory' => $category
    ]);
}

   
}