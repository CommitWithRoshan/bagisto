@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<aside class="flex flex-col w-[300px] h-full bg-spotify-black p-2 gap-2 max-lg:hidden">
    <!-- Top Nav -->
    <div class="bg-spotify-surface rounded-lg p-4 flex flex-col gap-4">
        <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-heart-fill text-2xl"></span>
            <span class="font-bold">@lang('shop::app.customers.account.home')</span>
        </a>
        <a href="{{ route('shop.search.index') }}" class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-search text-2xl"></span>
            <span class="font-bold">@lang('shop::app.components.layouts.header.desktop.bottom.search')</span>
        </a>
    </div>

    <!-- Library / Categories -->
    <div class="flex-1 bg-spotify-surface rounded-lg p-4 flex flex-col gap-4 overflow-hidden">
        <div class="flex items-center justify-between text-spotify-text-gray">
            <div class="flex items-center gap-2 hover:text-white cursor-pointer transition-colors">
                <span class="icon-grid-view text-2xl"></span>
                <span class="font-bold">@lang('shop::app.components.layouts.header.desktop.bottom.categories')</span>
            </div>
            <span class="icon-plus text-xl hover:text-white cursor-pointer transition-colors"></span>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll">
            <ul class="flex flex-col gap-2">
                @foreach($categories as $category)
                    <li>
                        <a href="{{ $category->url }}" class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-colors group">
                            <div class="w-12 h-12 bg-spotify-card rounded overflow-hidden flex-shrink-0">
                                @if($category->category_icon_url)
                                    <img src="{{ $category->category_icon_url }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-zinc-800 text-spotify-text-gray">
                                        <span class="icon-product text-xl"></span>
                                    </div>
                                @endif
                            </div>
                            <div class="flex flex-col overflow-hidden">
                                <span class="text-white font-medium truncate">{{ $category->name }}</span>
                                <span class="text-spotify-text-gray text-sm truncate">@lang('shop::app.products.view.type.category')</span>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</aside>
