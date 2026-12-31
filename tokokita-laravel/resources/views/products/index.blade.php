<x-app-layout>
<div class="min-h-screen bg-slate-900 text-slate-100">
  <div class="max-w-7xl mx-auto p-6">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-gradient-to-r from-violet-700 to-cyan-600 p-8">
      <div>
        <h1 class="text-3xl font-black">TokoKita Game Store</h1>
        <p class="mt-1 text-white/80">{{ $products->total() }} game di katalog</p>
      </div>
      <a href="{{ route('products.create') }}" class="rounded-lg bg-white px-5 py-3 font-bold text-slate-900 hover:bg-cyan-100">+ Tambah game</a>
    </div>

    @if (session('success'))
      <div x-data="{ show: true }" x-show="show" class="mb-4 flex justify-between rounded-lg bg-emerald-600 p-3">
        {{ session('success') }}<button @click="show = false">Tutup</button>
      </div>
    @endif

    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
      @forelse ($products as $p)
        <div x-data="{ confirm: false }" class="flex flex-col overflow-hidden rounded-xl bg-slate-800 shadow-lg ring-1 ring-slate-700 hover:ring-cyan-400">
          @if ($p->image)
            <img src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->name }}" class="h-36 w-full object-cover">
          @else
            <div class="grid h-36 place-items-center bg-slate-700">Belum ada gambar</div>
          @endif
          <div class="flex flex-1 flex-col p-4">
            <h3 class="font-bold">{{ $p->name }}</h3>
            <p class="mt-1 text-xl font-black text-cyan-300">Rp {{ number_format($p->price, 0, ',', '.') }}</p>
            <p class="mt-1 text-sm text-slate-400">{{ $p->description }}</p>
            <div class="mt-auto flex gap-2 pt-4">
              <a href="{{ route('products.edit', $p) }}" class="flex-1 rounded-lg bg-violet-600 py-2 text-center font-bold hover:bg-violet-500">Edit</a>
              <button @click="confirm = true" class="flex-1 rounded-lg bg-rose-600 py-2 font-bold hover:bg-rose-500">Hapus</button>
            </div>
          </div>
          <div x-show="confirm" style="display:none" class="fixed inset-0 z-50 grid place-items-center bg-black/70 p-4">
            <div class="rounded-xl bg-slate-800 p-6">
              <p>Hapus {{ $p->name }}?</p>
              <form method="POST" action="{{ route('products.destroy', $p) }}" class="mt-4 flex justify-end gap-4">
                @csrf @method('DELETE')
                <button type="button" @click="confirm = false">Batal</button>
                <button class="rounded-lg bg-rose-600 px-4 py-2 font-bold">Hapus</button>
              </form>
            </div>
          </div>
        </div>
      @empty
        <p>Belum ada game. Tambahkan yang pertama.</p>
      @endforelse
    </div>
    <div class="mt-8 rounded-lg bg-white p-3 text-slate-900">{{ $products->links() }}</div>
  </div>
</div>
</x-app-layout>