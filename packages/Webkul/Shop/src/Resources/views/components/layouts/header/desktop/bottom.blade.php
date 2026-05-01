{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.before') !!}

<div class="flex h-16 w-full items-center justify-between px-6 gap-4">
    <!-- Navigation History Controls (Visual Only) -->
    <div class="flex items-center gap-2 max-xl:hidden">
        <button class="bg-black/40 hover:bg-black/60 text-white rounded-full p-2 transition-colors">
            <span class="icon-arrow-left text-xl"></span>
        </button>
        <button class="bg-black/40 hover:bg-black/60 text-white rounded-full p-2 transition-colors">
            <span class="icon-arrow-right text-xl"></span>
        </button>
    </div>

    <!-- Search Bar -->
    <div class="flex-1 max-w-lg mx-4">
        <form
            action="{{ route('shop.search.index') }}"
            class="relative group"
            role="search"
        >
            <div class="icon-search absolute left-4 top-1/2 -translate-y-1/2 text-xl text-spotify-text-gray group-focus-within:text-white transition-colors"></div>

            <input
                type="text"
                name="query"
                value="{{ request('query') }}"
                class="w-full bg-spotify-hover hover:bg-[#2a2a2a] focus:bg-[#2a2a2a] border border-transparent focus:border-white/20 text-sm font-medium text-white rounded-full py-3 pl-12 pr-4 transition-all outline-none"
                placeholder="What do you want to shop?"
                required
            >
        </form>
    </div>

    <!-- Right Actions -->
    <div class="flex items-center gap-4">
        <!-- Install App (Visual) -->
        <button class="bg-white text-black text-sm font-bold px-4 py-1.5 rounded-full hover:scale-105 transition-transform max-md:hidden">
            Install App
        </button>

        <!-- Mini cart -->
        @if(core()->getConfigData('sales.checkout.shopping_cart.cart_page'))
            @include('shop::checkout.cart.mini-cart')
        @endif

        <!-- Profile -->
        <x-shop::dropdown position="bottom-{{ core()->getCurrentLocale()->direction === 'ltr' ? 'right' : 'left' }}">
            <x-slot:toggle>
                <div class="bg-black/40 hover:bg-black/60 p-1 rounded-full cursor-pointer transition-colors" role="button">
                    <span class="icon-users text-2xl text-spotify-text-gray"></span>
                </div>
            </x-slot>

            @guest('customer')
                <x-slot:content class="bg-spotify-card border-none shadow-xl text-white">
                    <div class="grid gap-4 p-4">
                        <a href="{{ route('shop.customer.session.create') }}" class="font-bold hover:text-spotify-green transition-colors">Sign In</a>
                        <a href="{{ route('shop.customers.register.index') }}" class="font-bold hover:text-spotify-green transition-colors">Sign Up</a>
                    </div>
                </x-slot:content>
            @endguest

            @auth('customer')
                <x-slot:content class="bg-spotify-card border-none shadow-xl text-white min-w-[200px]">
                    <div class="p-1">
                        <a href="{{ route('shop.customers.account.profile.index') }}" class="flex items-center justify-between px-3 py-2 text-sm font-medium rounded-sm hover:bg-spotify-hover transition-colors">
                            Profile
                            <span class="icon-arrow-right text-xs"></span>
                        </a>
                        <a href="{{ route('shop.customers.account.orders.index') }}" class="flex items-center justify-between px-3 py-2 text-sm font-medium rounded-sm hover:bg-spotify-hover transition-colors">
                            Orders
                        </a>
                        <hr class="my-1 border-white/10">
                        <form method="POST" action="{{ route('shop.customer.session.destroy') }}" id="customerLogout">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full text-left px-3 py-2 text-sm font-medium rounded-sm hover:bg-spotify-hover transition-colors">
                                Log Out
                            </button>
                        </form>
                    </div>
                </x-slot:content>
            @endauth
        </x-shop::dropdown>
    </div>
</div>

{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.after') !!}
