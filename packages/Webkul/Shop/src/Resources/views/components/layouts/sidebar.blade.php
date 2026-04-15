<aside class="w-64 bg-spotify-black h-screen sticky top-0 flex flex-col p-4 gap-y-4">
    <div class="bg-spotify-surface rounded-lg p-4 flex flex-col gap-y-4">
        <a href="{{ route('shop.home.index') }}" class="flex items-center gap-x-4 text-white hover:text-white transition-all">
            <span class="icon-hamburger text-2xl"></span>
            <span class="font-bold">Home</span>
        </a>
        <a href="{{ route('shop.search.index') }}" class="flex items-center gap-x-4 hover:text-white transition-all">
            <span class="icon-search text-2xl"></span>
            <span class="font-bold">Search</span>
        </a>
    </div>

    <div class="bg-spotify-surface rounded-lg p-4 flex-1 flex flex-col gap-y-4 overflow-hidden">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-x-4">
                <span class="icon-listing text-2xl"></span>
                <span class="font-bold">Your Library</span>
            </div>
            <span class="icon-plus text-xl cursor-pointer hover:bg-spotify-hover p-1 rounded-full transition-all"></span>
        </div>

        <div class="flex-1 overflow-y-auto journal-scroll">
            <div class="flex flex-col gap-y-2">
                @foreach (core()->getCategoryTree() as $category)
                    <a href="{{ route('shop.product_or_category.index', $category->slug) }}" class="flex items-center gap-x-3 p-2 rounded-md hover:bg-spotify-hover transition-all">
                        <div class="w-12 h-12 bg-spotify-card rounded-md flex items-center justify-center overflow-hidden">
                            @if ($category->image_url)
                                <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                            @else
                                <span class="icon-product text-xl"></span>
                            @endif
                        </div>
                        <div class="flex flex-col">
                            <span class="text-white font-medium">{{ $category->name }}</span>
                            <span class="text-xs">Category</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</aside>
