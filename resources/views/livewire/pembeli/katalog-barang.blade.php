@section('page_title', 'Katalog Barang')
<div class="space-y-6 max-w-7xl mx-auto w-full">

    <div class="page-header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <h2>Katalog Barang</h2>
                <p>Cari dan temukan barang preloved incaranmu di sini!</p>
            </div>
            <div class="relative w-full md:w-80">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input wire:model.live.debounce.300ms="search" type="text" class="input-field pl-10" placeholder="Cari nama atau deskripsi barang...">
            </div>
        </div>
    </div>

    <div class="flex flex-wrap gap-2">
        <button wire:click="setKategori('')" class="px-5 py-2 text-sm font-bold rounded-xl transition-all duration-200 shadow-sm {{ $kategori_id === '' ? 'bg-blue-600 text-white shadow-blue-500/20' : 'btn-secondary' }}">
            Semua
        </button>
        @foreach ($kategoris as $kat)
            <button wire:click="setKategori({{ $kat->id }})" class="px-5 py-2 text-sm font-bold rounded-xl transition-all duration-200 shadow-sm capitalize {{ $kategori_id == $kat->id ? 'bg-blue-600 text-white shadow-blue-500/20' : 'btn-secondary' }}">
                {{ $kat->nama_kategori }}
            </button>
        @endforeach
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse ($barangs as $item)
            <a href="{{ route('barang.detail', $item->id) }}" class="card card-hover flex flex-col group">
                <div class="aspect-square bg-slate-100 relative overflow-hidden flex items-center justify-center rounded-t-2xl">
                    @if ($item->foto)
                        <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_barang }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                        <svg class="h-12 w-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    @endif
                    <div class="absolute top-3 right-3 badge bg-white/90 backdrop-blur-sm text-slate-700 border-white/50">
                        {{ $item->kategori->nama_kategori ?? '-' }}
                    </div>
                </div>
                <div class="p-5 flex flex-col flex-1">
                    <h3 class="text-lg font-extrabold text-slate-800 line-clamp-1 group-hover:text-blue-600 transition-colors">
                        {{ $item->nama_barang }}</h3>
                    <p class="text-xl font-black text-gradient mt-1">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                    <div class="mt-auto pt-4 border-t border-slate-100 flex items-center gap-2">
                        <div class="h-6 w-6 rounded-full bg-gradient-to-br from-blue-100 to-indigo-100 flex items-center justify-center text-xs font-bold text-blue-600">
                            {{ strtoupper(substr($item->user->name ?? 'U', 0, 1)) }}
                        </div>
                        <span class="text-xs font-medium text-slate-500 truncate">{{ $item->user->name ?? 'Unknown' }}</span>
                        @auth
                            @if($item->user_id !== Auth::id())
                                <button wire:click.stop="addToCart({{ $item->id }})" title="Tambah ke keranjang" class="ml-auto p-1.5 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                </button>
                            @endif
                        @endauth
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full py-20 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/50 text-center flex flex-col items-center">
                <svg class="h-16 w-16 text-slate-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <h3 class="text-lg font-bold text-slate-800 mb-1">Waduh, barangnya nggak ketemu nih!</h3>
                <p class="text-slate-500 text-sm mt-1">Coba cari pakai kata kunci lain atau pilih semua kategori.</p>
                @if ($search || $kategori_id)
                    <button wire:click="setKategori(''); $set('search', '')" class="btn-secondary text-sm mt-4">Reset Pencarian</button>
                @endif
            </div>
        @endforelse
    </div>

    @if ($barangs->hasPages())
        <div class="pt-6 border-t border-slate-100 flex justify-center">
            {{ $barangs->links() }}
        </div>
    @endif

</div>
