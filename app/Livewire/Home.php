<?php

namespace App\Livewire;

use App\Services\CatalogService;
use Livewire\Component;

class Home extends Component
{
    public array $categories = [];

    public function mount(CatalogService $catalog): void
    {
        $fallbackImages = [
            'https://tailwindcss.com/plus-assets/img/ecommerce-images/home-page-01-category-01.jpg',
            'https://tailwindcss.com/plus-assets/img/ecommerce-images/home-page-01-category-02.jpg',
            'https://tailwindcss.com/plus-assets/img/ecommerce-images/home-page-01-category-04.jpg',
            'https://tailwindcss.com/plus-assets/img/ecommerce-images/home-page-01-category-05.jpg',
            'https://tailwindcss.com/plus-assets/img/ecommerce-images/home-page-01-category-03.jpg',
        ];

        $accents = [
            'from-slate-900/80 via-slate-900/40 to-transparent',
            'from-blue-900/80 via-blue-900/40 to-transparent',
            'from-indigo-900/80 via-indigo-900/40 to-transparent',
            'from-emerald-900/80 via-emerald-900/40 to-transparent',
            'from-amber-900/80 via-amber-900/40 to-transparent',
        ];

        $categories = $catalog->listCategories();
        if (!$categories) {
            $this->categories = [];
            return;
        }

        $this->categories = collect($categories)->values()->map(function ($category, $index) use ($fallbackImages, $accents) {
            return [
                'label' => $category['name'] ?? 'Category',
                'image' => $category['image_url'] ?: ($fallbackImages[$index % count($fallbackImages)] ?? ''),
                'href' => route('products', [
                    'data_from' => 'category',
                    'category_id' => $category['id'] ?? null,
                ]),
                'accent' => $accents[$index % count($accents)],
            ];
        })->all();
    }

    public function render()
    {
        return view('livewire.home', [
            'categories' => $this->categories,
        ])->layout('components.layouts.app');
    }
}
