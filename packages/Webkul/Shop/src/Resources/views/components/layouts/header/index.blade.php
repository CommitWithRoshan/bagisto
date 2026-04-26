{!! view_render_event('bagisto.shop.layout.header.before') !!}

<header class="sticky top-0 z-20 flex h-16 w-full items-center justify-between bg-spotify-surface/80 px-6 backdrop-blur-md">
    <!-- Navigation Buttons -->
    <div class="flex items-center gap-2">
        <button
            onclick="window.history.back()"
            class="flex h-8 w-8 items-center justify-center rounded-full bg-spotify-black text-white hover:bg-spotify-hover"
        >
            <span class="icon-arrow-left text-xl"></span>
        </button>

        <button
            onclick="window.history.forward()"
            class="flex h-8 w-8 items-center justify-center rounded-full bg-spotify-black text-white hover:bg-spotify-hover"
        >
            <span class="icon-arrow-right text-xl"></span>
        </button>

        <!-- Dynamic Search Bar for Header -->
        @if(request()->routeIs('shop.search.index'))
            <div class="relative ml-4 w-full max-w-[360px]">
                <form action="{{ route('shop.search.index') }}" role="search">
                    <span class="icon-search absolute left-3 top-1/2 -translate-y-1/2 text-xl text-spotify-text-gray"></span>
                    <input
                        type="text"
                        name="query"
                        value="{{ request('query') }}"
                        class="h-10 w-full rounded-full bg-spotify-hover pl-11 pr-4 text-sm text-white placeholder-spotify-text-gray outline-none transition-all focus:ring-1 focus:ring-white"
                        placeholder="What do you want to listen to?"
                    >
                </form>
            </div>
        @endif
    </div>

    <!-- User Actions -->
    <div class="flex items-center gap-4">
        <!-- Install App / Placeholder -->
        <div class="max-md:hidden">
            <a href="#" class="rounded-full bg-white px-4 py-1.5 text-sm font-bold text-black hover:scale-105 transition-transform">
                Explore Premium
            </a>
        </div>

        <!-- Mini Cart -->
        <div class="relative flex h-8 w-8 items-center justify-center rounded-full bg-spotify-black text-spotify-text-gray hover:text-white transition-colors">
             @include('shop::checkout.cart.mini-cart')
        </div>

        <!-- User Profile Dropdown -->
        <x-shop::dropdown position="bottom-{{ core()->getCurrentLocale()->direction === 'ltr' ? 'right' : 'left' }}">
            <x-slot:toggle>
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-spotify-black text-spotify-text-gray hover:scale-105 transition-all">
                    <span class="icon-users text-xl"></span>
                </div>
            </x-slot>

            @guest('customer')
                <x-slot:content>
                    <div class="grid gap-2 p-4">
                        <a href="{{ route('shop.customer.session.create') }}" class="block w-full rounded-full bg-white py-2 text-center text-sm font-bold text-black">
                            Log in
                        </a>
                        <a href="{{ route('shop.customers.register.index') }}" class="block w-full py-2 text-center text-sm font-bold text-white hover:underline">
                            Sign up
                        </a>
                    </div>
                </x-slot>
            @endguest

            @auth('customer')
                <x-slot:content class="!p-0 !bg-spotify-card !border-none !shadow-xl">
                    <div class="grid w-48 p-1">
                        <a href="{{ route('shop.customers.account.profile.index') }}" class="flex items-center justify-between rounded-sm px-3 py-3 text-sm font-medium text-white hover:bg-spotify-hover">
                            Profile
                            <span class="icon-arrow-right text-xs"></span>
                        </a>

                        <a href="{{ route('shop.customers.account.orders.index') }}" class="flex items-center justify-between rounded-sm px-3 py-3 text-sm font-medium text-white hover:bg-spotify-hover">
                            Orders
                        </a>

                        <div class="my-1 border-t border-spotify-hover"></div>

                        <x-shop::form method="DELETE" action="{{ route('shop.customer.session.destroy') }}" id="customerLogout" />
                        <a
                            href="{{ route('shop.customer.session.destroy') }}"
                            class="rounded-sm px-3 py-3 text-sm font-medium text-white hover:bg-spotify-hover"
                            onclick="event.preventDefault(); document.getElementById('customerLogout').submit();"
                        >
                            Log out
                        </a>
                    </div>
                </x-slot>
            @endauth
        </x-shop::dropdown>
    </div>
</header>

{!! view_render_event('bagisto.shop.layout.header.after') !!}
