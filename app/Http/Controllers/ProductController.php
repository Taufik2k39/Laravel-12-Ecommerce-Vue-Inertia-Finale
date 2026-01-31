<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Requests\ProductRequest;
use Inertia\Response;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;
class ProductController extends Controller
{
    public function __construct() {
    $this->middleware('admin')->only(['edit','update','destroy']);
    }

    public function index(Request $request): Response  
    {
        $search = $request->input('search');
        $products = Product::query()
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->get(['id', 'name', 'price', 'image']);

    return Inertia::render('Products/Index', [
        'products' => Product::all()->map(fn ($product) => [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'image' => $product->image,
            'show_url' => route('products.show', $product),
        ]),
        'create_url' => route('products.create'),
        ]);
    }
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return Inertia::render('Products/Show', [
            'product' => $product,
            'image' => $product->image,
            'edit_url' => route('products.edit',$product),
        ]);
    }
    public function create(): Response
    {
        return inertia('Products/Create', [
            'page_settings' => [
                'title' => 'Create Product',
                'subtitle' => 'Fill out this form to add a new product',
                'method' => 'POST',
                'action' => route('products.store'),
            ],
        ]);
    }
    public function store(ProductRequest $request): RedirectResponse
    {
        $name = $request->name;
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products/images', 'public');
        }
        Product::create([
            'name'        => $name,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'description' => $request->description,
            'image'       => $imagePath,
        ]);
        flashMessage('Product created successfully');
        return back();
    }
    public function edit(Product $product): Response
    {
    return inertia('Products/Edit', [
        'product' => $product,
        'page_settings' => [
            'title'    => 'Edit Product',
            'subtitle' => 'Update the product details below',
            'method'   => 'PUT',
            'action'   => route('products.update', $product),
        ],
      ]);
    } 
    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
    $validated = $request->validated();
    $imagePath = $product->image;
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('products/images', 'public');
    }
    $product->update([
        'name'        => $validated['name'],
        'price'       => $validated['price'],
        'stock'       => $validated['stock'],
        'description' => $validated['description'],
        'image'       => $imagePath,
    ]);
    flashMessage('Product updated successfully');
    return redirect()->route('products.show', $product);
    }
    public function destroy(Product $product): RedirectResponse
    {
        $this->delete_file($product, 'image');
        $product->delete();
        flashMessage('Product deleted successfully');
        return to_route('products.index');
    }
    protected function delete_file(Product $product, string $field): void
    {
        if ($product->$field && file_exists(public_path('storage/' . $product->$field))) {
            unlink(public_path('storage/' . $product->$field));
        }
    }
}
