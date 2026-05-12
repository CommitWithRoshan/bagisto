@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<div class="w-[280px] flex flex-col gap-2 max-lg:hidden">
    <!-- Top Navigation -->
    <div class="bg-spotify-surface rounded-lg p-3">
        <ul class="grid gap-2">
            <li>
                <a
                    href="{{ route('shop.home.index') }}"
                    class="flex items-center gap-4 px-3 py-2 text-spotify-text-gray hover:text-white transition-all font-bold"
                >
                    <span class="icon-heart-fill text-2xl"></span>
                    @lang('shop::app.customers.account.home')
                </a>
            </li>

            <li>
                <a
                    href="{{ route('shop.search.index') }}"
                    class="flex items-center gap-4 px-3 py-2 text-spotify-text-gray hover:text-white transition-all font-bold"
                >
                    <span class="icon-search text-2xl"></span>
                    @lang('shop::app.components.layouts.header.desktop.bottom.search')
                </a>
            </li>
        </ul>
    </div>

    <!-- Library / Categories -->
    <div class="flex-1 bg-spotify-surface rounded-lg p-3 flex flex-col min-h-0">
        <div class="px-3 py-2 mb-2">
            <div class="flex items-center gap-4 text-spotify-text-gray font-bold">
                <span class="icon-listing text-2xl"></span>
                @lang('shop::app.components.layouts.header.desktop.bottom.categories')
            </div>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll">
            <div class="grid gap-1">
                @foreach ($categories as $category)
                    <a
                        href="{{ $category->url }}"
                        class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-all group"
                    >
                        <div class="w-12 h-12 bg-spotify-card rounded flex-shrink-0 overflow-hidden">
                            @if ($category->logo_url)
                                <img
                                    src="{{ $category->logo_url }}"
                                    alt="{{ $category->name }}"
                                    class="w-full h-full object-cover"
                                >
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-spotify-hover text-spotify-text-gray group-hover:text-white">
                                    <span class="icon-product text-xl"></span>
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-col min-w-0">
                            <span class="text-white font-medium truncate">
                                {{ $category->name }}
                            </span>
                            <span class="text-spotify-text-gray text-xs truncate">
                                Category
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
