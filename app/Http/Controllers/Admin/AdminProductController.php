<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductFile;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');
        if ($request->filled('search'))   $query->where('name', 'like', '%'.$request->search.'%');
        if ($request->filled('category')) $query->where('category_id', $request->category);
        if ($request->filled('status'))   $query->where('is_active', $request->status === 'active');
        $products   = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::all();
        return view('admin.products.index', compact('products','categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:200',
            'category_id'       => 'required|exists:categories,id',
            'short_description' => 'nullable|string|max:500',
            'description'       => 'nullable|string',
            'price'             => 'required|numeric|min:0',
            'price_sale'        => 'nullable|numeric|min:0',
            'type'              => 'required|in:ebook,source_code,game_account,voucher,other',
            'stock'             => 'nullable|integer',
            'thumbnail'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('thumbnail','gallery_images');
        $data['slug']      = Str::slug($request->name) . '-' . Str::random(5);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['stock']     = $request->stock ?? -1;

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('products/thumbnails', 'public');
        }

        $product = Product::create($data);

        // Gallery
        if ($request->hasFile('gallery_images')) {
            $gallery = [];
            foreach ($request->file('gallery_images') as $img) {
                $gallery[] = $img->store('products/gallery', 'public');
            }
            $product->update(['gallery' => $gallery]);
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->get();
        $product->load('files');
        return view('admin.products.edit', compact('product','categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'        => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'required|numeric|min:0',
            'price_sale'  => 'nullable|numeric|min:0',
            'type'        => 'required|in:ebook,source_code,game_account,voucher,other',
            'thumbnail'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('thumbnail','gallery_images','_token','_method');
        $data['is_active']   = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('thumbnail')) {
            if ($product->thumbnail) \Storage::disk('public')->delete($product->thumbnail);
            $data['thumbnail'] = $request->file('thumbnail')->store('products/thumbnails', 'public');
        }

        $product->update($data);
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        if ($product->thumbnail) \Storage::disk('public')->delete($product->thumbnail);
        $product->delete();
        return response()->json(['success' => true, 'message' => 'Produk berhasil dihapus.']);
    }

    public function uploadFile(Request $request, Product $product)
    {
        $request->validate([
            'file'  => 'required|file|max:51200', // 50MB
            'label' => 'nullable|string|max:100',
        ]);

        $file     = $request->file('file');
        $path     = $file->store('products/files', 'public');

        ProductFile::create([
            'product_id' => $product->id,
            'file_name'  => $file->getClientOriginalName(),
            'file_path'  => $path,
            'file_type'  => $file->getClientMimeType(),
            'file_size'  => $file->getSize(),
            'label'      => $request->label ?? $file->getClientOriginalName(),
        ]);

        return response()->json(['success' => true, 'message' => 'File berhasil diupload!']);
    }

    public function deleteFile(Product $product, ProductFile $file)
    {
        \Storage::disk('public')->delete($file->file_path);
        $file->delete();
        return response()->json(['success' => true, 'message' => 'File berhasil dihapus.']);
    }
}
