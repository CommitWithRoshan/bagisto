<div class="flex flex-col gap-2 p-2 w-[350px] bg-spotify-black h-full overflow-hidden">
    <!-- Home and Search -->
    <div class="bg-spotify-surface rounded-lg p-3">
        <ul class="flex flex-col gap-4">
            <li>
                <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors px-3 py-1 font-bold group">
                    <span class="icon-grid-view text-2xl group-hover:scale-105 transition-transform"></span>
                    <span>Home</span>
                </a>
            </li>
            <li>
                <a href="#" class="flex items-center gap-4 text-spotify-text-gray hover:text-white transition-colors px-3 py-1 font-bold group">
                    <span class="icon-search text-2xl group-hover:scale-105 transition-transform"></span>
                    <span>Search</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Library / Categories -->
    <div class="bg-spotify-surface rounded-lg flex-1 flex flex-col overflow-hidden">
        <div class="p-3 shadow-md">
            <div class="flex items-center justify-between px-3 py-1">
                <div class="flex items-center gap-3 text-spotify-text-gray hover:text-white transition-colors cursor-pointer group">
                    <span class="icon-listing text-2xl"></span>
                    <span class="font-bold">Your Library</span>
                </div>
                <div class="text-spotify-text-gray hover:text-white transition-colors cursor-pointer p-1 hover:bg-white/10 rounded-full">
                    <span class="icon-plus text-xl"></span>
                </div>
            </div>
        </div>

        <!-- Category List -->
        <div class="flex-1 overflow-y-auto spotify-scroll px-2 py-2">
            @php
                $categories = app('Webkul\Category\Repositories\CategoryRepository')->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);
            @endphp

            @foreach ($categories as $category)
                <a href="{{ $category->url }}" class="flex items-center gap-3 p-2 hover:bg-spotify-hover rounded-md transition-colors group">
                    <div class="w-12 h-12 bg-spotify-card rounded overflow-hidden flex-shrink-0">
                        @if ($category->image_url)
                            <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-spotify-green/20 text-spotify-green">
                                <span class="icon-product text-2xl"></span>
                            </div>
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
