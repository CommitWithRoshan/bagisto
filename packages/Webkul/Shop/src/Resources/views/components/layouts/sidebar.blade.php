@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<div class="flex flex-col gap-2 w-[350px] max-lg:w-[280px] max-md:hidden h-full">
    <!-- Home/Search Navigation -->
    <div class="bg-spotify-surface rounded-lg p-3">
        <ul class="grid gap-1">
            <li>
                <a
                    href="{{ route('shop.home.index') }}"
                    class="flex items-center gap-5 px-3 py-2 text-spotify-text-gray hover:text-white transition-all font-bold"
                >
                    <span class="icon-heart-fill text-2xl"></span>
                    @lang('shop::app.customers.account.home')
                </a>
            </li>

            <li>
                <a
                    href="{{ route('shop.search.index') }}"
                    class="flex items-center gap-5 px-3 py-2 text-spotify-text-gray hover:text-white transition-all font-bold"
                >
                    <span class="icon-search text-2xl"></span>
                    @lang('shop::app.components.layouts.header.desktop.bottom.search')
                </a>
            </li>
        </ul>
    </div>

    <!-- Library/Categories Section -->
    <div class="flex-1 bg-spotify-surface rounded-lg p-3 overflow-hidden flex flex-col">
        <div class="flex items-center justify-between px-3 py-2 mb-2">
            <div class="flex items-center gap-3 text-spotify-text-gray font-bold">
                <span class="icon-listing text-2xl"></span>
                @lang('shop::app.components.layouts.header.desktop.bottom.categories')
            </div>

            <span class="icon-plus text-xl text-spotify-text-gray hover:text-white cursor-pointer"></span>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll">
            <ul class="grid gap-1">
                @foreach ($categories as $category)
                    <li>
                        <a
                            href="{{ route('shop.product_or_category.index', $category->url_path) }}"
                            class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-all group"
                        >
                            <div class="w-12 h-12 bg-spotify-card rounded flex items-center justify-center overflow-hidden shrink-0">
                                @if ($category->logo_url)
                                    <img
                                        src="{{ $category->logo_url }}"
                                        alt="{{ $category->name }}"
                                        class="w-full h-full object-cover"
                                    >
                                @else
                                    <span class="icon-product text-2xl text-spotify-text-gray"></span>
                                @endif
                            </div>

                            <div class="flex flex-col overflow-hidden">
                                <span class="text-white font-medium truncate">{{ $category->name }}</span>
                                <span class="text-spotify-text-gray text-sm">@lang('shop::app.components.layouts.header.desktop.bottom.categories')</span>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
