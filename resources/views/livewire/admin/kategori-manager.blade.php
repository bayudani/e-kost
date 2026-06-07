@section('page_title', 'Kelola Kategori')

<div class="card flex-1 p-6">
    
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Kelola Kategori</h2>
            <p class="text-slate-500 text-sm mt-1">Atur kategori barang untuk KostPlace.</p>
        </div>
        
        <button wire:click="createKategori" class="btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Kategori
        </button>
    </div>

    @if (session()->has('message'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl flex justify-between items-center shadow-sm">
            <span class="font-medium text-sm">{{ session('message') }}</span>
            <button wire:click="$set('message', null)" class="text-emerald-700 hover:text-emerald-900 font-bold">&times;</button>
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="table-header rounded-xl">
                <tr>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider w-24">ID</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Nama Kategori</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider text-center w-32">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($kategoris as $kategori)
                    <tr class="table-row">
                        <td class="py-4 px-6 text-sm font-medium text-slate-500">#{{ $kategori->id }}</td>
                        
                        <td class="py-4 px-6">
                            @if(strtolower($kategori->nama_kategori) === 'elektronik')
                                <span class="badge bg-sky-100 text-sky-700 border-sky-200 gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                    Elektronik
                                </span>
                            @elseif(strtolower($kategori->nama_kategori) === 'non elektronik')
                                <span class="badge bg-amber-100 text-amber-700 border-amber-200 gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                    Non Elektronik
                                </span>
                            @else
                                <span class="text-sm font-bold text-slate-800 capitalize">{{ $kategori->nama_kategori }}</span>
                            @endif
                        </td>

                        <td class="py-4 px-6">
                            <div class="flex justify-center gap-2">
                                <button wire:click="editKategori({{ $kategori->id }})" class="p-2 text-blue-500 bg-blue-50 hover:bg-blue-100 rounded-xl transition-all" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </button>
                                <button 
                                    wire:click="deleteKategori({{ $kategori->id }})" 
                                    wire:confirm="Yakin mau hapus kategori '{{ $kategori->nama_kategori }}' ini?"
                                    class="p-2 text-rose-500 bg-rose-50 hover:bg-rose-100 rounded-xl transition-all" 
                                    title="Hapus">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-12 text-center">
                            <div class="empty-state">
                                <p class="text-slate-500 text-sm">Belum ada data kategori.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($kategoris->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-gradient-to-r from-slate-50 to-white">
            {{ $kategoris->links() }}
        </div>
    @endif

    @if($isModalOpen)
    <div class="modal-overlay">
        <div class="modal-content">
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-gradient-to-r from-slate-50 to-white rounded-t-2xl">
                <h3 class="text-lg font-bold text-slate-800">{{ $modalTitle }}</h3>
                <button wire:click="closeModal" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-lg transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <form wire:submit.prevent="storeKategori">
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nama Kategori</label>
                        <select wire:model="nama_kategori" class="input-field">
                            <option value="">-- Pilih Kategori --</option>
                            <option value="elektronik">Elektronik</option>
                            <option value="non elektronik">Non Elektronik</option>
                        </select>
                        @error('nama_kategori') <span class="text-rose-500 text-xs mt-1 font-medium">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="px-6 py-4 bg-slate-50/80 border-t border-slate-100 flex justify-end gap-3 rounded-b-2xl">
                    <button type="button" wire:click="closeModal" class="btn-secondary text-sm">
                        Batal
                    </button>
                    <button type="submit" class="btn-primary text-sm">
                        <span wire:loading.remove wire:target="storeKategori">Simpan</span>
                        <span wire:loading wire:target="storeKategori">Memproses...</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
    @endif

</div>