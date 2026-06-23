@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<aside {{ $attributes->merge(['class' => 'flex-col w-[350px] gap-2']) }}>
    <!-- Home/Search -->
    <div class="bg-spotify-surface rounded-lg p-3 flex flex-col gap-4">
        <a
            href="{{ route('shop.home.index') }}"
            class="flex items-center gap-5 px-3 py-2 text-spotify-text-gray hover:text-white transition-colors font-bold"
        >
            <span class="icon-heart-fill text-2xl"></span>
            @lang('shop::app.customers.account.home')
        </a>

        <a
            href="{{ route('shop.search.index') }}"
            class="flex items-center gap-5 px-3 py-2 text-spotify-text-gray hover:text-white transition-colors font-bold"
        >
            <span class="icon-search text-2xl"></span>
            @lang('shop::app.components.layouts.header.desktop.bottom.search')
        </a>
    </div>

    <!-- Library -->
    <div class="bg-spotify-surface rounded-lg flex-1 flex flex-col overflow-hidden">
        <div class="p-3 shadow-md">
            <div class="flex items-center gap-3 px-3 py-2 text-spotify-text-gray font-bold">
                <span class="icon-listing text-2xl"></span>
                @lang('shop::app.components.layouts.footer.footer-content')
            </div>
        </div>

        <div class="flex-1 overflow-y-auto p-2 spotify-scroll">
            @foreach ($categories as $category)
                <a
                    href="{{ route('shop.product_or_category.index', $category->slug) }}"
                    class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-colors group"
                >
                    <div class="w-12 h-12 bg-spotify-card rounded flex items-center justify-center shrink-0">
                        @if ($category->logo_url)
                            <img src="{{ $category->logo_url }}" class="w-full h-full object-cover rounded" alt="{{ $category->name }}">
                        @else
                            <span class="icon-product text-2xl text-spotify-text-gray group-hover:text-white"></span>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <p class="text-white font-medium truncate">{{ $category->name }}</p>
                        <p class="text-spotify-text-gray text-sm">Category</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</aside>
