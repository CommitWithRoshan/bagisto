@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<aside class="w-64 flex flex-col gap-2 max-md:hidden">
    <!-- Home and Search Navigation -->
    <div class="bg-spotify-surface rounded-lg p-4 flex flex-col gap-4">
        <a
            href="{{ route('shop.home.index') }}"
            class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors duration-200 font-bold"
        >
            <span class="icon-heart-fill text-2xl"></span>
            @lang('shop::app.customers.account.home')
        </a>

        <a
            href="{{ route('shop.search.index') }}"
            class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors duration-200 font-bold"
        >
            <span class="icon-search text-2xl"></span>
            @lang('shop::app.components.layouts.header.desktop.bottom.search')
        </a>
    </div>

    <!-- Your Library / Categories -->
    <div class="bg-spotify-surface rounded-lg flex-1 flex flex-col overflow-hidden">
        <div class="p-4 shadow-md z-10">
            <div class="flex items-center gap-2 text-spotify-text-gray">
                <span class="icon-listing text-2xl"></span>
                <span class="font-bold">@lang('shop::app.components.layouts.header.desktop.bottom.categories')</span>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll p-2">
            <div class="flex flex-col gap-1">
                @foreach ($categories as $category)
                    <div class="group">
                        <a
                            href="{{ route('shop.product_or_category.index', $category->url_path) }}"
                            class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-colors duration-200 group"
                        >
                            <div class="w-12 h-12 bg-spotify-card rounded flex items-center justify-center overflow-hidden shrink-0">
                                @if ($category->logo_path)
                                    <img src="{{ Storage::url($category->logo_path) }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                                @else
                                    <span class="icon-product text-2xl text-spotify-text-gray"></span>
                                @endif
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="text-white font-medium truncate">{{ $category->name }}</span>
                                <span class="text-spotify-text-gray text-sm truncate">Category</span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</aside>
