<?php

namespace App\Livewire\Pembeli;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Checkout extends Component
{
    public $barang;

    public $metode_pembayaran = 'Transfer';

    public function mount($id)
    {
        $this->barang = Barang::findOrFail($id);
    }

    public function buatPesanan()
    {
        DB::transaction(function () {
            $transaksi = Transaksi::create([
                'id_barang' => $this->barang->id,
                'id_pembeli' => Auth::id(),
                'id_penjual' => $this->barang->user_id,
                'metode_pembayaran' => $this->metode_pembayaran,
                'tanggal_transaksi' => now(),
                'status_transaksi' => 'Menunggu Pembayaran',
            ]);

            return redirect()->route('pembeli.pembayaran', $transaksi->id);
        });
    }

    public function render()
    {
        return view('livewire.pembeli.checkout');
    }
}
