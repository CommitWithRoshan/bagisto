<x-shop::layouts.spotify>
    <x-slot:title>
        Spotify Store | Home
    </x-slot>

    <div class="p-6">
        <h1 class="text-3xl font-bold mb-6">Good afternoon</h1>

        <!-- Top Categories/Quick Links -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
            @foreach($categories->slice(0, 6) as $category)
                <div class="flex items-center bg-white/10 hover:bg-white/20 transition-colors rounded overflow-hidden cursor-pointer group">
                    <div class="w-20 h-20 bg-gray-700 shrink-0 shadow-[0_8px_24px_rgba(0,0,0,0.5)]">
                        @if($category->logo_url)
                            <img src="{{ $category->logo_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <span class="icon-product text-3xl text-gray-400"></span>
                            </div>
                        @endif
                    </div>
                    <div class="px-4 flex-1 flex items-center justify-between">
                        <span class="font-bold truncate">{{ $category->name }}</span>
                        <div class="w-12 h-12 bg-[#1db954] rounded-full flex items-center justify-center shadow-xl opacity-0 group-hover:opacity-100 transition-opacity translate-y-2 group-hover:translate-y-0 duration-300">
                            <span class="icon-arrow-right text-black text-xl"></span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Section: Recommended for you -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-2xl font-bold hover:underline cursor-pointer">Recommended for you</h2>
                <span class="text-sm font-bold text-gray-400 hover:underline cursor-pointer">Show all</span>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                <!-- Example Product Cards -->
                @foreach(range(1, 5) as $i)
                <div class="spotify-card p-4 rounded-lg cursor-pointer group">
                    <div class="relative mb-4 aspect-square shadow-[0_8px_24px_rgba(0,0,0,0.5)] overflow-hidden rounded-md">
                        <div class="w-full h-full bg-[#282828] flex items-center justify-center">
                            <span class="icon-product text-5xl text-gray-500"></span>
                        </div>
                        <div class="absolute bottom-2 right-2 w-12 h-12 bg-[#1db954] rounded-full flex items-center justify-center shadow-xl opacity-0 group-hover:opacity-100 transition-all translate-y-2 group-hover:translate-y-0 duration-300 hover:scale-105">
                            <span class="icon-cart text-black text-xl"></span>
                        </div>
                    </div>
                    <div class="text-sm font-bold truncate mb-1">Featured Product {{ $i }}</div>
                    <div class="text-xs text-gray-400 line-clamp-2">Premium quality item from our exclusive collection.</div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Section: Top Categories -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-2xl font-bold hover:underline cursor-pointer">Explore Categories</h2>
                <span class="text-sm font-bold text-gray-400 hover:underline cursor-pointer">Show all</span>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                @foreach($categories->slice(6, 5) as $category)
                <div class="spotify-card p-4 rounded-lg cursor-pointer group">
                    <div class="relative mb-4 aspect-square shadow-[0_8px_24px_rgba(0,0,0,0.5)] overflow-hidden rounded-md">
                        @if($category->logo_url)
                            <img src="{{ $category->logo_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-[#282828] flex items-center justify-center">
                                <span class="icon-listing text-5xl text-gray-500"></span>
                            </div>
                        @endif
                    </div>
                    <div class="text-sm font-bold truncate mb-1">{{ $category->name }}</div>
                    <div class="text-xs text-gray-400">Discover {{ $category->name }} items.</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</x-shop::layouts.spotify>
