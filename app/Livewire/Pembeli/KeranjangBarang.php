<?php

namespace App\Livewire\Pembeli;

use App\Models\Keranjang;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class KeranjangBarang extends Component
{
    public $selectedItems = [];

    public $metodePembayaran = 'Transfer';

    // Metode pembayaran per item (key = keranjang_id, value = COD/Transfer)
    public $metodePerItem = [];

    public function toggleSelect($keranjangId)
    {
        if (in_array($keranjangId, $this->selectedItems)) {
            $this->selectedItems = array_filter($this->selectedItems, fn ($id) => $id !== $keranjangId);
        } else {
            $this->selectedItems[] = $keranjangId;
            // Default metode per item = Transfer
            if (! isset($this->metodePerItem[$keranjangId])) {
                $this->metodePerItem[$keranjangId] = 'Transfer';
            }
        }
    }

    public function setMetodePerItem($keranjangId, $metode)
    {
        $this->metodePerItem[$keranjangId] = $metode;
    }

    public function setAllMetode($metode)
    {
        foreach ($this->selectedItems as $id) {
            $this->metodePerItem[$id] = $metode;
        }
        $this->metodePembayaran = $metode;
    }

    public function selectAll()
    {
        $allIds = Keranjang::where('user_id', Auth::id())
            ->with('barang')
            ->get()
            ->filter(fn ($k) => $k->barang && $k->barang->status === 'tersedia')
            ->pluck('id')
            ->toArray();

        if (count($this->selectedItems) === count($allIds)) {
            $this->selectedItems = [];
        } else {
            $this->selectedItems = $allIds;
        }
    }

    public function removeFromCart($keranjangId)
    {
        Keranjang::where('id', $keranjangId)
            ->where('user_id', Auth::id())
            ->delete();

        $this->selectedItems = array_filter($this->selectedItems, fn ($id) => $id !== $keranjangId);
        $this->selectedItems = array_values($this->selectedItems);

        $this->dispatch('alert', type: 'info', message: 'Barang dihapus dari keranjang.');
    }

    // Checkout semua item yang dipilih (1 transaksi per barang)
    public function checkoutSelected()
    {
        if (empty($this->selectedItems)) {
            $this->dispatch('alert', type: 'warning', message: 'Pilih minimal satu barang untuk checkout.');

            return;
        }

        $keranjangs = Keranjang::where('user_id', Auth::id())
            ->whereIn('id', $this->selectedItems)
            ->with('barang')
            ->get();

        // Filter cuma barang yang masih tersedia
        $validItems = $keranjangs->filter(fn ($k) => $k->barang && $k->barang->status === 'tersedia');

        if ($validItems->isEmpty()) {
            $this->dispatch('alert', type: 'error', message: 'Tidak ada barang tersedia yang dipilih.');

            return;
        }

        $firstTransaksiId = null;

        DB::transaction(function () use ($validItems, &$firstTransaksiId) {
            foreach ($validItems as $item) {
                $metode = $this->metodePerItem[$item->id] ?? 'Transfer';

                $transaksi = Transaksi::create([
                    'id_barang' => $item->barang_id,
                    'id_pembeli' => Auth::id(),
                    'id_penjual' => $item->barang->user_id,
                    'metode_pembayaran' => $metode,
                    'tanggal_transaksi' => now(),
                    'status_transaksi' => 'Menunggu Pembayaran',
                ]);

                if ($firstTransaksiId === null) {
                    $firstTransaksiId = $transaksi->id;
                }

                // Hapus dari keranjang setelah checkout
                $item->delete();
            }
        });

        $count = count($validItems);
        session()->flash('message', $count.' pesanan berhasil dibuat! Silakan lakukan pembayaran.');
        $this->selectedItems = [];
        $this->metodePerItem = [];

        // Redirect ke halaman pembayaran transaksi pertama
        return redirect()->route('pembeli.pembayaran', $firstTransaksiId);
    }

    public function render()
    {
        $keranjangs = Keranjang::where('user_id', Auth::id())
            ->with(['barang', 'barang.user', 'barang.kategori'])
            ->get();

        // Total harga item yang dipilih
        $totalSelected = Keranjang::whereIn('id', $this->selectedItems)
            ->with('barang')
            ->get()
            ->sum(fn ($k) => $k->barang ? $k->barang->harga : 0);

        return view('livewire.pembeli.keranjang-barang', [
            'keranjangs' => $keranjangs,
            'totalSelected' => $totalSelected,
            'metodePerItem' => $this->metodePerItem,
        ]);
    }
}
