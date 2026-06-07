<div class="space-y-6 max-w-7xl mx-auto w-full">
    @section('page_title', 'Kelola Barang Saya')
    
    <div class="page-header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2>Kelola Barang Saya</h2>
                <p>Pantau dan kelola inventaris dagangan Anda di sini.</p>
            </div>
            <button wire:click="openModal" class="btn-primary text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah Barang
            </button>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm font-medium shadow-sm animate-in fade-in slide-in-from-top-4 duration-300">
            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            {{ session('message') }}
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($barangs as $item)
            <div wire:key="barang-{{ $item->id }}" class="card card-hover flex flex-col">
                
                <div class="relative aspect-[4/3] bg-slate-50 overflow-hidden flex-shrink-0 border-b border-slate-100">
                    @if($item->foto)
                        <img src="{{ asset('storage/'.$item->foto) }}" alt="{{ $item->nama_barang }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-300">
                            <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                        </div>
                    @endif
                    
                    <div class="absolute top-3 right-3">
                        <span class="badge {{ $item->status === 'tersedia' ? 'bg-emerald-500/90 text-white border-emerald-400' : 'bg-rose-500/90 text-white border-rose-400' }} backdrop-blur-md shadow-sm">
                            {{ $item->status }}
                        </span>
                    </div>
                </div>

                <div class="p-5 flex flex-col flex-1">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="badge bg-blue-50 text-blue-700 border-blue-100 truncate max-w-[100px]">
                            {{ $item->kategori->nama_kategori ?? 'Umum' }}
                        </span>
                        <span class="badge bg-slate-100 text-slate-600 border-slate-200">
                            {{ $item->kondisi_barang }}
                        </span>
                    </div>

                    <h3 class="font-bold text-slate-800 text-base sm:text-lg leading-snug mb-1 line-clamp-2" title="{{ $item->nama_barang }}">
                        {{ $item->nama_barang }}
                    </h3>
                    <p class="text-[10px] sm:text-[11px] text-slate-400 font-medium mb-4">ID: #{{ str_pad($item->id, 5, '0', STR_PAD_LEFT) }}</p>

                    <div class="mt-auto">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-0.5">Harga</p>
                        <p class="text-xl font-black text-gradient tracking-tight">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                    </div>
                </div>

                <div class="p-3 bg-slate-50/80 border-t border-slate-100 flex gap-2">
                    <button wire:click="editBarang({{ $item->id }})" class="flex-1 py-2.5 bg-white border border-slate-200 text-slate-600 hover:text-blue-600 hover:border-blue-300 hover:bg-blue-50 rounded-xl transition-all text-xs font-bold flex items-center justify-center gap-1.5 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        Edit
                    </button>
                    <button wire:click="deleteBarang({{ $item->id }})" wire:confirm="Yakin mau hapus barang ini?" class="flex-1 py-2.5 bg-white border border-slate-200 text-slate-600 hover:text-rose-600 hover:border-rose-300 hover:bg-rose-50 rounded-xl transition-all text-xs font-bold flex items-center justify-center gap-1.5 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        Hapus
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/50 flex flex-col items-center justify-center">
                <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center text-slate-300 mb-4 shadow-sm border border-slate-200">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800 tracking-tight mb-2">Belum ada barang dagangan</h3>
                <p class="text-slate-500 font-medium text-sm mb-6">Mulai jualan dengan menambahkan barang pertama Anda ke katalog.</p>
                <button wire:click="openModal" class="btn-primary text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Posting Barang Pertama
                </button>
            </div>
        @endforelse
    </div>

    <!-- Modal Form (Tetap sama seperti sebelumnya) -->
    @if($isModalOpen)
        <div class="modal-overlay">
            <div class="modal-content max-w-2xl">
                
                <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-gradient-to-r from-slate-50 to-white flex-shrink-0 rounded-t-2xl">
                    <h3 class="text-lg font-bold text-slate-800">{{ $isEditMode ? 'Edit Data Barang' : 'Posting Barang Baru' }}</h3>
                    <button wire:click="closeModal" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="overflow-y-auto custom-scrollbar p-6 sm:p-8">
                    <form wire:submit.prevent="saveBarang" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-1.5">
                                <label class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Nama Barang</label>
                                <input type="text" wire:model="nama_barang" class="input-field" placeholder="Contoh: Meja Lipat Minimalis">
                                @error('nama_barang') <span class="text-rose-500 text-xs font-medium">{{ $message }}</span> @enderror
                            </div>

                            <div class="space-y-1.5">
                                <label class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Kategori</label>
                                <select wire:model="kategori_id" class="input-field">
                                    <option value="">Pilih Kategori</option>
                                    @foreach($kategoris as $k)
                                        <option value="{{ $k->id }}">{{ ucfirst($k->nama_kategori) }}</option>
                                    @endforeach
                                </select>
                                @error('kategori_id') <span class="text-rose-500 text-xs font-medium">{{ $message }}</span> @enderror
                            </div>

                            <div class="space-y-1.5">
                                <label class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Kondisi</label>
                                <select wire:model="kondisi_barang" class="input-field">
                                    <option value="">Pilih Kondisi</option>
                                    <option value="Baru">Baru</option>
                                    <option value="Bekas - Seperti Baru">Bekas - Seperti Baru</option>
                                    <option value="Bekas - Baik">Bekas - Baik</option>
                                    <option value="Bekas - Cukup">Bekas - Cukup</option>
                                </select>
                                @error('kondisi_barang') <span class="text-rose-500 text-xs font-medium">{{ $message }}</span> @enderror
                            </div>

                            <div class="space-y-1.5">
                                <label class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Harga (Rp)</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <span class="text-slate-400 text-sm font-medium">Rp</span>
                                    </div>
                                    <input type="number" wire:model="harga" class="input-field pl-10" placeholder="0">
                                </div>
                                @error('harga') <span class="text-rose-500 text-xs font-medium">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Deskripsi Lengkap</label>
                            <textarea wire:model="deskripsi" rows="3" class="input-field" placeholder="Jelaskan spesifikasi, minus (jika ada), dan alasan dijual..."></textarea>
                            @error('deskripsi') <span class="text-rose-500 text-xs font-medium">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Foto Produk</label>
                            <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4">
                                <label class="flex-shrink-0 cursor-pointer w-full sm:w-auto text-center px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 hover:border-blue-300 rounded-xl text-sm font-medium text-blue-600 transition-all shadow-sm">
                                    <span>Pilih Gambar</span>
                                    <input type="file" wire:model="foto" class="hidden" accept="image/*">
                                </label>
                                <span class="text-xs text-slate-400 truncate" wire:loading.remove wire:target="foto">
                                    @if($foto && !is_string($foto))
                                        {{ $foto->getClientOriginalName() }}
                                    @else
                                        Maksimal file 2MB (JPG/PNG)
                                    @endif
                                </span>
                                <span class="text-xs text-blue-500 font-medium animate-pulse" wire:loading wire:target="foto">Mengunggah foto...</span>
                            </div>
                            @error('foto') <span class="text-rose-500 text-xs font-medium block">{{ $message }}</span> @enderror
                            
                            @if ($foto && !is_string($foto))
                                <div class="mt-4 p-2 bg-slate-50 rounded-xl border border-slate-100 inline-block">
                                    <img src="{{ $foto->temporaryUrl() }}" class="h-24 w-24 object-cover rounded-lg shadow-sm border border-slate-200">
                                </div>
                            @elseif($isEditMode && $foto)
                                <div class="mt-4 p-2 bg-slate-50 rounded-xl border border-slate-100 inline-block">
                                    <img src="{{ asset('storage/'.$foto) }}" class="h-24 w-24 object-cover rounded-lg shadow-sm border border-slate-200">
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-col-reverse sm:flex-row gap-3 pt-6 border-t border-slate-100">
                            <button type="button" wire:click="closeModal" class="btn-secondary text-sm w-full sm:w-auto">Batal</button>
                            <button type="submit" class="btn-primary text-sm w-full sm:w-auto">
                                <span wire:loading.remove wire:target="saveBarang">Simpan Barang</span>
                                <span wire:loading wire:target="saveBarang" class="flex items-center justify-center gap-2">
                                    <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                    Memproses...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>