<x-shop::layouts.spotify>
    <x-slot:title>
        Spotify E-commerce
    </x-slot:title>

    <section class="mb-8">
        <h2 class="text-2xl font-bold mb-4 hover:underline cursor-pointer inline-block">Featured Products</h2>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
            @foreach ($featuredProducts as $product)
                <div
                    class="card group"
                    onclick="playTrack(@js($product->name), @js(core()->currency($product->getTypeInstance()->getMinimalPrice())), @js($product->base_image_url ?? 'https://placehold.co/300x300'))"
                >
                    <div class="relative">
                        <img src="{{ $product->base_image_url ?? 'https://placehold.co/300x300' }}" alt="{{ $product->name }}">
                        <button class="absolute bottom-2 right-2 bg-[#1db954] text-black rounded-full p-3 shadow-xl opacity-0 translate-y-2 transition-all group-hover:opacity-100 group-hover:translate-y-0">
                            <span class="icon-play text-2xl"></span>
                        </button>
                    </div>
                    <h3>{{ $product->name }}</h3>
                    <p>{{ core()->currency($product->getTypeInstance()->getMinimalPrice()) }}</p>
                </div>
            @endforeach
        </div>
    </section>

    @foreach($categories as $category)
        @if($category->products->count() > 0)
            <section class="mb-8">
                <div class="flex justify-between items-end mb-4">
                    <h2 class="text-2xl font-bold hover:underline cursor-pointer">{{ $category->name }}</h2>
                    <a href="{{ route('shop.product_or_category.index', $category->url_path) }}" class="text-sm font-bold text-[#b3b3b3] hover:underline">Show all</a>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                    @foreach ($category->products->take(5) as $product)
                        <div
                            class="card group"
                            onclick="playTrack(@js($product->name), @js(core()->currency($product->getTypeInstance()->getMinimalPrice())), @js($product->base_image_url ?? 'https://placehold.co/300x300'))"
                        >
                            <div class="relative">
                                <img src="{{ $product->base_image_url ?? 'https://placehold.co/300x300' }}" alt="{{ $product->name }}">
                                <button class="absolute bottom-2 right-2 bg-[#1db954] text-black rounded-full p-3 shadow-xl opacity-0 translate-y-2 transition-all group-hover:opacity-100 group-hover:translate-y-0">
                                    <span class="icon-play text-2xl"></span>
                                </button>
                            </div>
                            <h3>{{ $product->name }}</h3>
                            <p>{{ core()->currency($product->getTypeInstance()->getMinimalPrice()) }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    @endforeach
</x-shop::layouts.spotify>
