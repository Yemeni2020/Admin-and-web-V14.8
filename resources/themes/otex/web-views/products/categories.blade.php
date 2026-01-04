<x-layouts.app>
    <main class="bg-white">
        <section class="container mx-auto px-4 py-10">
            <div class="flex flex-col gap-2">
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                    {{ translate('category') }}
                </h1>
                <p class="text-sm text-slate-600">
                    {{ translate('Find_your_favourite_categories_and_products') }}
                </p>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($categories as $category)
                    <a href="{{ route('products', ['category_id' => $category['id'], 'data_from' => 'category', 'page' => 1]) }}"
                        class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition-shadow hover:shadow-md">
                        <div class="flex items-center gap-3">
                            <div class="h-14 w-14 shrink-0 overflow-hidden rounded-xl bg-slate-100">
                                <img src="{{ getStorageImages(path: $category->icon_full_url, type: 'category') }}"
                                    alt="{{ $category['name'] }}" class="h-full w-full object-cover" loading="lazy">
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-slate-900">{{ $category['name'] }}</div>
                                <div class="text-xs text-slate-500">{{ translate('view_Products') }}</div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    </main>
</x-layouts.app>
