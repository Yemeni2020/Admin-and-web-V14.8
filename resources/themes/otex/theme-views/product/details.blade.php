@php
    $productModel = $product ?? null;
    $pageTitle = $productModel?->meta_title ?: ($productModel?->name ?? 'Product details');
@endphp

@push('css_or_js')
    {{-- @include(VIEW_FILE_NAMES['product_seo_meta_content_partials'], [
        
        'product' => $productModel ?? $product,
    ]) --}}
    <link rel="stylesheet" href="{{ theme_asset(path: 'public/assets/front-end/css/product-details.css') }}"/>
@endpush

<x-layouts.app title="{{ $pageTitle }}">
    @php
        $productImage = $productModel ? getStorageImages($productModel?->thumbnail_full_url, 'product') : '';
        $categoryName = $productModel?->category?->name ?? 'Product';
        $summaryText = $productModel?->details
            ? \Illuminate\Support\Str::limit(strip_tags($productModel->details), 160)
            : 'Explore this product in detail.';
        $descriptionText = $productModel?->details ? strip_tags($productModel->details) : '';
        $descriptionParts =
            $descriptionText !== ''
                ? array_values(array_filter(preg_split('/\\r\\n|\\r|\\n|(?<=[.!?])\\s+/', $descriptionText)))
                : ($summaryText !== ''
                    ? [$summaryText]
                    : []);

        $unitPrice = $productModel ? (float) $productModel->unit_price : 0;
        $discount = $productModel ? getProductDiscount(product: $productModel, price: $unitPrice) : 0;
        $price = max($unitPrice - $discount, 0);
        $badge = $discount > 0 ? 'Sale' : null;

        $overallRatingData = $overallRating ?? null;
        if (is_array($overallRatingData)) {
            $ratingValue = (float) ($overallRatingData[0] ?? 0);
            $reviewCount = (int) ($overallRatingData[1] ?? 0);
        } elseif ($productModel?->reviews) {
            $ratingData = getOverallRating($productModel->reviews);
            $ratingValue = (float) ($ratingData[0] ?? 0);
            $reviewCount = (int) ($ratingData[1] ?? 0);
        } else {
            $ratingValue = 0;
            $reviewCount = 0;
        }

        $reviewsList = $productReviews ?? [];
        $relatedList = $relatedProducts ?? [];
        $features = $productModel?->features ?? [];
        $quantity = $quantity ?? 1;
        $product = is_array($product ?? null) ? $product : (array) ($product ?? []);
        $productThumbs = $product['thumbnail'] ?? [];
        if (is_string($productThumbs)) {
            $productThumbs = $productThumbs !== '' ? [$productThumbs] : [];
        } elseif (!is_array($productThumbs)) {
            $productThumbs = [];
        }
        $product = array_merge(
            [
                'name' => $productModel?->name ?? 'Product',
                'image' => $productImage,
                'rating' => $ratingValue,
                'reviews' => $reviewCount,
                'category' => $categoryName,
                'badge' => $badge,
                'price' => $price,
                'old_price' => $discount > 0 ? $unitPrice : null,
                'thumbnail' => $productThumbs,
            ],
            $product,
        );

        $productFillables = [];
        if ($productModel) {
            $formatFillableValue = function ($value) {
                if (is_null($value) || $value === '') {
                    return '-';
                }
                if (is_bool($value)) {
                    return $value ? 'Yes' : 'No';
                }
                if (is_array($value) || $value instanceof \JsonSerializable) {
                    return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                }
                if ($value instanceof \DateTimeInterface) {
                    return $value->format('Y-m-d H:i:s');
                }
                return (string) $value;
            };
            $categoryNames = [];
            $categoryPayload = json_decode($productModel->category_ids ?? '[]', true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($categoryPayload)) {
                $ids = array_filter(array_map(fn ($item) => data_get($item, 'id'), $categoryPayload));
                if (!empty($ids)) {
                    $categoryNames = \App\Models\Category::whereIn('id', $ids)->pluck('name', 'id')->toArray();
                }
            }

            $jsonFieldHandlers = [
                'colors' => fn ($data) => collect($data)->filter()->values()->map(fn ($value) => is_string($value) ? $value : json_encode($value))->implode(', '),
                'choice_options' => fn ($data) => collect($data)->map(function ($choice) {
                    $title = $choice['title'] ?? ($choice['name'] ?? 'Option');
                    $opts = is_array($choice['options']) ? implode(', ', $choice['options']) : (string) ($choice['options'] ?? '');
                    return "{$title}: {$opts}";
                })->implode(' | '),
                'variation' => fn ($data) => collect($data)->map(function ($variant) {
                    $parts = [];
                    if (isset($variant['type'])) {
                        $parts[] = "Type: {$variant['type']}";
                    }
                    if (isset($variant['price'])) {
                        $parts[] = "Price: {$variant['price']}";
                    }
                    if (isset($variant['qty'])) {
                        $parts[] = "Qty: {$variant['qty']}";
                    }
                    return implode(', ', $parts);
                })->implode(' / '),
                'digital_product_file_types' => fn ($data) => is_array($data) ? implode(', ', $data) : (string) ($data ?? ''),
                'digital_product_extensions' => fn ($data) => is_array($data) ? implode(', ', $data) : (string) ($data ?? ''),
            ];

            $visibleFields = [
                'name',
                'slug',
                'code',
                'category_id',
                'brand_id',
                'unit',
                'product_type',
                'current_stock',
                'minimum_order_qty',
                'unit_price',
                'discount',
                'tax',
                'shipping_cost',
                'status',
                'details',
                'colors',
                'choice_options',
                'variation',
                'category_ids',
            ];

            foreach ($productModel->getFillable() as $attribute) {
                if (!in_array($attribute, $visibleFields, true)) {
                    continue;
                }
                $formattedValue = $formatFillableValue($productModel->{$attribute});
                if ($formattedValue === '-') {
                    continue;
                }
                if (in_array($attribute, array_keys($jsonFieldHandlers), true) && is_string($formattedValue)) {
                    $decoded = json_decode($formattedValue, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $handler = $jsonFieldHandlers[$attribute];
                        $formattedValue = $handler($decoded);
                    }
                    $productFillables[$attribute] = $formattedValue ?: '-';
                    continue;
                }
                if ($attribute === 'category_ids' && is_string($formattedValue)) {
                    $decoded = json_decode($formattedValue, true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        $lines = [];
                        foreach ($decoded as $item) {
                            $id = data_get($item, 'id');
                            $position = data_get($item, 'position');
                            $label = $id ? ($categoryNames[$id] ?? "ID {$id}") : 'Category';
                            $details = $position ? "pos {$position}" : null;
                            $lines[] = trim($label . ($details ? " ({$details})" : ''));
                        }
                        $formattedValue = implode(', ', array_filter($lines));
                    }
                }
                if (strip_tags($formattedValue) !== $formattedValue) {
                    $productFillables[$attribute] = new \Illuminate\Support\HtmlString($formattedValue);
                    continue;
                }
                $productFillables[$attribute] = $formattedValue;
            }
        }

        $colorOptions = [];
        if ($productModel && !empty($productModel->colors)) {
            $decodedColors = json_decode($productModel->colors, true);
            if (is_array($decodedColors)) {
                $colorOptions = array_values($decodedColors);
            }
        }

        $choiceOptions = [];
        if ($productModel && !empty($productModel->choice_options)) {
            $decodedChoices = json_decode($productModel->choice_options, true);
            if (is_array($decodedChoices)) {
                $choiceOptions = array_map(fn ($choice) => is_array($choice) ? $choice : (array) $choice, $decodedChoices);
            }
        }

        $minimumOrderQty = (int) ($productModel->minimum_order_qty ?? 1);
        $availableStock = (int) ($productModel->current_stock ?? 0);
    @endphp

    {{-- <main class="bg-slate-50 min-h-screen">
        <section class="bg-slate-900 text-white py-14">
            <div class="container mx-auto px-4">
                <p class="text-sm uppercase tracking-[0.2em] text-blue-300 font-semibold">
                    {{ $categoryName }}
                </p>
                <h1 class="text-3xl md:text-4xl font-bold mb-3">{{ $productModel?->name ?? 'Product details' }}</h1>
                <p class="text-slate-200 max-w-2xl">
                    {{ $summaryText }}
                </p>
            </div>
        </section>

        <section class="container mx-auto px-4 py-12 space-y-12">
            <div class="grid lg:grid-cols-2 gap-10">
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-slate-100 relative">
                    <img src="{{ $productImage }}" alt="{{ $productModel?->name ?? 'Product' }}"
                        class="w-full h-full object-cover max-h-[520px]">

                    @if (!empty($badge))
                        <div
                            class="absolute top-4 left-4 bg-blue-600/90 text-white px-3 py-1 rounded-full text-xs font-semibold shadow">
                            {{ $badge }}
                        </div>
                    @endif
                </div>

                <div class="space-y-6">
                    <div class="flex items-center gap-3 text-sm text-slate-500">
                        <div class="flex items-center gap-1 text-yellow-400">
                            @for ($i = 0; $i < 5; $i++)
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-star w-4 h-4 {{ $i < floor($ratingValue) ? 'fill-current' : 'text-slate-300' }}">
                                    <path
                                        d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                                    </path>
                                </svg>
                            @endfor
                        </div>
                        <span class="text-slate-600 font-semibold">{{ number_format($ratingValue, 1) }}/5 rating</span>
                        <span class="text-slate-400">({{ $reviewCount }} reviews)</span>
                    </div>

                    <p class="text-slate-700 leading-relaxed text-lg">{{ $descriptionText }}</p>

                    @if (!empty($features))
                        <ul class="space-y-3">
                            @foreach ($features as $feature)
                                <li class="flex items-start gap-3 text-slate-700">
                                    <span
                                        class="mt-1 inline-flex items-center justify-center rounded-full bg-blue-50 text-blue-600 w-6 h-6">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-check w-4 h-4">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </span>
                                    <span class="text-sm md:text-base">{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <div
                        class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between bg-white border border-slate-100 rounded-xl p-5 shadow-sm">
                        <div>
                            <p class="text-slate-500 text-sm">Price</p>
                            <div class="flex items-baseline gap-2">
                                <span class="text-3xl font-bold text-slate-900">
                                    <x-currency :amount="number_format($price, 2)" />
                                </span>
                                @if ($discount > 0)
                                    <span class="text-sm text-slate-400 line-through">
                                        <x-currency :amount="number_format($unitPrice, 2)" />
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <x-button type="button" variant="outline" size="sm"
                                class="rounded-full text-blue-600 bg-blue-50 hover:bg-blue-100 border-blue-50">Save</x-button>
                            <x-button type="button" size="lg" variant="solid" class="rounded-full px-5"
                                data-add-to-cart data-product-id="{{ $productModel?->id ?? '' }}">
                                Add to cart
                            </x-button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="text-2xl font-bold text-slate-900">Reviews</h2>
                        <span class="text-sm text-slate-500">{{ $reviewCount }} total</span>
                    </div>
                    @forelse ($reviewsList as $review)
                        @php
                            $reviewRating = (int) data_get($review, 'rating', 0);
                            $reviewName = trim((string) data_get($review, 'customer.f_name', 'Review') . ' ' . (string) data_get($review, 'customer.l_name', ''));
                            if ($reviewName === '') {
                                $reviewName = 'Review';
                            }
                            $reviewDate = data_get($review, 'created_at');
                            $reviewDateLabel = $reviewDate ? $reviewDate->format('M d, Y') : '';
                            $reviewBody = data_get($review, 'comment', '');
                        @endphp
                        <div class="bg-white p-5 rounded-xl border border-slate-100">
                            <div class="flex items-center justify-between">
                                <p class="font-semibold text-slate-900">{{ $reviewName }}</p>
                                <span class="text-xs text-slate-400">{{ $reviewDateLabel }}</span>
                            </div>
                            <div class="mt-2 flex items-center gap-2 text-sm text-yellow-400">
                                @for ($i = 0; $i < 5; $i++)
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-star w-3 h-3 {{ $i < $reviewRating ? 'fill-current' : 'text-slate-300' }}">
                                        <path
                                            d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                                        </path>
                                    </svg>
                                @endfor
                            </div>
                            <p class="mt-3 text-sm text-slate-600">{{ $reviewBody }}</p>
                        </div>
                    @empty
                        <div class="bg-white p-6 rounded-xl border border-slate-100 text-sm text-slate-500">
                            No reviews yet.
                        </div>
                    @endforelse
                </div>

                <div class="space-y-4">
                    <div class="bg-white p-6 rounded-xl border border-slate-100">
                        <h3 class="text-lg font-semibold text-slate-900">Shipping</h3>
                        <p class="mt-2 text-sm text-slate-600">Ships in 2-4 business days with tracking.</p>
                        <p class="mt-2 text-sm text-slate-600">Free returns within 30 days.</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl border border-slate-100">
                        <h3 class="text-lg font-semibold text-slate-900">Support</h3>
                        <p class="mt-2 text-sm text-slate-600">Questions? Contact support anytime.</p>
                    </div>
                </div>
            </div>

            @if (!empty($relatedList) && count($relatedList) > 0)
                <div class="space-y-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-2xl font-bold text-slate-900">You may also like</h2>
                        <a href="{{ route('products') }}"
                            class="text-sm font-semibold text-blue-600 hover:underline">Browse all</a>
                    </div>
                    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach ($relatedList as $item)
                            @php
                                $relatedImage = getStorageImages($item?->thumbnail_full_url, 'product');
                                $relatedUnit = (float) $item->unit_price;
                                $relatedDiscount = getProductDiscount(product: $item, price: $relatedUnit);
                                $relatedPrice = max($relatedUnit - $relatedDiscount, 0);
                                $relatedSlug = $item->slug ?: $item->id;
                            @endphp
                            <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden shadow-sm">
                                <a href="{{ route('product', $relatedSlug) }}" class="block">
                                    <img src="{{ $relatedImage }}" alt="{{ $item->name ?? 'Product' }}"
                                        class="h-40 w-full object-cover">
                                </a>
                                <div class="p-4">
                                    <p class="text-xs text-slate-500">{{ $item->category?->name ?? 'Category' }}</p>
                                    <h3 class="mt-1 text-sm font-semibold text-slate-900 line-clamp-2">
                                        {{ $item->name ?? 'Product' }}</h3>
                                    <div class="mt-3 flex items-center justify-between">
                                        <span class="text-sm font-semibold text-blue-600">
                                            <x-currency :amount="number_format($relatedPrice, 2)" />
                                        </span>
                                        <button type="button"
                                            class="text-xs font-semibold text-slate-700 hover:text-blue-600"
                                            data-add-to-cart data-product-id="{{ $item->id ?? '' }}">
                                            Add
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>
    </main> --}}
    {{-- $productImage --}}
    <div class="bg-white py-12" data-product-detail>
        <div class="container mx-auto px-4 sm:px-6 lg:px-10">
            <nav class="flex text-sm text-slate-500 mb-8">
                <a href="/" class="hover:text-blue">Home</a>
                <span class="mx-2">/</span>
                <a href="/shop" class="hover:text-blue-600">Shop</a>
                <span class="mx-2">/</span>
                <span class="text-slate-900 font-medium">{{ $product['name'] }}</span>
            </nav>

            <div class="grid lg:grid-cols-2 gap-12 mb-16">
                <div class="space-y-4">
                    <div class="relative aspect-square bg-white rounded-2xl overflow-hidden border-slate-100 shadow-sm">
                        <img id="pd-main-image" src="{{ $product['image'] }}" alt="{{ $product['name'] }}"
                            class="w-full h-full object-cover transition duration-300">
                        <button type="button"
                            class="absolute left-3 top-1/2 z-10 -translate-y-1/2 rounded-full bg-white/80 px-2 py-2 text-slate-700 shadow ring-1 ring-slate-200 transition hover:bg-white"
                            aria-label="Previous image"
                            data-slider-prev>
                            <span aria-hidden="true" class="text-lg font-semibold leading-none">&lsaquo;</span>
                        </button>
                        <button type="button"
                            class="absolute right-3 top-1/2 z-10 -translate-y-1/2 rounded-full bg-white/80 px-2 py-2 text-slate-700 shadow ring-1 ring-slate-200 transition hover:bg-white"
                            aria-label="Next image"
                            data-slider-next>
                            <span aria-hidden="true" class="text-lg font-semibold leading-none">&rsaquo;</span>
                        </button>
                    </div>
                    <div class="grid grid-cols-4 gap-4">
                        @foreach ($productThumbs as $idx => $thumb)
                            <button
                                class="aspect-square rounded-xl overflow-hidden border-2 transition-colors {{ $idx === 0 ? 'border-blue-600' : 'border-transparent' }}"
                                data-thumb data-index="{{ $idx }}">
                                <img src="{{ $thumb }}" alt="Thumbnail" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                </div>
                <div class="space-y-8">
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <span
                                class="bg-blue-100 text-blue-700 text-xs font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wide">{{ $product['category'] ?? 'Interior' }}</span>
                            @if (!empty($product['badge']))
                                <span
                                    class="bg-amber-100 text-amber-700 text-xs font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wide">{{ $product['badge'] }}</span>
                            @endif
                        </div>
                        <h1 class="text-3xl md:text-4xl font-bold text-slate-900 mb-3">{{ $product['name'] }}</h1>
                        <div class="flex items-center gap-4">
                            <div class="flex text-yellow-400 text-sm">
                                @php
                                    $filled = floor($product['rating']);
                                    $max = 5;
                                @endphp
                                @for ($i = 0; $i < $max; $i++)
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="lucide lucide-star w-4 h-4 {{ $i < $filled ? 'fill-current' : 'text-slate-300' }}">
                                        <path
                                            d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                                        </path>
                                    </svg>
                                @endfor
                            </div>
                            <span class="text-slate-500 text-sm">{{ $product['reviews'] }} Reviews</span>
                        </div>
                    </div>
                    <div class="flex items-end gap-4 border-b border-slate-100 pb-6">
                        <span class="text-4xl font-bold text-blue-600"><x-currency :amount="number_format($product['price'], 2)" /></span>
                        <span class="text-slate-400 line-through mb-1.5"><x-currency :amount="number_format($product['old_price'], 2)" /></span>
                    </div>
                    <form class="space-y-8">
                        @csrf
                        @if (!empty($colorOptions))
                            <div>
                                <h2 class="text-sm font-semibold text-slate-800">Color</h2>
                                <fieldset aria-label="Choose a color" class="mt-4">
                                    <div class="flex flex-wrap gap-3">
                                        @foreach ($colorOptions as $index => $color)
                                            <label
                                                class="relative inline-flex items-center justify-center rounded-full border border-slate-200 p-1 transition hover:border-blue-500">
                                                <input type="radio" name="color" value="{{ $color }}"
                                                    {{ $index === 0 ? 'checked' : '' }} class="sr-only peer" />
                                                <span
                                                    class="h-9 w-9 rounded-full border border-slate-200 shadow-sm transition peer-checked:border-blue-500 peer-checked:ring-2 peer-checked:ring-blue-500 peer-checked:ring-offset-2 peer-checked:ring-offset-white"
                                                    style="background-color: {{ $color }};">
                                                </span>
                                                <span class="sr-only">{{ $color }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </fieldset>
                            </div>
                        @endif

                        @foreach ($choiceOptions as $choice)
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <h2 class="text-sm font-semibold text-slate-800">
                                        {{ $choice['title'] ?? \Illuminate\Support\Str::headline(str_replace('_', ' ', $choice['name'] ?? 'Option')) }}
                                    </h2>
                                </div>
                                <fieldset aria-label="Choose {{ strtolower($choice['title'] ?? $choice['name'] ?? 'option') }}">
                                    <div class="grid grid-cols-3 gap-2 md:grid-cols-4 lg:grid-cols-6">
                                        @foreach ($choice['options'] ?? [] as $index => $option)
                                            <label
                                                class="relative flex items-center justify-center rounded-xl border text-xs font-semibold sm:text-sm py-2 cursor-pointer transition {{ $index === 0 ? 'border-blue-500 bg-blue-50 text-blue-700' : 'border-slate-200 hover:border-blue-500 hover:text-blue-700' }}">
                                                <input type="radio" name="{{ $choice['name'] }}" value="{{ $option }}"
                                                    {{ $index === 0 ? 'checked' : '' }} class="sr-only peer" />
                                                <span class="relative z-10">{{ $option }}</span>
                                                <span
                                                    class="absolute inset-0 rounded-xl border-2 border-blue-500 opacity-0 transition peer-checked:opacity-100 pointer-events-none">
                                                </span>
                                            </label>
                                        @endforeach
                                    </div>
                                </fieldset>
                            </div>
                        @endforeach

                        <div class="flex flex-wrap gap-2">
                            <div
                                class="flex w-max items-center justify-between border border-slate-200 rounded-full bg-white px-2 py-1 shadow-sm">
                                <button type="button" data-quantity-control="decrement"
                                    class="btn-number rounded-full p-2 text-slate-600 transition hover:text-blue-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                                    data-field="quantity"
                                    data-type="minus"
                                    data-producttype="{{ $product['product_type'] ?? '' }}">
                                    <span class="sr-only">Decrease quantity</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-minus w-4 h-4">
                                        <path d="M5 12h14"></path>
                                    </svg>
                                </button>
                                <input type="number" name="quantity" min="{{ $minimumOrderQty }}"
                                    max="{{ $availableStock > 0 ? $availableStock : $minimumOrderQty }}"
                                    value="{{ $minimumOrderQty }}" data-quantity-input
                                    class="input-number w-14 border-0 text-center text-base font-semibold text-slate-700 focus:outline-none"
                                    data-producttype="{{ $product['product_type'] ?? '' }}"
                                    aria-label="Quantity" />
                                <button type="button" data-quantity-control="increment"
                                    class="btn-number rounded-full p-2 text-slate-600 transition hover:text-blue-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                                    data-field="quantity"
                                    data-type="plus"
                                    data-producttype="{{ $product['product_type'] ?? '' }}">
                                    <span class="sr-only">Increase quantity</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-plus w-4 h-4">
                                        <path d="M5 12h14"></path>
                                        <path d="M12 5v14"></path>
                                    </svg>
                                </button>
                            </div>
                            <x-button type="submit" size="lg" variant="solid"
                                class="rounded-full px-6 sm:flex-1 sm:px-8">
                                Add to cart
                            </x-button>
                        </div>
                    </form>
                    <div class="space-y-10">


                        <section aria-labelledby="policies-heading" class="space-y-4">
                            <h2 id="policies-heading" class="text-lg font-semibold text-slate-900">Our Policies</h2>
                            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="flex gap-3 rounded-xl border border-slate-200 p-4 bg-slate-50">
                                    <div class="shrink-0 text-blue-600">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.5" aria-hidden="true" class="w-6 h-6">
                                            <path
                                                d="m6.115 5.19.319 1.913A6 6 0 0 0 8.11 10.36L9.75 12l-.387.775c-.217.433-.132.956.21 1.298l1.348 1.348c.21.21.329.497.329.795v1.089c0 .426.24.815.622 1.006l.153.076c.433.217.956.132 1.298-.21l.723-.723a8.7 8.7 0 0 0 2.288-4.042 1.087 1.087 0 0 0-.358-1.099l-1.33-1.108c-.251-.21-.582-.299-.905-.245l-1.17.195a1.125 1.125 0 0 1-.98-.314l-.295-.295a1.125 1.125 0 0 1 0-1.591l.13-.132a1.125 1.125 0 0 1 1.3-.21l.603.302a.809.809 0 0 0 1.086-1.086L14.25 7.5l1.256-.837a4.5 4.5 0 0 0 1.528-1.732l.146-.292M6.115 5.19A9 9 0 1 0 17.18 4.64M6.115 5.19A8.965 8.965 0 0 1 12 3c1.929 0 3.716.607 5.18 1.64"
                                                stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <dt class="text-sm font-semibold text-slate-900">International delivery</dt>
                                        <dd class="text-sm text-slate-600">Get your order in 2 years</dd>
                                    </div>
                                </div>
                                <div class="flex gap-3 rounded-xl border border-slate-200 p-4 bg-slate-50">
                                    <div class="shrink-0 text-blue-600">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.5" aria-hidden="true" class="w-6 h-6">
                                            <path
                                                d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
                                                stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <dt class="text-sm font-semibold text-slate-900">Loyalty rewards</dt>
                                        <dd class="text-sm text-slate-600">Don't look at other tees</dd>
                                    </div>
                                </div>
                            </dl>
                        </section>
                    </div>
              </div>
          </div>
              <div class="mb-24">
                  <div dir="ltr" data-orientation="horizontal" class="w-full" data-tabs>
                      <div role="tablist" aria-orientation="horizontal"
                          class="inline-flex items-center text-slate-500 w-full justify-start border-b border-slate-200 bg-transparent p-0 h-auto gap-8 rounded-none"
                          tabindex="0" data-orientation="horizontal" style="outline: none;">
                          <button type="button" role="tab" aria-selected="true"
                              aria-controls="radix-:r2:-content-description" data-state="active"
                              id="radix-:r2:-trigger-description"
                              data-tab-trigger="description"
                              class="inline-flex items-center justify-center whitespace-nowrap font-medium ring-offset-white transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 data-[state=active]:text-slate-900 data-[state=active]:bg-transparent data-[state=active]:shadow-none data-[state=active]:border-blue-600 border-b-2 border-transparent rounded-none px-0 py-4 text-base"
                              tabindex="-1" data-orientation="horizontal"
                              data-radix-collection-item="">Description</button>
                          <button type="button" role="tab" aria-selected="false"
                              aria-controls="radix-:r2:-content-reviews" data-state="inactive"
                              id="radix-:r2:-trigger-reviews"
                              data-tab-trigger="reviews"
                              class="inline-flex items-center justify-center whitespace-nowrap font-medium ring-offset-white transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 data-[state=active]:text-slate-900 data-[state=active]:bg-transparent data-[state=active]:shadow-none data-[state=active]:border-blue-600 border-b-2 border-transparent rounded-none px-0 py-4 text-base"
                              tabindex="0" data-orientation="horizontal" data-radix-collection-item="">Reviews
                              ({{ $reviewCount }})</button>
                          <button type="button" role="tab" aria-selected="false"
                              aria-controls="radix-:r2:-content-shipping" data-state="inactive"
                              id="radix-:r2:-trigger-shipping"
                              data-tab-trigger="shipping"
                              class="inline-flex items-center justify-center whitespace-nowrap font-medium ring-offset-white transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 data-[state=active]:text-slate-900 data-[state=active]:bg-transparent data-[state=active]:shadow-none data-[state=active]:border-blue-600 border-b-2 border-transparent rounded-none px-0 py-4 text-base"
                              tabindex="-1" data-orientation="horizontal" data-radix-collection-item="">Shipping &
                              Returns</button>
                      </div>
                      <div class="mt-8">
                          <div data-state="active" data-orientation="horizontal" role="tabpanel"
                              aria-labelledby="radix-:r2:-trigger-description" id="radix-:r2:-content-description"
                              tabindex="0"
                              data-tab-content="description"
                          class="mt-2 ring-offset-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 space-y-6 text-slate-600 leading-relaxed">
                              <div class="space-y-6">
                                  <div class="space-y-3">
                                      <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Overview</p>
                                      @if (count($descriptionParts) > 0)
                                          @foreach ($descriptionParts as $part)
                                              <p>{{ $part }}</p>
                                          @endforeach
                                      @else
                                          <p class="text-sm text-slate-500">No description available.</p>
                                      @endif
                                  </div>
                                  @if (!empty($productFillables))
                                      <div class="space-y-3">
                                          <h3 class="text-lg font-semibold text-slate-900">Product records</h3>
                                          <div class="grid gap-3 sm:grid-cols-2">
                                              @foreach ($productFillables as $field => $value)
                                              <div class="rounded-2xl border border-slate-100 bg-white px-4 py-3 text-sm">
                                                  <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">
                                                      {{ \Illuminate\Support\Str::headline(str_replace('_', ' ', $field)) }}
                                                  </p>
                                                  <p class="mt-1 text-sm text-slate-700 break-words">
                                                      @if ($value instanceof \Illuminate\Support\HtmlString)
                                                          {!! $value !!}
                                                      @else
                                                          {{ $value }}
                                                      @endif
                                                  </p>
                                              </div>
                                              @endforeach
                                          </div>
                                      </div>
                                  @endif
                              </div>
                          </div>
                          <div data-state="inactive" data-orientation="horizontal" role="tabpanel"
                              aria-labelledby="radix-:r2:-trigger-reviews" id="radix-:r2:-content-reviews"
                              tabindex="0"
                              data-tab-content="reviews"
                          class="mt-2 ring-offset-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 space-y-6">
                              @php
                                  $displayReviews = collect($reviewsList)->take(3);
                              @endphp
                              <div class="grid gap-4 lg:grid-cols-[minmax(0,1.25fr)_minmax(0,0.75fr)]">
                                  <div class="rounded-2xl border border-slate-100 p-6 bg-white shadow-sm">
                                      <div class="flex items-center justify-between">
                                          <div>
                                              <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">
                                                  Average rating
                                              </p>
                                              <p class="text-3xl font-bold text-slate-900">
                                                  {{ number_format($ratingValue, 1) }}/5
                                              </p>
                                          </div>
                                          <p class="text-sm text-slate-500">{{ $reviewCount }} {{ translate('reviews') }}</p>
                                      </div>
                                      <div class="mt-3 flex items-center gap-1 text-yellow-400">
                                          @for ($i = 0; $i < 5; $i++)
                                              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                  stroke-linecap="round" stroke-linejoin="round"
                                                  class="lucide lucide-star w-4 h-4 {{ $i < floor($ratingValue) ? 'fill-current' : 'text-slate-300' }}">
                                                  <path
                                                      d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                                                  </path>
                                              </svg>
                                          @endfor
                                      </div>
                                  </div>
                                  <div class="rounded-2xl border border-slate-100 p-6 bg-white shadow-sm">
                                      <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Details</p>
                                      <ul class="mt-3 space-y-2 text-sm text-slate-600">
                                          <li>Min order: {{ $product['minimum_order_qty'] ?? 1 }}</li>
                                          <li>Stock: {{ $productModel?->current_stock ?? 0 }}</li>
                                          <li>Seller: {{ $productModel?->seller?->shop->name ?? 'In-house' }}</li>
                                          <li>Request status: {{ $productModel?->request_status == 1 ? 'Active' : 'Closed' }}</li>
                                      </ul>
                                  </div>
                              </div>
                              <div class="space-y-3">
                                  @if ($displayReviews->isEmpty())
                                      <div class="rounded-2xl border border-slate-100 bg-white p-6 text-sm text-slate-500">
                                          No reviews yet.
                                      </div>
                                  @else
                                      @foreach ($displayReviews as $review)
                                          @php
                                              $reviewRating = (int) data_get($review, 'rating', 0);
                                              $reviewName = trim((string) data_get($review, 'customer.f_name', 'Review') . ' ' . (string) data_get($review, 'customer.l_name', ''));
                                              if ($reviewName === '') {
                                                  $reviewName = 'Review';
                                              }
                                              $reviewDate = data_get($review, 'created_at');
                                              $reviewDateLabel = $reviewDate ? $reviewDate->format('M d, Y') : '';
                                              $reviewBody = data_get($review, 'comment', '');
                                          @endphp
                                          <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                                              <div class="flex items-center justify-between">
                                                  <p class="font-semibold text-slate-900">{{ $reviewName }}</p>
                                                  <span class="text-xs text-slate-400">{{ $reviewDateLabel }}</span>
                                              </div>
                                              <div class="mt-2 flex items-center gap-2 text-sm text-yellow-400">
                                                  @for ($i = 0; $i < 5; $i++)
                                                      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                          viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                          stroke-linecap="round" stroke-linejoin="round"
                                                          class="lucide lucide-star w-3 h-3 {{ $i < $reviewRating ? 'fill-current' : 'text-slate-300' }}">
                                                          <path
                                                              d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z">
                                                          </path>
                                                      </svg>
                                                  @endfor
                                              </div>
                                              <p class="mt-3 text-sm text-slate-600">{{ $reviewBody }}</p>
                                          </div>
                                      @endforeach
                                      @if ($reviewCount > $displayReviews->count())
                                          <p class="text-xs text-slate-500">
                                              Showing {{ $displayReviews->count() }} of {{ $reviewCount }} reviews.
                                          </p>
                                      @endif
                                  @endif
                              </div>
                          </div>
                          <div data-state="inactive" data-orientation="horizontal" role="tabpanel"
                              aria-labelledby="radix-:r2:-trigger-shipping" id="radix-:r2:-content-shipping"
                              tabindex="0"
                              data-tab-content="shipping"
                          class="mt-2 ring-offset-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 space-y-4 text-slate-600 leading-relaxed"
                          >
                              <div class="rounded-2xl border border-slate-100 bg-white p-6">
                                  <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">
                                      Shipping cost
                                  </p>
                                  <p class="text-sm text-slate-600 mt-2">
                                      @if (($productModel?->shipping_cost ?? 0) > 0)
                                          <x-currency :amount="number_format($productModel->shipping_cost, 2)" />
                                      @else
                                          Calculated at checkout
                                      @endif
                                  </p>
                              </div>
                              <div class="rounded-2xl border border-slate-100 bg-white p-6">
                                  <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">
                                      Availability
                                  </p>
                                  <p class="text-sm text-slate-600 mt-1">Stock: {{ $productModel?->current_stock ?? 0 }}</p>
                                  <p class="text-sm text-slate-600">Min order: {{ $product['minimum_order_qty'] ?? 1 }}</p>
                                  <p class="text-sm text-slate-600">
                                      Free shipping:
                                      {{ $productModel?->free_shipping ? 'Yes' : 'No' }}
                                  </p>
                              </div>
                              <div class="rounded-2xl border border-slate-100 bg-white p-6">
                                  <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">
                                      Fulfillment
                                  </p>
                                  <p class="text-sm text-slate-600 mt-1">
                                      {{ $productModel?->product_type === 'digital' ? 'Available for instant download.' : 'Ships within 2-4 business days.' }}
                                  </p>
                                  <p class="text-sm text-slate-600">
                                      {{ $productModel?->request_status == 1 ? 'Active product' : 'Not available' }}
                                  </p>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
            <div class="border-t border-slate-200 pt-16">
                <div class="flex items-center justify-between gap-4 mb-8">
                    <h2 class="text-2xl font-bold text-slate-900">You Might Also Like</h2>
                    <div class="flex items-center gap-2">
                        <button type="button"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-900/10 bg-gradient-to-br from-slate-900 to-slate-700 text-white shadow-md transition hover:shadow-lg hover:-translate-y-0.5"
                            data-related-prev aria-label="Scroll previous">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                class="h-5 w-5" aria-hidden="true">
                                <path d="M15 6 9 12l6 6" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </button>
                        <button type="button"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-900/10 bg-gradient-to-br from-slate-900 to-slate-700 text-white shadow-md transition hover:shadow-lg hover:-translate-y-0.5"
                            data-related-next aria-label="Scroll next">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                class="h-5 w-5" aria-hidden="true">
                                <path d="m9 6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="flex gap-6 overflow-x-auto scroll-smooth snap-x snap-mandatory pb-2 touch-pan-x [-webkit-overflow-scrolling:touch] [&::-webkit-scrollbar]:hidden rounded-2xl border border-slate-200 bg-[linear-gradient(135deg,#f8fafc_0%,#eef2ff_100%)]"
                    data-related-slider>
                    @foreach ([
        [
            'name' => 'Premium Leather Seat Covers',
            'price' => 189.99,
            'image' => 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=800&q=80',
            'category' => 'Interior',
            'badge' => 'Best Seller',
        ],
        [
            'name' => 'Ergonomic Steering Wheel Cover',
            'price' => 19.99,
            'image' => 'https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?w=800&q=80',
            'category' => 'Interior',
            'badge' => null,
        ],
        [
            'name' => 'MagSafe Dashboard Mount',
            'price' => 29.99,
            'image' => 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?w=800&q=80',
            'category' => 'Electronics',
            'badge' => 'Best Seller',
        ],
        [
            'name' => 'Smart Trunk Organizer',
            'price' => 34.99,
            'image' => 'https://images.unsplash.com/photo-1581235720704-06d3acfcb36f?w=800&q=80',
            'category' => 'Storage',
            'badge' => null,
        ],
        [
            'name' => 'All-Weather Floor Mats Pro',
            'price' => 49.99,
            'image' => 'https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?w=800&q=80',
            'category' => 'Interior',
            'badge' => null,
        ],
        [
            'name' => 'RGB Ambient Lighting Kit',
            'price' => 39.99,
            'image' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=800&q=80',
            'category' => 'Electronics',
            'badge' => 'Best Seller',
        ],
        [
            'name' => 'Ceramic Coating Spray',
            'price' => 24.99,
            'image' => 'https://images.unsplash.com/photo-1601362840469-51e4d8d58785?w=800&q=80',
            'category' => 'Car Care',
            'badge' => null,
        ],
        [
            'name' => 'Digital Tire Pressure Gauge',
            'price' => 15.99,
            'image' => 'https://images.unsplash.com/photo-1595167440058-20412e87c53d?w=800&q=80',
            'category' => 'Tools',
            'badge' => null,
        ],
    ] as $related)
                        <article class="slide snap-start shrink-0 w-[220px] sm:w-[240px] md:w-[260px]">
                            <div
                                class="group rounded-2xl border border-zinc-200 bg-white shadow-sm hover:shadow-md transition-shadow overflow-hidden">
                                <div class="relative aspect-[4/3] bg-zinc-100 overflow-hidden">
                                    <img class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                        src="{{ $related['image'] }}" alt="{{ $related['name'] }}"
                                        draggable="false" />
                                    <div class="absolute left-3 top-3">
                                        @if (!empty($related['badge']))
                                            <span
                                                class="rounded-full bg-white/90 px-2.5 py-1 text-[11px] font-semibold text-zinc-800 shadow-sm ring-1 ring-black/5">{{ $related['badge'] }}</span>
                                        @else
                                            <span
                                                class="rounded-full bg-white/90 px-2.5 py-1 text-[11px] font-semibold text-zinc-800 shadow-sm ring-1 ring-black/5">{{ $related['category'] }}</span>
                                        @endif
                                    </div>
                                    <button
                                        class="absolute right-3 top-3 grid h-9 w-9 place-items-center rounded-full bg-white/95 text-zinc-900 shadow-sm ring-1 ring-black/5 hover:bg-white"
                                        type="button" aria-label="Add to cart" data-add-to-cart>
                                        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="currentColor"
                                            aria-hidden="true">
                                            <path
                                                d="M7 4H5L4 6v2h2l3.6 7.59-1.35 2.44A2 2 0 0 0 10 22h10v-2H10l1.1-2h7.45a2 2 0 0 0 1.75-1.03L23 8H7.42L7 7H4V5h2l1-2ZM10 20a1 1 0 1 1-2 0 1 1 0 0 1 2 0Zm10 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0Z" />
                                        </svg>
                                    </button>
                                </div>
                                <div class="p-4">
                                    <div class="text-xs text-zinc-500">{{ $related['category'] }}</div>
                                    <h3 class="mt-1 text-sm font-bold text-zinc-900 line-clamp-2">
                                        {{ $related['name'] }}
                                    </h3>
                                    <div class="mt-3 flex items-center justify-between">
                                        <div class="flex items-baseline gap-2">
                                            <span class="text-base font-extrabold text-zinc-900"><x-currency
                                                    :amount="number_format($related['price'], 2)" /></span>
                                        </div>
                                        <button
                                            class="rounded-full bg-zinc-900 px-3.5 py-2 text-xs font-bold text-white hover:bg-zinc-800 active:scale-[0.98]"
                                            type="button" data-add-to-cart>
                                            Add
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

</x-layouts.app>
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggle = document.getElementById('reviewToggle');
            const form = document.getElementById('reviewForm');
            if (!toggle || !form) return;
            toggle.addEventListener('click', () => {
                form.classList.toggle('hidden');
            });
        });
    </script>
@endpush
@push('scripts')
    <script>
        (function initProductDetail() {
            const run = () => {
                const mainImage = document.getElementById('pd-main-image');
                if (!mainImage || mainImage.dataset.initialized === 'true') return;
                mainImage.dataset.initialized = 'true';

                // Slider
                const thumbs = Array.from(document.querySelectorAll('[data-thumb]'));
                let current = 0;
                const show = (idx) => {
                    if (!thumbs.length) return;
                    current = (idx + thumbs.length) % thumbs.length;
                    const img = thumbs[current].querySelector('img').src;
                    mainImage.src = img;
                    thumbs.forEach((t, i) => t.classList.toggle('border-blue-600', i === current));
                    thumbs.forEach((t, i) => t.classList.toggle('border-transparent', i !== current));
                };
                thumbs.forEach((btn, idx) => btn.addEventListener('click', () => show(idx)));
                document.querySelector('[data-slider-prev]')?.addEventListener('click', () => show(current - 1));
                document.querySelector('[data-slider-next]')?.addEventListener('click', () => show(current + 1));

                // Tabs
                const tabsRoot = document.querySelector('[data-tabs]');
                if (tabsRoot && tabsRoot.dataset.initialized !== 'true') {
                    tabsRoot.dataset.initialized = 'true';
                    const tabButtons = tabsRoot.querySelectorAll('[role="tab"]');
                    const tabPanels = tabsRoot.querySelectorAll('[role="tabpanel"]');
                    if (tabButtons.length && tabPanels.length) {
                        const setActiveTab = (targetId, trigger) => {
                            if (!targetId) return;
                            tabButtons.forEach((b) => {
                                const isActive = b === trigger;
                                b.setAttribute('aria-selected', isActive ? 'true' : 'false');
                                b.setAttribute('data-state', isActive ? 'active' : 'inactive');
                                b.setAttribute('tabindex', isActive ? '0' : '-1');
                            });
                            tabPanels.forEach((panel) => {
                                const isActive = panel.id === targetId;
                                panel.setAttribute('data-state', isActive ? 'active' : 'inactive');
                                panel.toggleAttribute('hidden', !isActive);
                            });
                        };

                        tabButtons.forEach((btn) => {
                            btn.addEventListener('click', () => {
                                setActiveTab(btn.getAttribute('aria-controls'), btn);
                            });
                        });

                        const initialTab = tabButtons[0];
                        if (initialTab) {
                            setActiveTab(initialTab.getAttribute('aria-controls'), initialTab);
                        }
                    }
                }

                // Quantity controls
                const quantityInput = document.querySelector('[data-quantity-input]');
                const quantityControls = document.querySelectorAll('[data-quantity-control]');
                if (quantityInput && quantityControls.length) {
                    const minQty = parseInt(quantityInput.getAttribute('min'), 10) || 1;
                    const maxAttr = parseInt(quantityInput.getAttribute('max'), 10);
                    const maxQty = Number.isFinite(maxAttr) && maxAttr > 0 ? maxAttr : Infinity;
                    quantityControls.forEach((control) => {
                        control.addEventListener('click', () => {
                            const direction = control.dataset.quantityControl === 'increment' ? 1 : -1;
                            const current = parseInt(quantityInput.value, 10) || minQty;
                            const next = Math.max(minQty, Math.min(maxQty, current + direction));
                            quantityInput.value = next;
                        });
                    });
                }

                const slider = document.querySelector('[data-related-slider]');
                const prevBtn = document.querySelector('[data-related-prev]');
                const nextBtn = document.querySelector('[data-related-next]');
                if (slider && prevBtn && nextBtn) {
                    const scrollByCard = (direction) => {
                        const card = slider.querySelector(':scope > div');
                        const amount = card ? card.getBoundingClientRect().width + 24 : 320;
                        slider.scrollBy({
                            left: direction * amount,
                            behavior: 'smooth'
                        });
                    };
                    prevBtn.addEventListener('click', () => scrollByCard(-1));
                    nextBtn.addEventListener('click', () => scrollByCard(1));
                }

                if (slider) {
                    let isDown = false;
                    let startX = 0;
                    let scrollLeft = 0;
                    let moved = false;

                    slider.addEventListener('pointerdown', (event) => {
                        if (event.pointerType === 'mouse' && event.button !== 0) return;
                        isDown = true;
                        moved = false;
                        startX = event.clientX;
                        scrollLeft = slider.scrollLeft;
                        slider.setPointerCapture(event.pointerId);
                    });

                    slider.addEventListener('pointermove', (event) => {
                        if (!isDown) return;
                        const dx = event.clientX - startX;
                        if (Math.abs(dx) > 5) moved = true;
                        slider.scrollLeft = scrollLeft - dx;
                    });

                    const endDrag = (event) => {
                        if (!isDown) return;
                        isDown = false;
                        slider.releasePointerCapture(event.pointerId);
                        if (moved) {
                            event.preventDefault();
                        }
                    };

                    slider.addEventListener('pointerup', endDrag);
                    slider.addEventListener('pointercancel', endDrag);
                }
            };

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', run);
            } else {
                run();
            }

            window.addEventListener('livewire:navigated', run);
        })();
    </script>
@endpush
@push('scripts')
    <script src="{{ theme_asset(path: 'public/assets/front-end/js/product-details.js') }}"></script>
@endpush
