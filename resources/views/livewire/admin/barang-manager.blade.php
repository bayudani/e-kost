<div class="space-y-6 max-w-7xl mx-auto w-full">
    @section('page_title', 'Kelola Barang')

    <!-- Header Section -->
    <div class="page-header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2>Kelola Barang</h2>
                <p>Pantau seluruh katalog barang yang diunggah pengguna.</p>
            </div>
            
            <div class="relative w-full md:w-72">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input wire:model.live.debounce.300ms="search" type="text" 
                    class="input-field pl-10" 
                    placeholder="Cari nama barang / penjual...">
            </div>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="flex items-center justify-between p-3.5 sm:p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl shadow-sm animate-in fade-in slide-in-from-top-4 duration-300">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="text-xs sm:text-sm font-medium">{{ session('message') }}</span>
            </div>
            <button wire:click="$set('message', null)" class="text-emerald-500 hover:text-emerald-700 transition-colors p-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    @endif

    <div class="table-container">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse whitespace-nowrap min-w-[900px]">
                <thead class="table-header">
                    <tr class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="px-4 sm:px-6 py-3 sm:py-4">Gambar & Info</th>
                        <th class="px-4 sm:px-6 py-3 sm:py-4">Kategori</th>
                        <th class="px-4 sm:px-6 py-3 sm:py-4">Harga</th>
                        <th class="px-4 sm:px-6 py-3 sm:py-4">Penjual</th>
                        <th class="px-4 sm:px-6 py-3 sm:py-4">Status</th>
                        <th class="px-4 sm:px-6 py-3 sm:py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($barangs as $item)
                        <tr wire:key="admin-barang-{{ $item->id }}" class="table-row">
                            <td class="px-4 sm:px-6 py-3 sm:py-4">
                                <div class="flex items-center gap-3 md:gap-4 min-w-[250px] max-w-[300px]">
                                    <div class="h-12 w-12 sm:h-14 sm:w-14 rounded-xl bg-gradient-to-br from-slate-100 to-slate-200 flex-shrink-0 border border-slate-200 overflow-hidden shadow-sm">
                                        @if($item->foto)
                                            <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_barang }}" class="h-full w-full object-cover transition-transform duration-300">
                                        @else
                                            <div class="h-full w-full flex items-center justify-center text-slate-300">
                                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-sm font-semibold text-slate-800 truncate" title="{{ $item->nama_barang }}">{{ $item->nama_barang }}</div>
                                        <div class="text-[10px] sm:text-[11px] text-slate-400 font-medium mt-0.5">ID: #{{ str_pad($item->id, 5, '0', STR_PAD_LEFT) }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="px-4 sm:px-6 py-3 sm:py-4">
                                <span class="badge bg-slate-100 text-slate-600 border-slate-200">
                                    {{ $item->kategori->nama_kategori ?? 'Umum' }}
                                </span>
                            </td>

                            <td class="px-4 sm:px-6 py-3 sm:py-4">
                                <span class="text-sm font-bold text-slate-800">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                            </td>

                            <td class="px-4 sm:px-6 py-3 sm:py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-8 w-8 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center font-bold text-xs shadow-sm flex-shrink-0">
                                        {{ strtoupper(substr($item->user->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-sm font-semibold text-slate-700">{{ $item->user->name ?? 'Unknown' }}</span>
                                        <span class="text-[10px] text-slate-400 font-medium">User ID: {{ $item->user_id }}</span>
                                    </div>
                                </div>
                            </td>

                            <td class="px-4 sm:px-6 py-3 sm:py-4">
                                <span class="status-badge
                                    {{ $item->status === 'tersedia' 
                                        ? 'bg-emerald-50 text-emerald-700 border-emerald-200' 
                                        : 'bg-rose-50 text-rose-700 border-rose-200' }}">
                                    <span class="badge-dot {{ $item->status === 'tersedia' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>

                            <td class="px-4 sm:px-6 py-3 sm:py-4">
                                <div class="flex items-center justify-center">
                                    <button wire:click="deleteBarang({{ $item->id }})" 
                                        wire:confirm="Yakin Admin mau hapus barang '{{ $item->nama_barang }}' dari sistem secara permanen?"
                                        class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all" 
                                        title="Hapus Barang">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 sm:px-6 py-16 text-center">
                                <div class="empty-state">
                                    <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center text-slate-300 mb-4 shadow-sm border border-slate-200">
                                        @if($search)
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                                        @else
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                        @endif
                                    </div>
                                    <h3 class="text-base font-bold text-slate-800 tracking-tight">
                                        {{ $search ? 'Barang tidak ditemukan' : 'Katalog masih kosong' }}
                                    </h3>
                                    <p class="text-slate-500 font-medium text-sm">
                                        {{ $search ? 'Coba gunakan kata kunci pencarian yang lain.' : 'Belum ada pengguna yang memposting barang jualan.' }}
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($barangs->hasPages())
            <div class="px-4 sm:px-6 py-4 border-t border-slate-100 bg-gradient-to-r from-slate-50 to-white">
                {{ $barangs->links() }}
            </div>
        @endif
    </div>
</div>