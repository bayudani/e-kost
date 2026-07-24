<?php

namespace App\Livewire\Pembeli;

use App\Models\Barang;
use App\Models\Keranjang;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class DetailBarang extends Component
{
    public $barang;

    public function mount($id)
    {
        $this->barang = Barang::with(['kategori', 'user'])->findOrFail($id);
    }

    // Cek apakah user adalah pemilik barang
    public function getIsOwnerProperty()
    {
        return Auth::id() === $this->barang->user_id;
    }

    // Cek apakah barang sudah ada di keranjang
    public function getIsInCartProperty()
    {
        return Keranjang::where('user_id', Auth::id())
            ->where('barang_id', $this->barang->id)
            ->exists();
    }

    // Tambah/hapus dari keranjang (toggle)
    public function toggleCart()
    {
        $existing = Keranjang::where('user_id', Auth::id())
            ->where('barang_id', $this->barang->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $this->dispatch('alert', type: 'info', message: 'Barang dihapus dari keranjang.');
        } else {
            Keranjang::create([
                'user_id' => Auth::id(),
                'barang_id' => $this->barang->id,
            ]);
            $this->dispatch('alert', type: 'success', message: 'Barang ditambahkan ke keranjang!');
        }
    }

    public function beliSekarang()
    {
        return redirect()->route('pembeli.checkout', $this->barang->id);
    }

    public function hubungiPenjual()
    {
        $barang = $this->barang;

        return redirect()->to(
            route('pembeli.chat').'?'.http_build_query([
                'selectedBarangId' => $barang->id,
                'receiverId' => $barang->user_id,
            ])
        );
    }

    public function render()
    {
        return view('livewire.pembeli.detail-barang');
    }
}
