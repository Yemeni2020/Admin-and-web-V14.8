@if ($category->childes->count() > 0)
    @foreach ($category->childes as $categoryChild)
        <div class="col-md-3 mt-4">
            <a href="{{ route('products', ['category_id' => $categoryChild['id'], 'data_from' => 'category', 'page' => 1]) }}"
                class="text-sm font-semibold text-slate-900 hover:text-blue-600">
                {{ $categoryChild['name'] }}
            </a>
            <ul class="mt-2 space-y-1 text-sm text-slate-600">
                @foreach ($categoryChild->childes as $child)
                    <li>
                        <a href="{{ route('products', ['category_id' => $child['id'], 'data_from' => 'category', 'page' => 1]) }}"
                            class="hover:text-blue-600">
                            {{ $child['name'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach
@else
    <div class="col-md-12 text-center mt-5">
        <a href="{{ route('products', ['category_id' => $category['id'], 'data_from' => 'category', 'page' => 1]) }}"
            class="inline-flex items-center justify-center rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
            {{ translate('view_Products') }}
        </a>
    </div>
@endif
