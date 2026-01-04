<x-layouts.app>
    <main class="bg-white">
        <section class="container mx-auto px-4 py-10">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Browse</p>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                        {{ $data['brand_name'] ?? 'Products' }}
                    </h1>
                    @if (!empty($data['data_from']))
                        <p class="mt-1 text-sm text-slate-600">
                            {{ ucfirst(str_replace('-', ' ', $data['data_from'])) }}
                        </p>
                    @endif
                </div>
                <a href="{{ route('products') }}"
                    class="text-sm font-semibold text-blue-600 hover:text-blue-700">All products</a>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @include('theme-views.product._ajax-products', ['products' => $products])
            </div>

            @if (method_exists($products, 'links'))
                <div class="mt-10">
                    {{ $products->links() }}
                </div>
            @endif
        </section>
    </main>
</x-layouts.app>
