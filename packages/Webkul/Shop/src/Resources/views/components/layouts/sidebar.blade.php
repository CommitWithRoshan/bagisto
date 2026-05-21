@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<div {{ $attributes->merge(['class' => 'flex-col w-72 gap-2']) }}>
    <!-- Home/Search Navigation -->
    <div class="bg-spotify-surface rounded-lg p-3 flex flex-col gap-4">
        <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 px-3 py-2 text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-heart-fill text-2xl"></span>
            <span class="font-bold">@lang('shop::app.customers.account.home')</span>
        </a>

        <a href="{{ route('shop.search.index') }}" class="flex items-center gap-4 px-3 py-2 text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-search text-2xl"></span>
            <span class="font-bold">@lang('shop::app.components.layouts.header.desktop.bottom.search')</span>
        </a>
    </div>

    <!-- Category Library -->
    <div class="bg-spotify-surface rounded-lg flex-1 flex flex-col min-h-0 overflow-hidden">
        <div class="p-3 shadow-md z-10">
            <div class="flex items-center gap-2 px-3 py-2 text-spotify-text-gray">
                <span class="icon-listing text-2xl"></span>
                <span class="font-bold">Your Library</span>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll p-2">
            <div class="flex flex-col gap-1">
                @foreach ($categories as $category)
                    <a href="{{ $category->url_path }}" class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-colors group">
                        <div class="w-12 h-12 bg-spotify-card rounded flex items-center justify-center flex-shrink-0">
                            @if ($category->logo_url)
                                <img src="{{ $category->logo_url }}" class="w-full h-full object-cover rounded" alt="{{ $category->name }}">
                            @else
                                <span class="icon-product text-2xl text-spotify-text-gray"></span>
                            @endif
                        </div>
                        <div class="flex flex-col overflow-hidden">
                            <span class="text-white font-medium truncate">{{ $category->name }}</span>
                            <span class="text-spotify-text-gray text-sm truncate">Category</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
