{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.before') !!}

<div class="flex min-h-[64px] w-full justify-between px-[60px] max-1180:px-8">
    <!-- Left Navigation Section -->
    <div class="flex items-center gap-x-4">
        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.logo.before') !!}

        <div class="flex gap-2">
            <button class="w-8 h-8 rounded-full bg-spotify-black/40 flex items-center justify-center text-white">
                <span class="icon-arrow-left text-xl"></span>
            </button>
            <button class="w-8 h-8 rounded-full bg-spotify-black/40 flex items-center justify-center text-white">
                <span class="icon-arrow-right text-xl"></span>
            </button>
        </div>

        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.logo.after') !!}
    </div>

    <!-- Search Bar Container (Middle) -->
    <div class="flex items-center flex-1 justify-center px-4 max-w-[500px]">
        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.search_bar.before') !!}

        <div class="relative w-full">
            <form
                action="{{ route('shop.search.index') }}"
                class="flex items-center"
                role="search"
            >
                <label for="organic-search" class="sr-only">
                    @lang('shop::app.components.layouts.header.desktop.bottom.search')
                </label>

                <div class="icon-search pointer-events-none absolute top-2.5 flex items-center text-xl ltr:left-3 rtl:right-3 text-spotify-text-gray"></div>

                <input
                    type="text"
                    name="query"
                    value="{{ request('query') }}"
                    class="block w-full py-2.5 text-sm font-medium text-white transition-all border border-transparent rounded-full bg-spotify-hover px-11 hover:bg-[#2a2a2a] focus:bg-[#2a2a2a] focus:ring-2 focus:ring-white outline-none"
                    minlength="{{ core()->getConfigData('catalog.products.search.min_query_length') }}"
                    maxlength="{{ core()->getConfigData('catalog.products.search.max_query_length') }}"
                    placeholder="@lang('shop::app.components.layouts.header.desktop.bottom.search-text')"
                    aria-label="@lang('shop::app.components.layouts.header.desktop.bottom.search-text')"
                    aria-required="true"
                    pattern="[^\\]+"
                    required
                >
            </form>
        </div>

        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.search_bar.after') !!}
    </div>

    <!-- Right Navigation Section -->
    <div class="flex items-center gap-x-6 max-lg:gap-x-4">
        <!-- Right Navigation Links -->
        <div class="flex gap-x-4 items-center">

            {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.compare.before') !!}

            @if(core()->getConfigData('catalog.products.settings.compare_option'))
                <a
                    href="{{ route('shop.compare.index') }}"
                    class="text-spotify-text-gray hover:text-white transition-all"
                    aria-label="@lang('shop::app.components.layouts.header.desktop.bottom.compare')"
                >
                    <span class="inline-block text-2xl cursor-pointer icon-compare" role="presentation"></span>
                </a>
            @endif

            {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.compare.after') !!}

            {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.mini_cart.before') !!}

            @if(core()->getConfigData('sales.checkout.shopping_cart.cart_page'))
                @include('shop::checkout.cart.mini-cart')
            @endif

            {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.mini_cart.after') !!}

            {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.profile.before') !!}

            <!-- user profile -->
            <x-shop::dropdown position="bottom-{{ core()->getCurrentLocale()?->direction === 'ltr' ? 'right' : 'left' }}">
                <x-slot:toggle>
                    <div class="w-8 h-8 rounded-full bg-spotify-black flex items-center justify-center cursor-pointer overflow-hidden border border-spotify-hover hover:scale-105 transition-all">
                        <span class="icon-users text-xl text-white" role="button" aria-label="@lang('shop::app.components.layouts.header.desktop.bottom.profile')" tabindex="0"></span>
                    </div>
                </x-slot>

                <!-- Guest Dropdown -->
                @guest('customer')
                    <x-slot:content class="!bg-spotify-card !border-spotify-hover !p-2 min-w-[200px]">
                        <div class="flex flex-col gap-1">
                            <a href="{{ route('shop.customer.session.create') }}" class="px-4 py-2 text-white hover:bg-spotify-hover rounded text-sm font-bold">
                                @lang('shop::app.components.layouts.header.desktop.bottom.sign-in')
                            </a>
                            <a href="{{ route('shop.customers.register.index') }}" class="px-4 py-2 text-white hover:bg-spotify-hover rounded text-sm font-bold">
                                @lang('shop::app.components.layouts.header.desktop.bottom.sign-up')
                            </a>
                        </div>
                    </x-slot>
                @endguest

                <!-- Customers Dropdown -->
                @auth('customer')
                    <x-slot:content class="!bg-spotify-card !border-spotify-hover !p-1 min-w-[200px]">
                        <div class="flex flex-col gap-1">
                            <a class="px-4 py-2 text-white hover:bg-spotify-hover rounded text-sm font-medium" href="{{ route('shop.customers.account.profile.index') }}">
                                @lang('shop::app.components.layouts.header.desktop.bottom.profile')
                            </a>
                            <a class="px-4 py-2 text-white hover:bg-spotify-hover rounded text-sm font-medium" href="{{ route('shop.customers.account.orders.index') }}">
                                @lang('shop::app.components.layouts.header.desktop.bottom.orders')
                            </a>
                            @if (core()->getConfigData('customer.settings.wishlist.wishlist_option'))
                                <a class="px-4 py-2 text-white hover:bg-spotify-hover rounded text-sm font-medium" href="{{ route('shop.customers.account.wishlist.index') }}">
                                    @lang('shop::app.components.layouts.header.desktop.bottom.wishlist')
                                </a>
                            @endif
                            <hr class="border-spotify-hover my-1">
                            <x-shop::form method="DELETE" action="{{ route('shop.customer.session.destroy') }}" id="customerLogout" />
                            <a class="px-4 py-2 text-white hover:bg-spotify-hover rounded text-sm font-medium" href="{{ route('shop.customer.session.destroy') }}" onclick="event.preventDefault(); document.getElementById('customerLogout').submit();">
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
