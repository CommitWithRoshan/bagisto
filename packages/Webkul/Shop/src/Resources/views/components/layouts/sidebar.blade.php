<aside class="flex flex-col h-full bg-spotify-black p-2 gap-2 w-[350px]">
    <!-- Top Navigation Section -->
    <div class="bg-spotify-surface rounded-lg p-4 flex flex-col gap-4">
        <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 text-gray-400 hover:text-white transition-all font-bold">
            <span class="icon-hamburger text-2xl"></span>
            <span>{{ trans('shop::app.home.index.home') }}</span>
        </a>

        <a href="{{ route('shop.search.index') }}" class="flex items-center gap-4 text-gray-400 hover:text-white transition-all font-bold">
            <span class="icon-search text-2xl"></span>
            <span>{{ trans('shop::app.home.index.search') }}</span>
        </a>
    </div>

    <!-- Library Section -->
    <div class="bg-spotify-surface rounded-lg p-4 flex-1 flex flex-col gap-4 overflow-hidden">
        <div class="flex items-center justify-between text-gray-400">
            <div class="flex items-center gap-4 font-bold hover:text-white transition-all cursor-pointer">
                <span class="icon-listing text-2xl"></span>
                <span>Your Library</span>
            </div>
            <span class="icon-plus text-xl hover:text-white cursor-pointer"></span>
        </div>

        <div class="flex-1 overflow-y-auto journal-scroll pr-2">
            @php $categories = core()->getCurrentChannel()->root_category->children; @endphp

            <div class="flex flex-col gap-2">
                @foreach ($categories as $category)
                    <a href="{{ $category->url }}" class="flex items-center gap-3 p-2 rounded-md hover:bg-spotify-hover group transition-all">
                        <div class="w-12 h-12 bg-spotify-card rounded shadow-lg overflow-hidden flex-shrink-0">
                            @if ($category->image_url)
                                <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-spotify-green/20">
                                    <span class="icon-product text-spotify-green text-xl"></span>
                                </div>
                            @endif
                        </div>
                        <div class="flex flex-col overflow-hidden">
                            <span class="text-white font-medium truncate">{{ $category->name }}</span>
                            <span class="text-gray-400 text-sm">Category</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</aside>
