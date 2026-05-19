@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<div class="flex flex-col w-[350px] bg-spotify-black p-2 gap-2 max-lg:hidden">
    <!-- Home and Search -->
    <div class="bg-spotify-card rounded-lg p-4 flex flex-col gap-4">
        <a
            href="{{ route('shop.home.index') }}"
            class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors"
        >
            <span class="icon-heart-fill text-2xl"></span>
            <span class="font-bold">@lang('shop::app.customers.account.home')</span>
        </a>

        <a
            href="{{ route('shop.search.index') }}"
            class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors"
        >
            <span class="icon-search text-2xl"></span>
            <span class="font-bold">@lang('shop::app.components.layouts.header.desktop.bottom.search')</span>
        </a>
    </div>

    <!-- Library / Categories -->
    <div class="flex-1 bg-spotify-card rounded-lg p-4 flex flex-col gap-4 overflow-hidden">
        <div class="flex items-center justify-between text-spotify-text-gray">
            <div class="flex items-center gap-2 hover:text-white transition-colors cursor-pointer">
                <span class="icon-listing text-2xl"></span>
                <span class="font-bold">@lang('shop::app.components.layouts.header.desktop.bottom.categories')</span>
            </div>
            <span class="icon-plus text-xl hover:text-white cursor-pointer transition-colors"></span>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll">
            <div class="grid gap-2">
                @foreach ($categories as $category)
                    <a
                        href="{{ $category->url }}"
                        class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-colors group"
                    >
                        <div class="w-12 h-12 bg-spotify-surface rounded shadow-lg overflow-hidden flex-shrink-0">
                            @if ($category->image_url)
                                <img
                                    src="{{ $category->image_url }}"
                                    alt="{{ $category->name }}"
                                    class="w-full h-full object-cover"
                                >
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-spotify-green to-spotify-black">
                                    <span class="icon-product text-xl text-white/50"></span>
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-col overflow-hidden">
                            <span class="text-white font-medium truncate">{{ $category->name }}</span>
                            <span class="text-spotify-text-gray text-sm truncate">@lang('shop::app.components.products.card.category')</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
