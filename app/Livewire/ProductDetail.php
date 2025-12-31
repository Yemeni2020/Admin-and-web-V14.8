<?php

namespace App\Livewire;

use App\Services\CatalogService;
use Illuminate\Support\Str;
use Livewire\Component;

class ProductDetail extends Component
{
    public $product;
    public $quantity = 1;
    public array $related = [];
    public array $reviews = [];

    public function mount($productId, CatalogService $catalog)
    {
        $product = $catalog->getProduct($productId);
        if (!$product) {
            abort(404, 'Product not found');
        }

        $features = [];
        $description = trim((string) ($product['description'] ?? ''));
        if ($description !== '') {
            $parts = preg_split('/(?<=[.!?])\s+/', $description) ?: [];
            $features = array_values(array_filter(array_map('trim', $parts)));
        }
        if (empty($features)) {
            $features = [
                'Durable build with premium materials.',
                'Designed for everyday use and easy maintenance.',
                'Backed by reliable support and fast shipping.',
            ];
        }

        $product['features'] = array_slice($features, 0, 3);
        $product['summary'] = $product['summary'] ?? Str::limit($description, 160, '');

        $this->product = $product;
        $this->reviews = $catalog->listReviews((int) ($product['id'] ?? $productId));
        $this->related = collect($catalog->listProducts([
            'category' => $product['category_slug'] ?? null,
            'limit' => 4,
            'sort' => 'rating',
        ]))
            ->reject(fn ($item) => ($item['id'] ?? null) === ($product['id'] ?? null))
            ->values()
            ->all();
    }

    public function increment()
    {
        $this->quantity++;
    }

    public function decrement()
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function render()
    {
        return view('livewire.product-detail');
    }
}
