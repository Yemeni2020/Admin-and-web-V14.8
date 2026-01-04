@forelse ($products as $product)
    @php
        $thumbnail = getStorageImages($product?->thumbnail_full_url, 'product');
        $unitPrice = (float) $product->unit_price;
        $discount = getProductDiscount(product: $product, price: $unitPrice);
        $price = max($unitPrice - $discount, 0);
        $slug = $product->slug ?: $product->id;
    @endphp
    <article class="group">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition-shadow hover:shadow-md">
            <div class="relative aspect-[4/3] overflow-hidden rounded-xl bg-slate-100">
                <a href="{{ route('product', $slug) }}" class="block h-full w-full">
                    <img src="{{ $thumbnail }}" alt="{{ $product->name }}"
                        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                        loading="lazy" />
                </a>
                @if ($discount > 0)
                    <span
                        class="absolute left-3 top-3 rounded-full bg-slate-900/90 px-2 py-1 text-[10px] font-semibold text-white">
                        Sale
                    </span>
                @endif
            </div>

            <div class="mt-4">
                @if (!empty($product->category?->name))
                    <div class="text-xs text-slate-500">{{ $product->category?->name }}</div>
                @endif
                <h3 class="mt-1 text-sm font-bold text-slate-900">
                    <a href="{{ route('product', $slug) }}" class="hover:text-blue-600">
                        {{ $product->name }}
                    </a>
                </h3>

                <div class="mt-3 flex items-center justify-between">
                    <div class="flex items-baseline gap-2">
                        <span class="text-base font-extrabold text-slate-900">{{ webCurrencyConverter(amount: $price) }}</span>
                        @if ($discount > 0)
                            <span class="text-xs text-slate-400 line-through">{{ webCurrencyConverter(amount: $unitPrice) }}</span>
                        @endif
                    </div>
                    <a href="{{ route('product', $slug) }}"
                        class="rounded-full bg-slate-900 px-3.5 py-2 text-xs font-bold text-white hover:bg-slate-800">
                        View
                    </a>
                </div>
            </div>
        </div>
    </article>
@empty
    <div
        class="col-span-full rounded-2xl border border-dashed border-slate-200 p-8 text-center text-sm text-slate-500">
        No products found.
    </div>
@endforelse
