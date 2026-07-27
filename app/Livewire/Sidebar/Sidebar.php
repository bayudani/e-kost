<?php

namespace App\Livewire\Sidebar;

use App\Models\Chat;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Sidebar extends Component
{
    public function getUnreadChatsCountProperty()
    {
        if (! Auth::check()) {
            return 0;
        }

        return Chat::where('id_penerima', Auth::id())
            ->where('is_read', false)
            ->count();
    }

    public function getMenusProperty()
    {
        if (! Auth::check()) {
            return [
                ['title' => 'Katalog Barang', 'route' => 'home', 'icon' => 'katalog'],
            ];
        }

        $role = Auth::user()->role ?? 'user';
        $prefix = request()->route()->getPrefix() ?? '';

        $menus = [];

        // Admin punya menu sendiri
        if ($role === 'admin') {
            $menus = [
                ['title' => 'Kelola User', 'route' => 'admin.user', 'icon' => 'user'],
                ['title' => 'Kelola Kategori', 'route' => 'admin.kategori', 'icon' => 'kategori'],
                ['title' => 'Kelola Barang', 'route' => 'admin.barang', 'icon' => 'barang'],
                ['title' => 'Verifikasi Pembayaran', 'route' => 'admin.verifikasi', 'icon' => 'verifikasi'],
                ['title' => 'Kelola Transaksi', 'route' => 'admin.transaksi', 'icon' => 'transaksi'],
            ];
        }
        // Kalau route prefix = /penjual → tampilin menu seller
        elseif (str_starts_with($prefix, '/penjual')) {
            $menus = [
                ['title' => 'Kelola Barang', 'route' => 'penjual.barang', 'icon' => 'barang'],
                ['title' => 'Transaksi Masuk', 'route' => 'penjual.transaksi', 'icon' => 'transaksi'],
                ['title' => 'Chat', 'route' => 'penjual.chat', 'icon' => 'chat', 'show_badge' => true],
                ['title' => 'Kembali Belanja', 'route' => 'home', 'icon' => 'katalog'],
            ];
        }
        // Default → menu buyer/browsing
        else {
            $menus = [
                ['title' => 'Katalog Barang', 'route' => 'home', 'icon' => 'katalog'],
                ['title' => 'Chat', 'route' => 'pembeli.chat', 'icon' => 'chat', 'show_badge' => true],
                ['title' => 'Transaksi Saya', 'route' => 'pembeli.status', 'icon' => 'transaksi'],
                ['title' => 'Riwayat', 'route' => 'pembeli.riwayat', 'icon' => 'riwayat'],
            ];
        }

        return $menus;
    }

    public function render()
    {
        return view('livewire.sidebar.sidebar', [
            'menus' => $this->menus,
            'unreadCount' => $this->unreadChatsCount,
        ]);
    }
}
