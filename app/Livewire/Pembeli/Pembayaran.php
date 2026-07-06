<?php

namespace App\Livewire\Pembeli;

use App\Models\Transaksi;
use Livewire\Component;
use Livewire\WithFileUploads;

class Pembayaran extends Component
{
    use WithFileUploads;

    public $transaksi;

    public $bukti_transfer;

    public $expired = false;

    public function mount($id)
    {
        $this->transaksi = Transaksi::with('barang')->findOrFail($id);

        if ($this->transaksi->created_at->addHours(24)->isPast()) {
            $this->expired = true;
        }

        if ($this->transaksi->metode_pembayaran === 'Transfer' &&
            $this->transaksi->status_transaksi === 'Menunggu Pembayaran' &&
            $this->expired) {
            $this->transaksi->barang->update(['status' => 'tersedia']);
            $this->transaksi->update(['status_transaksi' => 'Dibatalkan']);
            $this->transaksi->refresh();
        }
    }

    public function uploadBukti()
    {
        if ($this->expired || $this->transaksi->status_transaksi !== 'Menunggu Pembayaran') {
            session()->flash('message', 'Transaksi sudah tidak aktif.');

            return redirect()->route('pembeli.status');
        }

        $this->validate([
            'bukti_transfer' => 'required|image|max:2048',
        ]);

        $path = $this->bukti_transfer->store('bukti_pembayaran', 'public');

        $this->transaksi->update([
            'bukti_transfer' => $path,
            // PERBAIKAN: Setelah upload, status harus ganti biar admin ngecek, bukan nunggu dibayar lagi
            'status_transaksi' => 'Menunggu Verifikasi',
        ]);

        session()->flash('message', 'Bukti berhasil diupload! Tunggu admin verifikasi ya.');

        return redirect()->route('pembeli.status');
    }

    public function checkExpired()
    {
        if ($this->transaksi->status_transaksi !== 'Menunggu Pembayaran') {
            return;
        }

        $this->transaksi->barang->update(['status' => 'tersedia']);
        $this->transaksi->update(['status_transaksi' => 'Dibatalkan']);
        $this->transaksi->refresh();
        $this->expired = true;
    }

    public function render()
    {
        return view('livewire.pembeli.pembayaran');
    }
}
