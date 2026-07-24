<div class="space-y-6 max-w-5xl mx-auto w-full">
    @section('page_title', 'Keranjang Saya')

    <div class="card">
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-slate-50/80 to-white rounded-t-2xl">
            <div class="flex items-center gap-3">
                <a href="{{ route('pembeli.katalog') }}" class="p-2 -ml-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-colors">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <h2 class="text-lg sm:text-xl font-bold text-slate-800 tracking-tight">Keranjang Saya</h2>
                <span class="badge bg-blue-50 text-blue-700 border-blue-100">{{ $keranjangs->count() }} barang</span>
            </div>
            @if($keranjangs->isNotEmpty())
                <button wire:click="selectAll" class="text-xs font-semibold text-blue-600 hover:text-blue-700 transition-colors">
                    {{ count($this->selectedItems) === $keranjangs->filter(fn($k) => $k->barang && $k->barang->status === 'tersedia')->count() ? 'Batal Pilih Semua' : 'Pilih Semua' }}
                </button>
            @endif
        </div>

        <div class="p-6 sm:p-8">
            @if($keranjangs->isEmpty())
                <div class="py-16 text-center flex flex-col items-center">
                    <svg class="h-20 w-20 text-slate-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <h3 class="text-lg font-bold text-slate-800 mb-1">Keranjangmu kosong</h3>
                    <p class="text-slate-500 text-sm mb-4">Yuk cari barang preloved favoritmu!</p>
                    <a href="{{ route('pembeli.katalog') }}" class="btn-primary text-sm">Lihat Katalog</a>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($keranjangs as $item)
                        @php
                            $isAvailable = $item->barang && $item->barang->status === 'tersedia';
                            $isSelected = in_array($item->id, $this->selectedItems);
                        @endphp
                        <div class="flex items-center gap-4 p-4 rounded-2xl border transition-all duration-200 {{ $isSelected && $isAvailable ? 'border-blue-300 bg-blue-50/50 shadow-sm' : 'border-slate-200 bg-white hover:border-slate-300' }} {{ !$isAvailable ? 'opacity-60' : '' }}">
                            {{-- Checkbox --}}
                            <label class="flex-shrink-0 cursor-pointer">
                                <input type="checkbox" wire:change="toggleSelect({{ $item->id }})" {{ $isSelected ? 'checked' : '' }} {{ !$isAvailable ? 'disabled' : '' }}
                                    class="w-5 h-5 rounded-lg border-2 text-blue-600 focus:ring-blue-500/20 cursor-pointer">
                            </label>

                            {{-- Foto --}}
                            <div class="w-16 h-16 sm:w-20 sm:h-20 bg-slate-50 rounded-xl border border-slate-100 overflow-hidden flex-shrink-0">
                                @if($item->barang && $item->barang->foto)
                                    <img src="{{ asset('storage/'.$item->barang->foto) }}" alt="{{ $item->barang->nama_barang }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-300">
                                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    </div>
                                @endif
                            </div>

                            {{-- Info --}}
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <h4 class="text-sm font-bold text-slate-800 truncate">{{ $item->barang->nama_barang ?? 'Barang tidak ditemukan' }}</h4>
                                        <p class="text-[11px] font-medium text-slate-400 mt-0.5">
                                            {{ $item->barang->kategori->nama_kategori ?? '-' }} &middot; {{ $item->barang->user->name ?? 'Unknown' }}
                                        </p>
                                    </div>
                                    @if(!$isAvailable)
                                        <span class="badge bg-rose-50 text-rose-600 border-rose-200 text-[10px] flex-shrink-0">Terjual</span>
                                    @endif
                                </div>
                                <p class="text-base sm:text-lg font-black text-gradient mt-2">Rp {{ number_format($item->barang->harga ?? 0, 0, ',', '.') }}</p>
                            </div>

                            {{-- Hapus --}}
                            <button wire:click="removeFromCart({{ $item->id }})" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all flex-shrink-0" title="Hapus dari keranjang">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    @endforeach
                </div>

                {{-- Footer: Metode Pembayaran, Total & Checkout --}}
                <div class="mt-8 pt-6 border-t border-slate-100 space-y-5">
                    {{-- Pilih Metode Pembayaran --}}
                    <div>
                        <h4 class="text-sm font-bold text-slate-800 mb-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                            Metode Pembayaran
                        </h4>
                        <div class="flex gap-3">
                            <button wire:click="setAllMetode('Transfer')" class="flex-1 p-3 rounded-xl border-2 text-left transition-all duration-200 {{ $metodePembayaran === 'Transfer' ? 'border-blue-500 bg-blue-50/50 shadow-sm' : 'border-slate-200 hover:border-blue-200' }}">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ $metodePembayaran === 'Transfer' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-500' }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path></svg>
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold {{ $metodePembayaran === 'Transfer' ? 'text-blue-800' : 'text-slate-700' }}">Transfer</p>
                                        <p class="text-[10px] {{ $metodePembayaran === 'Transfer' ? 'text-blue-600/70' : 'text-slate-400' }}">Rekber Admin</p>
                                    </div>
                                </div>
                            </button>
                            <button wire:click="setAllMetode('COD')" class="flex-1 p-3 rounded-xl border-2 text-left transition-all duration-200 {{ $metodePembayaran === 'COD' ? 'border-blue-500 bg-blue-50/50 shadow-sm' : 'border-slate-200 hover:border-blue-200' }}">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ $metodePembayaran === 'COD' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-500' }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold {{ $metodePembayaran === 'COD' ? 'text-blue-800' : 'text-slate-700' }}">COD</p>
                                        <p class="text-[10px] {{ $metodePembayaran === 'COD' ? 'text-blue-600/70' : 'text-slate-400' }}">Bayar di tempat</p>
                                    </div>
                                </div>
                            </button>
                        </div>
                    </div>

                    {{-- Override per-item --}}
                    @if(count($this->selectedItems) > 1)
                        <div class="space-y-2">
                            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Atau atur per barang:</p>
                            @foreach($keranjangs->filter(fn($k) => in_array($k->id, $this->selectedItems) && $k->barang && $k->barang->status === 'tersedia') as $item)
                                @php $currentMetode = $metodePerItem[$item->id] ?? 'Transfer'; @endphp
                                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-100">
                                    <span class="text-xs font-semibold text-slate-700 truncate max-w-[200px]">{{ $item->barang->nama_barang }}</span>
                                    <div class="flex gap-1.5">
                                        <button wire:click="setMetodePerItem({{ $item->id }}, 'Transfer')" class="px-3 py-1 text-[11px] font-bold rounded-lg border transition-all {{ $currentMetode === 'Transfer' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-500 border-slate-200 hover:border-blue-300' }}">TF</button>
                                        <button wire:click="setMetodePerItem({{ $item->id }}, 'COD')" class="px-3 py-1 text-[11px] font-bold rounded-lg border transition-all {{ $currentMetode === 'COD' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-500 border-slate-200 hover:border-blue-300' }}">COD</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-slate-500">Total yang dipilih</span>
                        <span class="text-xl font-black text-gradient">Rp {{ number_format($totalSelected, 0, ',', '.') }}</span>
                    </div>
                    <button wire:click="checkoutSelected" {{ empty($this->selectedItems) ? 'disabled' : '' }}
                        class="btn-primary text-sm w-full py-4 {{ empty($this->selectedItems) ? 'opacity-50 cursor-not-allowed' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Checkout {{ count($this->selectedItems) > 0 ? count($this->selectedItems) . ' Barang' : '' }}
                    </button>
                    <p class="text-center text-[10px] sm:text-[11px] text-slate-400 mt-1 font-medium">
                        Setiap barang akan menjadi transaksi terpisah
                    </p>
                </div>
            @endif
        </div>
    </div>
</div>
