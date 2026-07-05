<div class="space-y-6 max-w-7xl mx-auto w-full">
    @section('page_title', 'Status Transaksi')
    
    <div class="page-header">
        <div>
            <h2>Status Transaksi</h2>
            <p>Status Transaksi Pembayaran.</p>
        </div>
    </div>
    
    <div class="space-y-5">
        @forelse($transaksis as $trx)
            <div class="card card-hover">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 px-5 py-4 border-b border-slate-100 bg-gradient-to-r from-slate-50/80 to-white">
                    <div class="flex items-center gap-3">
                        <span class="badge bg-white text-slate-500 border-slate-200 shadow-sm">
                            Transaksi #{{ $trx->id }}
                        </span>
                        <span class="text-xs font-medium text-slate-400 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            {{ $trx->tanggal_transaksi->format('d M Y, H:i') }}
                        </span>
                    </div>

                    @php
                        $statusColors = [
                            'Menunggu Pembayaran' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'Menunggu Verifikasi' => 'bg-blue-50 text-blue-700 border-blue-200',
                            'Diverifikasi' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'Diproses' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                        ];
                        $badgeClass = $statusColors[$trx->status_transaksi] ?? 'bg-slate-100 text-slate-700 border-slate-200';
                    @endphp
                    <span class="status-badge {{ $badgeClass }}">
                        {{ $trx->status_transaksi }}
                    </span>
                </div>

                <div class="p-5 flex flex-col sm:flex-row gap-5">
                    <div class="w-20 h-20 sm:w-24 sm:h-24 bg-slate-50 rounded-xl border border-slate-100 overflow-hidden flex-shrink-0">
                        @if($trx->barang->foto)
                            <img src="{{ asset('storage/'.$trx->barang->foto) }}" alt="{{ $trx->barang->nama_barang }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-300">
                                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            </div>
                        @endif
                    </div>

                    <div class="flex-1 flex flex-col justify-center">
                        <h3 class="text-lg font-bold text-slate-800 leading-tight mb-1">{{ $trx->barang->nama_barang }}</h3>
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 mt-2">
                            <p class="text-xs font-medium text-slate-500 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                Penjual: <span class="font-bold text-slate-700">{{ $trx->penjual->name ?? 'Unknown' }}</span>
                            </p>
                            <span class="hidden sm:block text-slate-300">•</span>
                            <p class="text-xs font-medium text-slate-500 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                Metode: <span class="font-bold text-blue-600 uppercase">{{ $trx->metode_pembayaran }}</span>
                            </p>
                        </div>
                    </div>

                    <div class="sm:text-right flex flex-col justify-center mt-3 sm:mt-0 sm:border-l sm:border-slate-100 sm:pl-5">
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Total Harga</p>
                        <p class="text-xl font-black text-gradient tracking-tight">Rp {{ number_format($trx->barang->harga, 0, ',', '.') }}</p>
                    </div>
                </div>

                <div class="px-5 py-4 bg-gradient-to-r from-slate-50/80 to-white border-t border-slate-100 flex flex-col sm:flex-row justify-end gap-3">
                    <a href="{{ route('pembeli.chat', ['selectedBarangId' => $trx->id_barang, 'receiverId' => $trx->id_penjual]) }}" class="btn-secondary text-sm w-full sm:w-auto">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        Chat Penjual
                    </a>
                    
                    @if($trx->status_transaksi === 'Menunggu Pembayaran')
                        <a href="{{ route('pembeli.pembayaran', $trx->id) }}" class="btn-primary text-sm w-full sm:w-auto">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            {{ $trx->metode_pembayaran === 'COD' ? 'Lihat Instruksi COD' : 'Lanjut Pembayaran' }}
                        </a>
                    @endif

                    @if($trx->status_transaksi === 'Diproses' || ($trx->status_transaksi !== 'Menunggu Pembayaran' && $trx->metode_pembayaran === 'COD'))
                        <button x-data="{}" @click.prevent="Swal.fire({ title: 'Konfirmasi Penerimaan', text: 'Pastikan barang sudah Anda terima dan sesuai dengan deskripsi pesanan. Lanjutkan?', icon: 'question', showCancelButton: true, confirmButtonColor: '#10b981', confirmButtonText: 'Ya, terima!', cancelButtonText: 'Batal' }).then((r) => { if (r.isConfirmed) $wire.konfirmasiTerima({{ $trx->id }}) })" class="btn-success text-sm w-full sm:w-auto">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Pesanan Diterima
                        </button>
                    @endif
                </div>

            </div>
        @empty
            <div class="py-16 px-6 text-center rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/50 flex flex-col items-center justify-center">
                <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center text-slate-300 mb-4 shadow-sm border border-slate-200">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800 tracking-tight mb-2">Belum Ada Transaksi Aktif</h3>
                <p class="text-slate-500 font-medium text-sm mb-6 max-w-sm mx-auto">Anda belum memiliki pesanan yang sedang berlangsung saat ini. Yuk, mulai cari barang incaran Anda!</p>
                <a href="{{ route('pembeli.katalog') }}" class="btn-primary text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    Mulai Belanja Dulu
                </a>
            </div>
        @endforelse
    </div>
</div>
