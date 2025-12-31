<?php

namespace App\Livewire;

use App\Services\CartService;
use Livewire\Component;

class CartSidebar extends Component
{
    public $cart = [];
    public $isOpen = false;
    protected $listeners = [
        'open-cart' => 'open',
        'close-cart' => 'close',
        'cart-updated' => 'refreshCart',
    ];

    public function mount(CartService $cartService)
    {
        $this->syncCart($cartService);
    }

    public function open()
    {
        $this->isOpen = true;
    }

    public function close()
    {
        $this->isOpen = false;
    }

    public function increment($index)
    {
        if (!isset($this->cart[$index])) {
            return;
        }

        $item = $this->cart[$index];
        $cartService = app(CartService::class);
        $cartService->updateQuantity((int) $item['id'], (int) $item['quantity'] + 1);
        $this->syncCart($cartService);
        // Keep the sidebar open after Livewire re-render
        $this->isOpen = true;
    }

    public function decrement($index)
    {
        if (!isset($this->cart[$index])) {
            return;
        }

        $item = $this->cart[$index];
        $quantity = max(1, (int) $item['quantity'] - 1);
        $cartService = app(CartService::class);
        $cartService->updateQuantity((int) $item['id'], $quantity);
        $this->syncCart($cartService);
        $this->isOpen = true;
    }

    public function removeItem($index)
    {
        if (!isset($this->cart[$index])) {
            return;
        }

        $item = $this->cart[$index];
        $cartService = app(CartService::class);
        $cartService->removeItem((int) $item['id']);
        $this->syncCart($cartService);
        $this->isOpen = true;
    }

    public function getSubtotalProperty()
    {
        return collect($this->cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });
    }

    public function render()
    {
        return view('livewire.cart-sidebar');
    }

    private function syncCart(CartService $cartService): void
    {
        $data = $cartService->getCart();
        $this->cart = $data['items'] ?? [];
    }

    public function refreshCart(): void
    {
        $this->syncCart(app(CartService::class));
    }
}
