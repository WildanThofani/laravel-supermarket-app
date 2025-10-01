<?php

namespace App\Livewire;
use App\Models\Cart;
use Livewire\Component;

class AddToCart extends Component
{
    public $itemName;
    public $price;
    public $qty = 1;

    public function addToCart()
    {
        $this->validate([
            'itemName' => 'required',
            'price' => 'required',
            'qty' => 'required',
        ]);

        Cart::create([
            'itemName' => $this->itemName,
            'price' => $this->price,
            'qty' => $this->qty,
        ]);

        session()->flash('message', '✅ Product added to cart!');
    }

    public function render()
    {
        return view('livewire.add-to-cart');
    }
}
