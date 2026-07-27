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

    public function getIsGuestProperty()
    {
        return ! Auth::check();
    }

    public function getIsOwnerProperty()
    {
        if ($this->isGuest) {
            return false;
        }

        return Auth::id() === $this->barang->user_id;
    }

    public function getIsInCartProperty()
    {
        if ($this->isGuest) {
            return false;
        }

        return Keranjang::where('user_id', Auth::id())
            ->where('barang_id', $this->barang->id)
            ->exists();
    }

    public function toggleCart()
    {
        if ($this->isGuest) {
            session()->put('url.intended', url()->current());

            return redirect()->route('login');
        }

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
        if ($this->isGuest) {
            session()->put('url.intended', url()->current());

            return redirect()->route('login');
        }

        return redirect()->route('pembeli.checkout', $this->barang->id);
    }

    public function hubungiPenjual()
    {
        if ($this->isGuest) {
            session()->put('url.intended', url()->current());

            return redirect()->route('login');
        }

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
