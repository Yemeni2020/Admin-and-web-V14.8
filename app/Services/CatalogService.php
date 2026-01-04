<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;

class CatalogService
{
    public function listCategories(int $limit = 12): array
    {
        $categories = Category::where('home_status', true)
            ->priority()
            ->take($limit)
            ->get();

        return $categories->map(function (Category $category) {
            $image = $this->resolveCategoryImage($category);

            return [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'image_url' => $image,
            ];
        })->all();
    }

    public function listProducts(array $options = []): array
    {
        $query = Product::active()
            ->with(['category'])
            ->withCount(['reviews'])
            ->withAvg('reviews', 'rating');

        $sort = $options['sort'] ?? null;
        if ($sort === 'rating') {
            $query->orderByDesc('reviews_avg_rating');
        } elseif ($sort === 'newest') {
            $query->orderByDesc('id');
        } elseif ($sort === 'best_seller') {
            $query->withCount('orderDetails')->orderByDesc('order_details_count');
        } else {
            $query->orderByDesc('id');
        }

        $limit = $options['limit'] ?? 12;
        $products = $query->take((int) $limit)->get();

        $badge = $options['badge'] ?? null;

        return $products->map(function (Product $product) use ($badge) {
            return $this->mapProduct($product, $badge);
        })->all();
    }

    private function mapProduct(Product $product, ?string $badge = null): array
    {
        $unitPrice = (float) $product->unit_price;
        $discount = getProductDiscount(product: $product, price: $unitPrice);
        $price = max($unitPrice - $discount, 0);
        $oldPrice = $discount > 0 ? $unitPrice : null;

        $rating = $product->reviews_avg_rating ? round((float) $product->reviews_avg_rating, 1) : null;
        $reviews = (int) ($product->reviews_count ?? 0);

        return [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'image' => $this->resolveProductImage($product),
            'price' => $price,
            'old_price' => $oldPrice,
            'rating' => $rating,
            'reviews' => $reviews,
            'category' => $product->category?->name ?? 'Category',
            'badge' => $badge,
        ];
    }

    private function resolveProductImage(Product $product): string
    {
        $thumbnail = $product->thumbnail_full_url;
        if (is_array($thumbnail) && ($thumbnail['status'] ?? 0) === 200 && !empty($thumbnail['path'])) {
            return $thumbnail['path'];
        }

        return theme_asset('assets/img/placeholder/placeholder-1-1.png');
    }

    private function resolveCategoryImage(Category $category): string
    {
        $icon = $category->icon_full_url;
        if (is_array($icon) && ($icon['status'] ?? 0) === 200 && !empty($icon['path'])) {
            return $icon['path'];
        }

        return theme_asset('assets/img/placeholder/placeholder-1-1.png');
    }
}
