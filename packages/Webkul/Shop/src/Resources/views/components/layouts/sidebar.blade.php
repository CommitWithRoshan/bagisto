@php
    $categories = app('Webkul\Category\Repositories\CategoryRepository')->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<div class="flex flex-col w-[350px] gap-2 shrink-0 hidden md:flex">
    <!-- Home/Search Navigation -->
    <div class="bg-spotify-surface rounded-lg p-3">
        <ul class="flex flex-col gap-4">
            <li>
                <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 px-3 py-1 text-spotify-text-gray hover:text-white transition-colors font-bold">
                    <span class="icon-hamburger text-2xl"></span>
                    Home
                </a>
            </li>
            <li>
                <a href="#" class="flex items-center gap-4 px-3 py-1 text-spotify-text-gray hover:text-white transition-colors font-bold">
                    <span class="icon-search text-2xl"></span>
                    Search
                </a>
            </li>
        </ul>
    </div>

    <!-- Library/Categories -->
    <div class="flex-1 bg-spotify-surface rounded-lg p-3 overflow-hidden flex flex-col">
        <div class="flex items-center justify-between px-3 py-2 mb-4">
            <div class="flex items-center gap-3 text-spotify-text-gray hover:text-white transition-colors font-bold cursor-pointer">
                <span class="icon-listing text-2xl"></span>
                Your Categories
            </div>
            <button class="text-spotify-text-gray hover:text-white hover:bg-spotify-hover p-1 rounded-full transition-all">
                <span class="icon-plus text-xl"></span>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll pr-2">
            @foreach ($categories as $category)
                <a href="{{ $category->url }}" class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-colors group">
                    <div class="w-12 h-12 bg-spotify-card rounded overflow-hidden flex-shrink-0">
                        @if ($category->logo_url)
                            <img src="{{ $category->logo_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-spotify-hover text-spotify-text-gray">
                                <span class="icon-product text-xl"></span>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-white font-medium truncate">{{ $category->name }}</div>
                        <div class="text-spotify-text-gray text-sm truncate">Category</div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>
