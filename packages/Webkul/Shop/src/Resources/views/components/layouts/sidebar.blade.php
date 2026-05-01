@php
    $categories = app('Webkul\Category\Repositories\CategoryRepository')->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
@endphp

<aside class="w-72 flex flex-col gap-2 max-md:hidden">
    <!-- Home/Search Navigation -->
    <nav class="bg-spotify-surface rounded-lg p-3 flex flex-col gap-4">
        <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 px-3 py-2 text-spotify-text-gray hover:text-white transition-colors">
            <span class="icon-product text-2xl"></span>
            <span class="font-bold">Home</span>
        </a>

        <div class="flex items-center gap-4 px-3 py-2 text-spotify-text-gray hover:text-white transition-colors cursor-pointer group">
            <span class="icon-search text-2xl"></span>
            <span class="font-bold">Search</span>
        </div>
    </nav>

    <!-- Library / Categories -->
    <nav class="flex-1 bg-spotify-surface rounded-lg flex flex-col min-h-0">
        <div class="p-3 shadow-md">
            <div class="flex items-center justify-between px-3 py-2 text-spotify-text-gray">
                <div class="flex items-center gap-4">
                    <span class="icon-listing text-2xl"></span>
                    <span class="font-bold">Your Library</span>
                </div>
                <button class="hover:bg-spotify-hover rounded-full p-1 transition-colors">
                    <span class="icon-plus text-xl"></span>
                </button>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto p-2 spotify-scroll">
            <div class="flex flex-col gap-1">
                @foreach ($categories as $category)
                    <a
                        href="{{ route('shop.product_or_category.index', $category->url_path) }}"
                        class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-colors group"
                    >
                        <div class="w-12 h-12 rounded bg-spotify-card flex items-center justify-center overflow-hidden shrink-0">
                            @if ($category->logo_url)
                                <img src="{{ $category->logo_url }}" class="w-full h-full object-cover" alt="{{ $category->name }}">
                            @else
                                <span class="icon-product text-2xl text-spotify-text-gray"></span>
                            @endif
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="text-white font-medium truncate">{{ $category->name }}</span>
                            <span class="text-spotify-text-gray text-sm">Category</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </nav>
</aside>
