<?php

namespace App\Livewire\Pembeli;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Keranjang;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class KatalogBarang extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public $search = '';

    public $kategori_id = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingKategoriId()
    {
        $this->resetPage();
    }

    public function setKategori($id)
    {
        $this->kategori_id = $id;
        $this->resetPage();
    }

    public function addToCart($barangId)
    {
        $barang = Barang::find($barangId);

        if (! $barang || $barang->user_id === Auth::id()) {
            $this->dispatch('alert', type: 'warning', message: 'Kamu tidak bisa menambahkan barangmu sendiri ke keranjang.');

            return;
        }

        $existing = Keranjang::where('user_id', Auth::id())
            ->where('barang_id', $barangId)
            ->first();

        if ($existing) {
            $this->dispatch('alert', type: 'info', message: 'Barang sudah ada di keranjang.');
        } else {
            Keranjang::create([
                'user_id' => Auth::id(),
                'barang_id' => $barangId,
            ]);
            $this->dispatch('alert', type: 'success', message: 'Barang ditambahkan ke keranjang!');
        }
    }

    public function render()
    {
        $kategoris = Kategori::all();

        $barangs = Barang::with(['kategori', 'user'])
            ->where('status', 'tersedia')
            ->when($this->search, function ($query) {
                $query->where('nama_barang', 'like', '%'.$this->search.'%')
                    ->orWhere('deskripsi', 'like', '%'.$this->search.'%');
            })
            ->when($this->kategori_id, function ($query) {
                $query->where('kategori_id', $this->kategori_id);
            })
            ->latest()
            ->paginate(12);

        return view('livewire.pembeli.katalog-barang', [
            'barangs' => $barangs,
            'kategoris' => $kategoris,
        ]);
    }
}
