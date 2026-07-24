<?php

namespace App\Livewire\Header;

use App\Models\Keranjang;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Header extends Component
{
    protected static string $viewPath = 'livewire.header.header';

    public function getCartCountProperty()
    {
        if (! Auth::check()) {
            return 0;
        }

        return Keranjang::where('user_id', Auth::id())->count();
    }

    public function render()
    {
        return view(static::$viewPath, [
            'cartCount' => $this->cartCount,
        ]);
    }
}
