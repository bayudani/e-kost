<div class="space-y-6 max-w-7xl mx-auto w-full">
    @section('page_title', 'Kelola Transaksi')

    <div class="page-header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2>Kelola Transaksi</h2>
                <p>Pantau semua aktivitas transaksi (COD & Transfer) di KostPlace.</p>
            </div>
            
            <div class="relative w-full md:w-72">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input wire:model.live.debounce.300ms="search" type="text" 
                    class="input-field pl-10" 
                    placeholder="Cari ID / Produk / User...">
            </div>
        </div>
    </div>

    <div class="table-container">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse whitespace-nowrap min-w-[900px]">
                <thead class="table-header">
                    <tr class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="px-4 sm:px-6 py-3 sm:py-4 w-24">ID TRX</th>
                        <th class="px-4 sm:px-6 py-3 sm:py-4">Produk</th>
                        <th class="px-4 sm:px-6 py-3 sm:py-4">Pihak Terlibat</th>
                        <th class="px-4 sm:px-6 py-3 sm:py-4">Metode & Harga</th>
                        <th class="px-4 sm:px-6 py-3 sm:py-4">Status</th>
                        <th class="px-4 sm:px-6 py-3 sm:py-4 text-right">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transaksis as $item)
                        <tr wire:key="trx-admin-{{ $item->id }}" class="table-row">
                            <td class="px-4 sm:px-6 py-3 sm:py-4">
                                <span class="text-xs font-bold text-slate-500 bg-slate-100/80 px-2 py-1 rounded-md border border-slate-200">
                                    #{{ $item->id }}
                                </span>
                            </td>
                            
                            <td class="px-4 sm:px-6 py-3 sm:py-4">
                                <span class="text-sm font-semibold text-slate-800">{{ $item->barang->nama_barang ?? 'Barang Dihapus' }}</span>
                            </td>

                            <td class="px-4 sm:px-6 py-3 sm:py-4">
                                <div class="flex flex-col gap-1">
                                    <div class="flex items-center gap-1.5 text-xs">
                                        <span class="font-medium text-slate-400 w-12">Dari:</span>
                                        <span class="font-bold text-blue-700">{{ $item->pembeli->name ?? 'Unknown' }}</span>
                                    </div>
                                    <div class="flex items-center gap-1.5 text-xs">
                                        <span class="font-medium text-slate-400 w-12">Ke:</span>
                                        <span class="font-bold text-emerald-700">{{ $item->penjual->name ?? 'Unknown' }}</span>
                                    </div>
                                </div>
                            </td>

                            <td class="px-4 sm:px-6 py-3 sm:py-4">
                                <div class="flex flex-col gap-0.5">
                                    <span class="text-sm font-black text-slate-800 tracking-tight">Rp {{ number_format($item->barang->harga ?? 0, 0, ',', '.') }}</span>
                                    <span class="text-[10px] font-bold uppercase tracking-wider {{ $item->metode_pembayaran === 'Transfer' ? 'text-indigo-500' : 'text-slate-500' }}">
                                        {{ $item->metode_pembayaran }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-4 sm:px-6 py-3 sm:py-4">
                                @php
                                    $statusColors = [
                                        'Menunggu Pembayaran' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'Menunggu Verifikasi' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'Diverifikasi' => 'bg-blue-50 text-blue-700 border-blue-200',
                                        'Diproses' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                        'Selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'Dibatalkan' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    ];
                                    
                                    $badgeClass = $statusColors[$item->status_transaksi] ?? 'bg-slate-50 text-slate-700 border-slate-200';
                                    
                                    $displayStatus = $item->status_transaksi;
                                    if(in_array($item->status_transaksi, ['Menunggu Pembayaran', 'Menunggu Verifikasi'])) $displayStatus = 'Menunggu';
                                    if($item->status_transaksi === 'Diverifikasi') $displayStatus = 'Diproses';
                                @endphp
                                
                                <span class="status-badge {{ $badgeClass }}">
                                    @if(in_array($item->status_transaksi, ['Menunggu Pembayaran', 'Menunggu Verifikasi']))
                                        <span class="badge-dot bg-amber-500"></span>
                                    @endif
                                    {{ $displayStatus }}
                                </span>
                            </td>

                            <td class="px-4 sm:px-6 py-3 sm:py-4 text-right">
                                <span class="text-[11px] sm:text-xs text-slate-500 font-medium">
                                    {{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d M Y') }}
                                </span>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 sm:px-6 py-16 text-center">
                                <div class="empty-state">
                                    <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center text-slate-300 mb-4 shadow-sm border border-slate-200">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    </div>
                                    <h3 class="text-base font-bold text-slate-800 tracking-tight">
                                        {{ $search ? 'Transaksi tidak ditemukan' : 'Belum Ada Transaksi' }}
                                    </h3>
                                    <p class="text-slate-500 font-medium text-sm">
                                        {{ $search ? 'Coba gunakan kata kunci pencarian yang lain.' : 'Sistem belum mencatat adanya transaksi.' }}
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($transaksis->hasPages())
            <div class="px-4 sm:px-6 py-4 border-t border-slate-100 bg-gradient-to-r from-slate-50 to-white">
                {{ $transaksis->links() }}
            </div>
        @endif
    </div>
</div>