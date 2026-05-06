<div class="flex items-center justify-between px-6 py-4">
    <!-- Navigation Buttons -->
    <div class="flex items-center gap-2">
        <button class="w-8 h-8 flex items-center justify-center rounded-full bg-spotify-black/40 text-white hover:bg-spotify-black/60 transition-colors">
            <span class="icon-arrow-left text-xl"></span>
        </button>
        <button class="w-8 h-8 flex items-center justify-center rounded-full bg-spotify-black/40 text-white hover:bg-spotify-black/60 transition-colors">
            <span class="icon-arrow-right text-xl"></span>
        </button>

        <!-- Search Input in Header (Spotify Style) -->
        <div class="relative ml-2 w-80">
            <form action="{{ route('shop.search.index') }}" role="search">
                <span class="icon-search absolute left-3 top-1/2 -translate-y-1/2 text-spotify-text-gray text-xl"></span>
                <input
                    type="text"
                    name="query"
                    placeholder="@lang('shop::app.components.layouts.header.desktop.bottom.search-text')"
                    class="w-full bg-spotify-hover border-none rounded-full py-2.5 pl-10 pr-4 text-sm text-white placeholder-spotify-text-gray focus:ring-2 focus:ring-white"
                >
            </form>
        </div>
    </div>

    <!-- Right Actions -->
    <div class="flex items-center gap-4">
        @guest('customer')
            <a href="{{ route('shop.customers.register.index') }}" class="text-spotify-text-gray font-bold hover:text-white transition-colors px-4">
                @lang('shop::app.components.layouts.header.desktop.bottom.sign-up')
            </a>
            <a href="{{ route('shop.customer.session.create') }}" class="bg-white text-black font-bold py-3 px-8 rounded-full hover:scale-105 transition-transform">
                @lang('shop::app.components.layouts.header.desktop.bottom.sign-in')
            </a>
        @endguest

        @auth('customer')
            <x-shop::dropdown position="bottom-right">
                <x-slot:toggle>
                    <button class="w-8 h-8 rounded-full bg-spotify-black/40 flex items-center justify-center text-white hover:bg-spotify-black/60 transition-colors">
                        <span class="icon-users text-xl"></span>
                    </button>
                </x-slot>

                <x-slot:content class="bg-spotify-hover border-none shadow-xl min-w-[200px]">
                    <div class="p-1">
                        <a href="{{ route('shop.customers.account.profile.index') }}" class="flex items-center justify-between p-3 rounded hover:bg-white/10 text-white text-sm font-medium">
                            @lang('shop::app.components.layouts.header.desktop.bottom.profile')
                        </a>
                        <a href="{{ route('shop.customers.account.orders.index') }}" class="flex items-center justify-between p-3 rounded hover:bg-white/10 text-white text-sm font-medium">
                            @lang('shop::app.components.layouts.header.desktop.bottom.orders')
                        </a>
                        <div class="h-px bg-white/10 my-1"></div>
                        <x-shop::form
                            method="DELETE"
                            action="{{ route('shop.customer.session.destroy') }}"
                            id="customerLogout"
                        />
                        <a
                            href="{{ route('shop.customer.session.destroy') }}"
                            onclick="event.preventDefault(); document.getElementById('customerLogout').submit();"
                            class="flex items-center justify-between p-3 rounded hover:bg-white/10 text-white text-sm font-medium"
                        >
                            @lang('shop::app.components.layouts.header.desktop.bottom.logout')
                        </a>
                    </div>
                </x-slot>
            </x-shop::dropdown>
        @endauth

        <!-- Mini cart as a persistent icon -->
        <div class="relative">
             @include('shop::checkout.cart.mini-cart')
        </div>
    </div>
</div>
