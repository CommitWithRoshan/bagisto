{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.before') !!}

<div class="flex h-16 w-full items-center justify-between px-6">
    <!-- Navigation Buttons & Search -->
    <div class="flex flex-1 items-center gap-2">
        <!-- Navigation Buttons -->
        <div class="flex items-center gap-2 ltr:mr-4 rtl:ml-4">
            <button class="flex h-8 w-8 items-center justify-center rounded-full bg-spotify-black/40 text-white transition hover:bg-spotify-black/60">
                <span class="icon-arrow-left text-lg"></span>
            </button>
            <button class="flex h-8 w-8 items-center justify-center rounded-full bg-spotify-black/40 text-white transition hover:bg-spotify-black/60">
                <span class="icon-arrow-right text-lg"></span>
            </button>
        </div>

        <!-- Search Bar -->
        <div class="relative w-full max-w-[364px]">
            <form
                action="{{ route('shop.search.index') }}"
                class="group flex items-center"
                role="search"
            >
                <div class="icon-search pointer-events-none absolute left-3 flex items-center text-xl text-spotify-text-gray group-focus-within:text-white transition-colors"></div>

                <input
                    type="text"
                    name="query"
                    value="{{ request('query') }}"
                    class="block w-full rounded-full bg-spotify-hover py-2.5 pl-10 pr-4 text-sm font-medium text-white outline-none ring-1 ring-transparent transition-all hover:ring-white/10 focus:bg-spotify-card focus:ring-2 focus:ring-white"
                    minlength="{{ core()->getConfigData('catalog.products.search.min_query_length') }}"
                    maxlength="{{ core()->getConfigData('catalog.products.search.max_query_length') }}"
                    placeholder="What do you want to play?"
                    aria-label="Search"
                    required
                >
            </form>
        </div>
    </div>

    <!-- Right Actions -->
    <div class="flex items-center gap-4">
        <!-- Compare -->
        @if(core()->getConfigData('catalog.products.settings.compare_option'))
            <a href="{{ route('shop.compare.index') }}" class="text-spotify-text-gray transition hover:scale-105 hover:text-white">
                <span class="icon-compare text-2xl"></span>
            </a>
        @endif

        <!-- Mini cart -->
        @if(core()->getConfigData('sales.checkout.shopping_cart.cart_page'))
            @include('shop::checkout.cart.mini-cart')
        @endif

        <!-- Profile Dropdown -->
        <x-shop::dropdown position="bottom-{{ core()->getCurrentLocale()->direction === 'ltr' ? 'right' : 'left' }}">
            <x-slot:toggle>
                <div class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full bg-spotify-black p-1 transition hover:scale-105">
                    <span class="icon-users text-lg text-white"></span>
                </div>
            </x-slot>

            @guest('customer')
                <x-slot:content>
                    <div class="grid gap-2 p-2 min-w-[160px]">
                        <a href="{{ route('shop.customer.session.create') }}" class="block rounded px-3 py-2 text-sm font-bold text-white hover:bg-spotify-hover transition">
                            Log in
                        </a>
                        <a href="{{ route('shop.customers.register.index') }}" class="block rounded px-3 py-2 text-sm font-bold text-white hover:bg-spotify-hover transition">
                            Sign up
                        </a>
                    </div>
                </x-slot:content>
            @endguest

            @auth('customer')
                <x-slot:content>
                    <div class="grid gap-1 p-2 min-w-[160px]">
                        <div class="px-3 py-2 text-xs font-bold uppercase text-spotify-text-gray">Account</div>
                        <a href="{{ route('shop.customers.account.profile.index') }}" class="block rounded px-3 py-2 text-sm font-medium text-white hover:bg-spotify-hover transition">
                            Profile
                        </a>
                        <a href="{{ route('shop.customers.account.orders.index') }}" class="block rounded px-3 py-2 text-sm font-medium text-white hover:bg-spotify-hover transition">
                            Orders
                        </a>
                        <div class="my-1 border-t border-spotify-hover"></div>
                        <form method="POST" action="{{ route('shop.customer.session.destroy') }}" id="customerLogout">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full text-left rounded px-3 py-2 text-sm font-medium text-white hover:bg-spotify-hover transition">
                                Log out
                            </button>
                        </form>
                    </div>
                </x-slot:content>
            @endauth
        </x-shop::dropdown>
    </div>
</div>

{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.after') !!}
