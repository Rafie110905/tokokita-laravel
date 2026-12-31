<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index() { return view('products.index', ['products' => Product::latest()->paginate(8)]); }
    public function create() { return view('products.form', ['product' => new Product]); }
    public function edit(Product $product) { return view('products.form', compact('product')); }
    public function store(Request $r) { return $this->save($r, new Product, 'Game ditambahkan.'); }
    public function update(Request $r, Product $product) { return $this->save($r, $product, 'Game diperbarui.'); }

    public function destroy(Product $product)
    {
        if ($product->image) Storage::disk('public')->delete($product->image);
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Game dihapus.');
    }

    private function save(Request $r, Product $product, string $message)
    {
        $r->merge(['price' => str_replace('.', '', (string) $r->price)]);
        $data = $r->validate([
            'name' => 'required|string|max:255', 'price' => 'required|integer|min:0',
            'description' => 'nullable|string', 'image' => 'nullable|image|max:2048',
        ]);
        unset($data['image']);
        $old = $product->image;
        if ($r->hasFile('image')) $data['image'] = $r->file('image')->store('products', 'public');
        $product->fill($data)->save();
        if ($old && $old !== $product->image) Storage::disk('public')->delete($old);
        return redirect()->route('products.index')->with('success', $message);
    }
}
