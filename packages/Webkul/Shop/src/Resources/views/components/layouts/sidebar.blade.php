<div class="flex flex-col w-[350px] gap-2 max-lg:hidden">
    <!-- Home/Search Navigation -->
    <div class="bg-spotify-surface rounded-lg p-3">
        <ul class="flex flex-col gap-y-4 px-3 py-2">
            <li>
                <a href="{{ route('shop.home.index') }}" class="flex items-center gap-x-4 text-spotify-text-gray hover:text-white transition-colors duration-200 font-bold group">
                    <span class="icon-hamburger text-2xl group-hover:scale-105 transition-transform"></span>
                    <span>Home</span>
                </a>
            </li>
            <li>
                <a href="{{ route('shop.search.index') }}" class="flex items-center gap-x-4 text-spotify-text-gray hover:text-white transition-colors duration-200 font-bold group">
                    <span class="icon-search text-2xl group-hover:scale-105 transition-transform"></span>
                    <span>Search</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Your Library / Categories -->
    <div class="flex-1 bg-spotify-surface rounded-lg p-2 flex flex-col overflow-hidden">
        <div class="flex items-center justify-between px-4 py-3">
            <button class="flex items-center gap-x-3 text-spotify-text-gray hover:text-white transition-colors duration-200 font-bold group">
                <span class="icon-listing text-2xl group-hover:scale-105 transition-transform"></span>
                <span>Your Library</span>
            </button>
            <button class="text-spotify-text-gray hover:text-white transition-colors duration-200 p-1 hover:bg-spotify-hover rounded-full">
                <span class="icon-plus text-xl"></span>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto spotify-scroll px-2">
            @php
                $categories = app('Webkul\Category\Repositories\CategoryRepository')->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
            @endphp

            <div class="flex flex-col gap-1">
                @foreach ($categories as $category)
                    <a
                        href="{{ route('shop.product_or_category.index', $category->url_path) }}"
                        class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover transition-colors group"
                    >
                        <div class="w-12 h-12 bg-spotify-card rounded overflow-hidden flex-shrink-0">
                            @if ($category->image_url)
                                <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-700 to-purple-900 text-white font-bold">
                                    {{ substr($category->name, 0, 1) }}
                                </div>
                            @endif
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="text-white font-medium truncate">{{ $category->name }}</span>
                            <span class="text-spotify-text-gray text-sm truncate">Category</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
