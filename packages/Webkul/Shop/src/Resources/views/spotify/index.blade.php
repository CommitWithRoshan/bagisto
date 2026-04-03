<x-shop::layouts.spotify title="Spotify Ecommerce Dashboard">
    <div class="space-y-8 pb-32">
        <!-- Welcome Section -->
        <section>
            <h2 class="text-3xl font-bold mb-6">Good Afternoon</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @php
                    $quickLinks = [
                        ['name' => 'Fashion Trends', 'image' => 'https://via.placeholder.com/100/purple'],
                        ['name' => 'Home Decor', 'image' => 'https://via.placeholder.com/100/blue'],
                        ['name' => 'Electronics Hub', 'image' => 'https://via.placeholder.com/100/green'],
                        ['name' => 'Store of the Month', 'image' => 'https://via.placeholder.com/100/red'],
                        ['name' => 'New Arrivals', 'image' => 'https://via.placeholder.com/100/orange'],
                        ['name' => 'Flash Sales', 'image' => 'https://via.placeholder.com/100/pink'],
                    ];
                @endphp
                @foreach ($quickLinks as $link)
                    <div class="bg-white/10 rounded-md flex items-center gap-4 hover:bg-white/20 transition cursor-pointer group relative overflow-hidden">
                        <img src="{{ $link['image'] }}" alt="{{ $link['name'] }}" class="w-20 h-20 shadow-lg">
                        <span class="font-bold">{{ $link['name'] }}</span>
                        <div class="absolute right-4 opacity-0 group-hover:opacity-100 transition translate-y-2 group-hover:translate-y-0">
                            <div class="bg-spotify-bg-green rounded-full p-3 shadow-xl">
                                <span class="icon-cart text-black text-xl"></span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Stores Section (Artist Style) -->
        <section>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-2xl font-bold hover:underline cursor-pointer">Top Stores Near You</h3>
                <span class="text-secondary text-sm font-bold hover:underline cursor-pointer">Show all</span>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-6">
                @for ($i = 1; $i <= 6; $i++)
                    <div class="bg-[#181818] p-4 rounded-lg hover:bg-[#282828] transition cursor-pointer group">
                        <div class="relative mb-4 aspect-square">
                            <img src="https://via.placeholder.com/300" alt="Store" class="w-full h-full object-cover rounded-full shadow-2xl">
                            <div class="absolute bottom-2 right-2 opacity-0 group-hover:opacity-100 transition translate-y-2 group-hover:translate-y-0">
                                <div class="bg-spotify-bg-green rounded-full p-3 shadow-xl">
                                    <span class="icon-plus text-black text-xl"></span>
                                </div>
                            </div>
                        </div>
                        <div class="font-bold truncate mb-1">Elite Merchant {{ $i }}</div>
                        <div class="text-secondary text-sm">Official Merchant</div>
                    </div>
                @endfor
            </div>
        </section>

        <!-- Product Section (Album Style) -->
        <section>
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-2xl font-bold hover:underline cursor-pointer">Recommended Products</h3>
                <span class="text-secondary text-sm font-bold hover:underline cursor-pointer">Show all</span>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-6">
                @for ($i = 1; $i <= 6; $i++)
                    <div class="bg-[#181818] p-4 rounded-lg hover:bg-[#282828] transition cursor-pointer group">
                        <div class="relative mb-4 aspect-square">
                            <img src="https://via.placeholder.com/300/444" alt="Product" class="w-full h-full object-cover rounded shadow-2xl">
                            <div class="absolute bottom-2 right-2 opacity-0 group-hover:opacity-100 transition translate-y-2 group-hover:translate-y-0">
                                <div class="bg-spotify-bg-green rounded-full p-3 shadow-xl">
                                    <span class="icon-cart text-black text-xl"></span>
                                </div>
                            </div>
                        </div>
                        <div class="font-bold truncate mb-1">Premium Item {{ $i }}</div>
                        <div class="text-secondary text-sm line-clamp-2">High quality, limited edition release from Elite Merchant.</div>
                    </div>
                @endfor
            </div>
        </section>
    </div>
</x-shop::layouts.spotify>
