@inject('categoryRepository', 'Webkul\Category\Repositories\CategoryRepository')

@php
    $categories = $categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<aside class="w-72 flex flex-col gap-2 h-full max-lg:hidden">
    <!-- Home/Search Navigation -->
    <div class="bg-spotify-surface rounded-lg p-4 flex flex-col gap-4">
        <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors group">
            <span class="icon-heart-fill text-2xl group-hover:scale-110 transition-transform"></span>
            <span class="font-bold">@lang('shop::app.customers.account.home')</span>
        </a>

        <a href="{{ route('shop.search.index') }}" class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors group">
            <span class="icon-search text-2xl group-hover:scale-110 transition-transform"></span>
            <span class="font-bold">@lang('shop::app.components.layouts.header.desktop.bottom.search')</span>
        </a>
    </div>

    <!-- Category Tree / Library -->
    <div class="bg-spotify-surface rounded-lg flex-1 flex flex-col overflow-hidden">
        <div class="p-4 flex items-center justify-between shadow-lg z-10">
            <div class="flex items-center gap-2 text-spotify-text-gray">
                <span class="icon-listing text-2xl"></span>
                <span class="font-bold">@lang('shop::app.components.layouts.header.desktop.bottom.categories')</span>
            </div>
            <button class="text-spotify-text-gray hover:text-white hover:bg-spotify-hover p-1 rounded-full transition-colors">
                <span class="icon-plus text-xl"></span>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-2 spotify-scroll">
            <div class="flex flex-col gap-1">
                @foreach ($categories as $category)
                    <div class="group">
                        <a href="{{ $category->url }}" class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-colors">
                            <div class="w-12 h-12 bg-spotify-card rounded flex-shrink-0 overflow-hidden shadow-md">
                                @if ($category->image_url)
                                    <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-spotify-hover to-spotify-black">
                                        <span class="icon-product text-xl text-spotify-text-gray"></span>
                                    </div>
                                @endif
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="text-white font-medium truncate">{{ $category->name }}</span>
                                <span class="text-spotify-text-gray text-xs truncate">Category</span>
                            </div>
                        </a>

                        @if ($category->children->count())
                            <div class="ml-4 mt-1 flex flex-col gap-1 hidden group-hover:block">
                                @foreach ($category->children->slice(0, 3) as $child)
                                    <a href="{{ $child->url }}" class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-colors text-sm text-spotify-text-gray hover:text-white">
                                        <span class="truncate">{{ $child->name }}</span>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</aside>
