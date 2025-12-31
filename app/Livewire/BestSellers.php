<?php

namespace App\Livewire;

use App\Services\CartService;
use App\Services\CatalogService;
use Livewire\Component;

class BestSellers extends Component
{
    public $products = [];
    public int $page = 1;
    public int $perPage = 4;

    public function mount(CatalogService $catalog)
    {
        $this->products = $catalog->listProducts([
            'badge' => 'Best Seller',
            'limit' => 12,
        ]);
    }

    public function getVisibleProductsProperty(): array
    {
        return array_slice($this->products, 0, $this->page * $this->perPage);
    }

    public function getHasMoreProperty(): bool
    {
        return count($this->products) > ($this->page * $this->perPage);
    }

    public function loadMore(): void
    {
        if ($this->hasMore) {
            $this->page++;
        }
    }

    public function addToCart($productId)
    {
        $product = collect($this->products)->firstWhere('id', $productId);
        if (!$product) {
            return;
        }
        app(CartService::class)->addProduct((int) $productId, 1);
        $this->dispatch('notify', message: "{$product['name']} added to cart!");
    }

    public function render()
    {
        return view('livewire.best-sellers');
    }
}
