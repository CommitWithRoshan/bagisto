{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.before') !!}

<div class="flex min-h-[64px] w-full items-center justify-between px-6">
    <!-- Navigation Buttons -->
    <div class="flex items-center gap-2">
        <button class="flex h-8 w-8 items-center justify-center rounded-full bg-spotify-black text-white hover:scale-105 transition-transform">
            <span class="icon-arrow-left text-xl"></span>
        </button>
        <button class="flex h-8 w-8 items-center justify-center rounded-full bg-spotify-black text-white hover:scale-105 transition-transform">
            <span class="icon-arrow-right text-xl"></span>
        </button>
    </div>

    <!-- Right Navigation Section -->
    <div class="flex items-center gap-4">
        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.search_bar.before') !!}

        <!-- Search Bar -->
        <div class="relative w-[360px]">
            <form action="{{ route('shop.search.index') }}" class="flex items-center" role="search">
                <label for="organic-search" class="sr-only">
                    @lang('shop::app.components.layouts.header.desktop.bottom.search')
                </label>

                <div class="icon-search pointer-events-none absolute top-1/2 -translate-y-1/2 flex items-center text-xl text-spotify-text-gray ltr:left-3 rtl:right-3 transition-colors group-focus-within:text-white"></div>

                <input
                    type="text"
                    name="query"
                    value="{{ request('query') }}"
                    class="block w-full rounded-full bg-spotify-hover py-3 px-11 text-sm font-medium text-white placeholder-spotify-text-gray outline-none ring-1 ring-transparent transition-all focus:bg-spotify-card focus:ring-white"
                    placeholder="@lang('shop::app.components.layouts.header.desktop.bottom.search-text')"
                    required
                >
            </form>
        </div>

        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.search_bar.after') !!}

        <div class="flex items-center gap-4 ml-2">
            @if(core()->getConfigData('catalog.products.settings.compare_option'))
                <a href="{{ route('shop.compare.index') }}" class="text-spotify-text-gray hover:text-white transition-colors">
                    <span class="icon-compare text-2xl"></span>
                </a>
            @endif

            @if(core()->getConfigData('sales.checkout.shopping_cart.cart_page'))
                @include('shop::checkout.cart.mini-cart')
            @endif

            <x-shop::dropdown position="bottom-right">
                <x-slot:toggle>
                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-spotify-black text-white hover:scale-105 transition-transform cursor-pointer">
                        <span class="icon-users text-xl"></span>
                    </div>
                </x-slot>

                <!-- Auth/Guest dropdown content remains similar but styled -->
                @guest('customer')
                    <x-slot:content class="bg-spotify-card border-none shadow-xl">
                        <div class="grid gap-4 p-4 w-[200px]">
                            <a href="{{ route('shop.customer.session.create') }}" class="block w-full rounded-full bg-white px-8 py-3 text-center text-sm font-bold text-black hover:scale-105 transition-transform">
                                @lang('shop::app.components.layouts.header.desktop.bottom.sign-in')
                            </a>
                            <a href="{{ route('shop.customers.register.index') }}" class="block w-full rounded-full border border-spotify-text-gray px-8 py-3 text-center text-sm font-bold text-white hover:border-white transition-all">
                                @lang('shop::app.components.layouts.header.desktop.bottom.sign-up')
                            </a>
                        </div>
                    </x-slot:content>
                @endguest

                @auth('customer')
                    <x-slot:content class="bg-spotify-card border-none shadow-xl p-1">
                        <div class="grid w-[200px]">
                            <a class="block px-4 py-3 text-sm font-medium text-spotify-text-gray hover:bg-spotify-hover hover:text-white" href="{{ route('shop.customers.account.profile.index') }}">
                                @lang('shop::app.components.layouts.header.desktop.bottom.profile')
                            </a>
                            <a class="block px-4 py-3 text-sm font-medium text-spotify-text-gray hover:bg-spotify-hover hover:text-white" href="{{ route('shop.customers.account.orders.index') }}">
                                @lang('shop::app.components.layouts.header.desktop.bottom.orders')
                            </a>
                            <form method="DELETE" action="{{ route('shop.customer.session.destroy') }}" id="customerLogout"></form>
                            <a class="block px-4 py-3 text-sm font-medium text-spotify-text-gray hover:bg-spotify-hover hover:text-white border-t border-spotify-hover" href="{{ route('shop.customer.session.destroy') }}" onclick="event.preventDefault(); document.getElementById('customerLogout').submit();">
                                @lang('shop::app.components.layouts.header.desktop.bottom.logout')
                            </a>
                        </div>
                    </x-slot:content>
                @endauth
            </x-shop::dropdown>
        </div>
    </div>
</div>

{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.after') !!}
