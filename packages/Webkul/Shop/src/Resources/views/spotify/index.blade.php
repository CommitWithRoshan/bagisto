<x-shop::spotify.layout>
    <x-slot:title>
        Spotify Store - Home
    </x-slot>

    <!-- Jump Back In (Recent Products) -->
    <section class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-2xl font-bold hover:underline cursor-pointer">Jump back in</h2>
            <span class="text-sm font-bold text-gray-400 hover:underline cursor-pointer">Show all</span>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6">
            @foreach($recentProducts as $product)
                <div class="spotify-bg-card spotify-bg-card-hover p-4 rounded-lg transition-colors group cursor-pointer">
                    <div class="relative aspect-square mb-4 shadow-lg shadow-black/50">
                        <img
                            src="{{ $product->base_image['medium_image_url'] }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-cover rounded-md"
                        >
                        <button class="absolute bottom-2 right-2 w-12 h-12 spotify-bg-green rounded-full shadow-xl flex items-center justify-center opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                            <span class="icon-cart text-black text-xl"></span>
                        </button>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-bold truncate">{{ $product->name }}</span>
                        <span class="text-sm text-gray-400 line-clamp-2 mt-1">{!! $product->short_description !!}</span>
                        <span class="mt-2 font-bold spotify-green">{!! $product->price_html !!}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Your Top Stores (Categories as Artists) -->
    <section class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-2xl font-bold hover:underline cursor-pointer">Your Top Collections</h2>
            <span class="text-sm font-bold text-gray-400 hover:underline cursor-pointer">Show all</span>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6">
            @foreach($topCategories as $category)
                <div class="spotify-bg-card spotify-bg-card-hover p-4 rounded-lg transition-colors group cursor-pointer">
                    <div class="relative aspect-square mb-4 shadow-lg shadow-black/50">
                        <div class="w-full h-full bg-zinc-800 rounded-full flex items-center justify-center overflow-hidden">
                            @if($category->logo_url)
                                <img src="{{ $category->logo_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                            @else
                                <span class="icon-product text-5xl text-gray-600"></span>
                            @endif
                        </div>
                        <button class="absolute bottom-2 right-2 w-12 h-12 spotify-bg-green rounded-full shadow-xl flex items-center justify-center opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                            <span class="icon-arrow-right text-black text-xl"></span>
                        </button>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-bold truncate">{{ $category->name }}</span>
                        <span class="text-sm text-gray-400 mt-1">Collection</span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Discover New Products (Recommended) -->
    <section class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-2xl font-bold hover:underline cursor-pointer">Recommended for you</h2>
            <span class="text-sm font-bold text-gray-400 hover:underline cursor-pointer">Show all</span>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6">
            @foreach($recommendedProducts as $product)
                <div class="spotify-bg-card spotify-bg-card-hover p-4 rounded-lg transition-colors group cursor-pointer">
                    <div class="relative aspect-square mb-4 shadow-lg shadow-black/50">
                        <img
                            src="{{ $product->base_image['medium_image_url'] }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-cover rounded-md"
                        >
                        <button class="absolute bottom-2 right-2 w-12 h-12 spotify-bg-green rounded-full shadow-xl flex items-center justify-center opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                            <span class="icon-cart text-black text-xl"></span>
                        </button>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-bold truncate">{{ $product->name }}</span>
                        <span class="text-sm text-gray-400 line-clamp-2 mt-1">{!! $product->short_description !!}</span>
                        <span class="mt-2 font-bold spotify-green">{!! $product->price_html !!}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</x-shop::spotify.layout>
