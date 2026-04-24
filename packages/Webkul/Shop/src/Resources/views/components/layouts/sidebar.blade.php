<div class="flex flex-col gap-2 w-[280px] shrink-0 h-full overflow-hidden">
    <!-- Top Nav -->
    <div class="bg-spotify-surface rounded-lg p-4 flex flex-col gap-y-4">
        <a
            href="{{ route('shop.home.index') }}"
            class="flex items-center gap-x-4 px-3 py-2 text-spotify-text-gray hover:text-white transition-all font-bold"
        >
            <span class="icon-listing text-2xl"></span>
            Home
        </a>

        <a
            href="{{ route('shop.search.index') }}"
            class="flex items-center gap-x-4 px-3 py-2 text-spotify-text-gray hover:text-white transition-all font-bold"
        >
            <span class="icon-search text-2xl"></span>
            Search
        </a>
    </div>

    <!-- Library Section -->
    <div class="flex-1 bg-spotify-surface rounded-lg p-2 flex flex-col overflow-hidden">
        <div class="px-4 py-3 flex items-center justify-between text-spotify-text-gray">
            <div class="flex items-center gap-x-2 font-bold hover:text-white transition-all cursor-pointer">
                <span class="icon-cart text-2xl"></span>
                Your Library
            </div>

            <span class="icon-plus text-xl hover:text-white transition-all cursor-pointer"></span>
        </div>

        <!-- Categories List -->
        <div class="flex-1 overflow-y-auto spotify-scroll px-2">
            @php
                $categories = app('Webkul\Category\Repositories\CategoryRepository')->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
            @endphp

            @foreach ($categories as $category)
                <a
                    href="{{ $category->url }}"
                    class="flex items-center gap-x-3 p-2 rounded-md hover:bg-spotify-hover transition-all group"
                >
                    <div class="w-12 h-12 bg-spotify-card rounded-md flex items-center justify-center shrink-0">
                        @if ($category->image_url)
                            <img
                                src="{{ $category->image_url }}"
                                alt="{{ $category->name }}"
                                class="w-full h-full object-cover rounded-md"
                            >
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
</div>
