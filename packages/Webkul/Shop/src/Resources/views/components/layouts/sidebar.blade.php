@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<div {{ $attributes->merge(['class' => 'w-64 flex flex-col gap-2 h-full']) }}>
    <!-- Home/Search section -->
    <div class="bg-spotify-surface rounded-lg p-4 flex flex-col gap-4">
        <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors font-bold">
            <span class="icon-heart-fill text-2xl"></span>
            <span>@lang('shop::app.customers.account.home')</span>
        </a>

        <a href="{{ route('shop.search.index') }}" class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors font-bold">
            <span class="icon-search text-2xl"></span>
            <span>@lang('shop::app.components.layouts.header.desktop.bottom.search')</span>
        </a>
    </div>

    <!-- Library/Categories section -->
    <div class="bg-spotify-surface rounded-lg flex-1 overflow-hidden flex flex-col">
        <div class="p-4 flex items-center justify-between shadow-md">
            <div class="flex items-center gap-4 text-spotify-text-gray font-bold">
                <span class="icon-listing text-2xl"></span>
                <span>Your Library</span>
            </div>
            <button class="text-spotify-text-gray hover:text-white hover:bg-spotify-hover p-1 rounded-full transition-all">
                <span class="icon-plus text-xl"></span>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-2 spotify-scroll">
            <div class="flex flex-col gap-1">
                @foreach ($categories as $category)
                    <a href="{{ $category->url }}" class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-colors group">
                        <div class="w-12 h-12 bg-spotify-card rounded-md flex items-center justify-center overflow-hidden">
                            @if ($category->logo_url)
                                <img src="{{ $category->logo_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                            @else
                                <span class="icon-product text-2xl text-spotify-text-gray"></span>
                            @endif
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="text-white font-medium truncate">{{ $category->name }}</span>
                            <span class="text-spotify-text-gray text-xs">Category</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
