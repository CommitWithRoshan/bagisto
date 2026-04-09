<div class="flex items-center justify-between px-8 py-4 bg-transparent sticky top-0 z-20">
    <div class="flex items-center gap-4">
        <!-- Navigation Buttons -->
        <div class="flex items-center gap-2">
            <button class="bg-black/40 text-white rounded-full p-2 hover:bg-black/60 transition-colors">
                <span class="icon-arrow-left text-xl"></span>
            </button>
            <button class="bg-black/40 text-white rounded-full p-2 hover:bg-black/60 transition-colors">
                <span class="icon-arrow-right text-xl"></span>
            </button>
        </div>
    </div>

    <div class="flex items-center gap-x-6">
        <!-- Search Bar (Spotify Style) -->
        <div class="relative w-[360px] max-md:hidden">
            <form action="{{ route('shop.search.index') }}" role="search">
                <div class="icon-search absolute top-1/2 -translate-y-1/2 left-4 text-spotify-text-gray"></div>
                <input
                    type="text"
                    name="query"
                    value="{{ request('query') }}"
                    placeholder="What do you want to shop?"
                    class="w-full bg-spotify-hover text-white rounded-full py-3 px-12 text-sm border-none focus:ring-2 focus:ring-white transition-all outline-none"
                >
            </form>
        </div>

        <!-- Right Side Icons -->
        <div class="flex items-center gap-x-4">
            @guest('customer')
                <a href="{{ route('shop.customers.register.index') }}" class="text-spotify-text-gray font-bold hover:scale-105 transition-transform">
                    Sign up
                </a>
                <a href="{{ route('shop.customer.session.create') }}" class="bg-white text-black font-bold py-3 px-8 rounded-full hover:scale-105 transition-transform">
                    Log in
                </a>
            @endguest

            @auth('customer')
                <div class="flex items-center gap-4">
                    <x-shop::dropdown>
                        <x-slot:toggle>
                            <button class="bg-black/40 rounded-full p-1 flex items-center gap-2 hover:bg-black/60">
                                <span class="icon-users text-white text-2xl"></span>
                            </button>
                        </x-slot>

                        <x-slot:content class="bg-spotify-surface border border-spotify-hover shadow-2xl">
                             <div class="grid gap-1 p-1">
                                <a href="{{ route('shop.customers.account.profile.index') }}" class="px-3 py-2 text-spotify-text-gray hover:text-white hover:bg-spotify-hover rounded text-sm transition-colors">
                                    Profile
                                </a>
                                <a href="{{ route('shop.customers.account.orders.index') }}" class="px-3 py-2 text-spotify-text-gray hover:text-white hover:bg-spotify-hover rounded text-sm transition-colors">
                                    Orders
                                </a>
                                <form method="POST" action="{{ route('shop.customer.session.destroy') }}" id="customerLogout">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full text-left px-3 py-2 text-spotify-text-gray hover:text-white hover:bg-spotify-hover rounded text-sm transition-colors">
                                        Log out
                                    </button>
                                </form>
                            </div>
                        </x-slot>
                    </x-shop::dropdown>
                </div>
            @endauth

            <!-- Mini Cart -->
            <div class="relative">
                @include('shop::checkout.cart.mini-cart')
            </div>
        </div>
    </div>
</div>
