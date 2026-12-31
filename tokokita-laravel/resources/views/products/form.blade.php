<x-app-layout>
<form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}" class="max-w-xl mx-auto m-6 space-y-4 rounded-lg bg-white p-6 shadow" x-data="{ preview: @js($product->image ? asset('storage/'.$product->image) : null) }">
  @csrf @if ($product->exists) @method('PUT') @endif
  @foreach ($errors->all() as $e)<p class="text-red-600">{{ $e }}</p>@endforeach
  <label class="block">Nama game<input name="name" value="{{ old('name', $product->name) }}" class="block w-full rounded" required></label>
  <label class="block">Harga (Rp)<input name="price" inputmode="numeric" x-mask:dynamic="$money($input, ',', '.', 0)" value="{{ old('price', $product->price !== null ? number_format($product->price, 0, ',', '.') : '') }}" class="block w-full rounded" required></label>
  <label class="block">Deskripsi<textarea name="description" class="block w-full rounded">{{ old('description', $product->description) }}</textarea></label>
  <label class="block">Gambar (maks. 2 MB)<input type="file" name="image" accept="image/*" class="block" @change="if ($event.target.files[0]) preview = URL.createObjectURL($event.target.files[0])"></label>
  <img x-show="preview" :src="preview" alt="Pratinjau" class="h-40 rounded">
  <button class="rounded bg-indigo-600 px-4 py-2 text-white">Simpan</button>
  <a href="{{ route('products.index') }}">Batal</a>
</form>
</x-app-layout>
