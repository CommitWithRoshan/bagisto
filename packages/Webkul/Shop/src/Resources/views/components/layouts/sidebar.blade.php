@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<aside {{ $attributes->merge(['class' => 'flex-col w-72 gap-2']) }}>
    <!-- Top Navigation -->
    <div class="bg-spotify-surface rounded-lg p-5 flex flex-col gap-4">
        <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 text-spotify-gray hover:text-white transition-colors group">
            <span class="icon-hamburger text-2xl group-hover:scale-110 transition-transform"></span>
            <span class="font-bold">@lang('shop::app.customers.account.home')</span>
        </a>

        <a href="{{ route('shop.search.index') }}" class="flex items-center gap-4 text-spotify-gray hover:text-white transition-colors group">
            <span class="icon-search text-2xl group-hover:scale-110 transition-transform"></span>
            <span class="font-bold">@lang('shop::app.components.layouts.header.desktop.bottom.search')</span>
        </a>
    </div>

    <!-- Category Library -->
    <div class="bg-spotify-surface rounded-lg flex-1 overflow-hidden flex flex-col">
        <div class="p-5 flex items-center justify-between shadow-lg z-10">
            <div class="flex items-center gap-4 text-spotify-gray hover:text-white transition-colors cursor-pointer">
                <span class="icon-listing text-2xl"></span>
                <span class="font-bold">@lang('shop::app.components.layouts.header.desktop.bottom.categories')</span>
            </div>
            <span class="icon-plus text-xl text-spotify-gray hover:text-white cursor-pointer hover:bg-spotify-hover p-1 rounded-full transition-colors"></span>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll px-2 pb-4">
            <div class="flex flex-col gap-1">
                @foreach ($categories as $category)
                    <a href="{{ $category->url }}" class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-colors group">
                        <div class="w-12 h-12 bg-spotify-card rounded overflow-hidden flex-shrink-0 shadow-md">
                            @if ($category->logo_url)
                                <img src="{{ $category->logo_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-spotify-gray bg-gradient-to-br from-spotify-hover to-spotify-card">
                                    <span class="icon-product text-xl"></span>
                                </div>
                            @endif
                        </div>
                        <div class="flex flex-col overflow-hidden">
                            <span class="text-white font-medium truncate">{{ $category->name }}</span>
                            <span class="text-spotify-gray text-xs truncate">@lang('shop::app.components.layouts.header.desktop.bottom.category')</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</aside>
