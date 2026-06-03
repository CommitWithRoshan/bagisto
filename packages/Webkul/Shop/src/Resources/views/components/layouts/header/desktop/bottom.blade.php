{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.before') !!}

<div class="flex min-h-[64px] items-center w-full justify-between px-8 py-2">
    <!-- Left Navigation Section -->
    <div class="flex items-center gap-x-4">
        <div class="flex items-center gap-2">
            <button class="w-8 h-8 rounded-full bg-black/40 text-white flex items-center justify-center hover:bg-black/60 transition-colors">
                <span class="icon-arrow-left text-xl"></span>
            </button>
            <button class="w-8 h-8 rounded-full bg-black/40 text-white flex items-center justify-center hover:bg-black/60 transition-colors opacity-50 cursor-not-allowed">
                <span class="icon-arrow-right text-xl"></span>
            </button>
        </div>
    </div>

    <!-- Center Navigation Section (Search) -->
    <div class="flex-1 max-w-lg mx-4">
        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.search_bar.before') !!}

        <div class="relative w-full">
            <form
                action="{{ route('shop.search.index') }}"
                class="flex items-center"
                role="search"
            >
                <label
                    for="organic-search"
                    class="sr-only"
                >
                    @lang('shop::app.components.layouts.header.desktop.bottom.search')
                </label>

                <div class="icon-search pointer-events-none absolute top-1/2 -translate-y-1/2 flex items-center text-xl ltr:left-4 rtl:right-4 text-spotify-text-gray"></div>

                <input
                    type="text"
                    name="query"
                    value="{{ request('query') }}"
                    class="block w-full py-3 text-sm font-medium text-white transition-all border border-transparent rounded-full bg-spotify-hover px-12 hover:bg-[#2a2a2a] focus:ring-2 focus:ring-white outline-none"
                    minlength="{{ core()->getConfigData('catalog.products.search.min_query_length') }}"
                    maxlength="{{ core()->getConfigData('catalog.products.search.max_query_length') }}"
                    placeholder="@lang('shop::app.components.layouts.header.desktop.bottom.search-text')"
                    aria-label="@lang('shop::app.components.layouts.header.desktop.bottom.search-text')"
                    aria-required="true"
                    pattern="[^\\]+"
                    required
                >

                @if (core()->getConfigData('catalog.products.settings.image_search'))
                    <div class="absolute top-1/2 -translate-y-1/2 ltr:right-4 rtl:left-4">
                        @include('shop::search.images.index')
                    </div>
                @endif
            </form>
        </div>

        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.search_bar.after') !!}
    </div>

    <!-- Right Navigation Section -->
    <div class="flex items-center gap-x-6">
        <!-- Right Navigation Links -->
        <div class="flex items-center gap-x-6">

            {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.compare.before') !!}

            <!-- Compare -->
            @if(core()->getConfigData('catalog.products.settings.compare_option'))
                <a
                    href="{{ route('shop.compare.index') }}"
                    aria-label="@lang('shop::app.components.layouts.header.desktop.bottom.compare')"
                    class="text-spotify-text-gray hover:text-white transition-colors"
                >
                    <span
                        class="inline-block text-2xl cursor-pointer icon-compare"
                        role="presentation"
                    ></span>
                </a>
            @endif

            {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.compare.after') !!}

            {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.mini_cart.before') !!}

            <!-- Mini cart -->
            @if(core()->getConfigData('sales.checkout.shopping_cart.cart_page'))
                @include('shop::checkout.cart.mini-cart')
            @endif

            {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.mini_cart.after') !!}

            {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.profile.before') !!}

            <!-- user profile -->
            <x-shop::dropdown position="bottom-{{ core()->getCurrentLocale()->direction === 'ltr' ? 'right' : 'left' }}">
                <x-slot:toggle>
                    <div class="w-8 h-8 rounded-full bg-spotify-hover flex items-center justify-center cursor-pointer hover:scale-105 transition-transform" role="button">
                        <span class="icon-users text-lg text-white"></span>
                    </div>
                </x-slot>

                <!-- Guest Dropdown -->
                @guest('customer')
                    <x-slot:content>
                        <div class="grid gap-2.5 p-2">
                            <p class="text-lg font-bold text-white">
                                @lang('shop::app.components.layouts.header.desktop.bottom.welcome-guest')
                            </p>
                            <p class="text-sm text-spotify-text-gray">
                                @lang('shop::app.components.layouts.header.desktop.bottom.dropdown-text')
                            </p>
                        </div>

                        <div class="flex flex-col gap-2 mt-4">
                            <a href="{{ route('shop.customer.session.create') }}" class="px-4 py-2 text-center bg-white text-black font-bold rounded-full hover:scale-105 transition-transform text-sm">
                                @lang('shop::app.components.layouts.header.desktop.bottom.sign-in')
                            </a>
                            <a href="{{ route('shop.customers.register.index') }}" class="px-4 py-2 text-center text-white font-bold rounded-full border border-spotify-text-gray hover:border-white transition-colors text-sm">
                                @lang('shop::app.components.layouts.header.desktop.bottom.sign-up')
                            </a>
                        </div>
                    </x-slot>
                @endguest

                <!-- Customers Dropdown -->
                @auth('customer')
                    <x-slot:content class="!p-0 bg-spotify-hover border-none shadow-xl">
                        <div class="grid gap-1 p-1">
                            <a class="px-3 py-2 text-sm font-medium text-white rounded hover:bg-white/10 transition-colors" href="{{ route('shop.customers.account.profile.index') }}">
                                @lang('shop::app.components.layouts.header.desktop.bottom.profile')
                            </a>
                            <a class="px-3 py-2 text-sm font-medium text-white rounded hover:bg-white/10 transition-colors" href="{{ route('shop.customers.account.orders.index') }}">
                                @lang('shop::app.components.layouts.header.desktop.bottom.orders')
                            </a>
                            @if (core()->getConfigData('customer.settings.wishlist.wishlist_option'))
                                <a class="px-3 py-2 text-sm font-medium text-white rounded hover:bg-white/10 transition-colors" href="{{ route('shop.customers.account.wishlist.index') }}">
                                    @lang('shop::app.components.layouts.header.desktop.bottom.wishlist')
                                </a>
                            @endif
                            <hr class="border-white/10 my-1">
                            <form method="DELETE" action="{{ route('shop.customer.session.destroy') }}" id="customerLogout"></form>
                            <a class="px-3 py-2 text-sm font-medium text-white rounded hover:bg-white/10 transition-colors" href="{{ route('shop.customer.session.destroy') }}" onclick="event.preventDefault(); document.getElementById('customerLogout').submit();">
                                @lang('shop::app.components.layouts.header.desktop.bottom.logout')
                            </a>
                        </div>
                    </x-slot>
                @endauth
            </x-shop::dropdown>

            {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.profile.after') !!}
        </div>
    </div>
</div>

{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.after') !!}
