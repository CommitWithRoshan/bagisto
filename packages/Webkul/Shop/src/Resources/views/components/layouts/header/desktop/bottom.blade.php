{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.before') !!}

<div class="flex min-h-[64px] w-full justify-between items-center px-4 py-2">
    <!-- Left Navigation Section: Navigation Buttons -->
    <div class="flex items-center gap-2">
        <button class="w-8 h-8 rounded-full bg-black/40 flex items-center justify-center text-white hover:bg-black/60 transition-colors">
            <span class="icon-arrow-left text-xl"></span>
        </button>
        <button class="w-8 h-8 rounded-full bg-black/40 flex items-center justify-center text-white hover:bg-black/60 transition-colors">
            <span class="icon-arrow-right text-xl"></span>
        </button>

        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.search_bar.before') !!}

        <!-- Search Bar -->
        <div class="relative ml-2">
            <form
                action="{{ route('shop.search.index') }}"
                class="flex w-[360px] items-center"
                role="search"
            >
                <label
                    for="organic-search"
                    class="sr-only"
                >
                    @lang('shop::app.components.layouts.header.desktop.bottom.search')
                </label>

                <div class="icon-search pointer-events-none absolute top-1/2 -translate-y-1/2 flex items-center text-xl text-spotify-text-gray ltr:left-3 rtl:right-3"></div>

                <input
                    type="text"
                    name="query"
                    value="{{ request('query') }}"
                    class="block w-full py-3 text-sm font-medium text-white transition-all border-none rounded-full bg-spotify-hover px-11 hover:bg-[#333333] focus:ring-2 focus:ring-white outline-none"
                    minlength="{{ core()->getConfigData('catalog.products.search.min_query_length') }}"
                    maxlength="{{ core()->getConfigData('catalog.products.search.max_query_length') }}"
                    placeholder="@lang('shop::app.components.layouts.header.desktop.bottom.search-text')"
                    aria-label="@lang('shop::app.components.layouts.header.desktop.bottom.search-text')"
                    aria-required="true"
                    pattern="[^\\]+"
                    required
                >

                @if (core()->getConfigData('general.content.shop.image_search'))
                    @include('shop::search.images.index')
                @endif
            </form>
        </div>

        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.search_bar.after') !!}
    </div>

    <!-- Right Navigation Section -->
    <div class="flex items-center gap-4">
        <!-- Locales and Currencies integrated here since top bar is hidden -->
        <div class="flex items-center gap-2 mr-2">
            <x-shop::layouts.header.desktop.top />
        </div>

        <!-- Mini cart -->
        @if(core()->getConfigData('sales.checkout.shopping_cart.cart_page'))
            <div class="bg-black/40 p-2 rounded-full hover:scale-105 transition-transform">
                @include('shop::checkout.cart.mini-cart')
            </div>
        @endif

        <!-- user profile -->
        <x-shop::dropdown position="bottom-{{ core()->getCurrentLocale()->direction === 'ltr' ? 'right' : 'left' }}">
            <x-slot:toggle>
                <div class="w-8 h-8 rounded-full bg-black/40 flex items-center justify-center text-white hover:scale-105 transition-transform cursor-pointer overflow-hidden">
                    @auth('customer')
                        <img
                            src="{{ auth()->user()->image_url ?? bagisto_asset('images/user-placeholder.png') }}"
                            class="w-full h-full object-cover"
                            alt="{{ auth()->user()->first_name }}"
                        >
                    @else
                        <span class="icon-users text-xl"></span>
                    @endauth
                </div>
            </x-slot>

            @guest('customer')
                <x-slot:content>
                    <div class="grid gap-2.5">
                        <p class="text-xl font-dmserif">
                            @lang('shop::app.components.layouts.header.desktop.bottom.welcome-guest')
                        </p>
                    </div>

                    <div class="flex flex-col gap-2 mt-4">
                        <a
                            href="{{ route('shop.customer.session.create') }}"
                            class="block w-full text-center py-2 bg-white text-black font-bold rounded-full hover:scale-105 transition-transform"
                        >
                            @lang('shop::app.components.layouts.header.desktop.bottom.sign-in')
                        </a>

                        <a
                            href="{{ route('shop.customers.register.index') }}"
                            class="block w-full text-center py-2 border border-spotify-text-gray text-white font-bold rounded-full hover:scale-105 transition-transform"
                        >
                            @lang('shop::app.components.layouts.header.desktop.bottom.sign-up')
                        </a>
                    </div>
                </x-slot>
            @endguest

            @auth('customer')
                <x-slot:content class="!p-0 bg-spotify-hover text-white">
                    <div class="grid gap-1 py-1">
                        <a class="px-4 py-2 hover:bg-white/10 transition-colors" href="{{ route('shop.customers.account.profile.index') }}">
                            @lang('shop::app.components.layouts.header.desktop.bottom.profile')
                        </a>
                        <a class="px-4 py-2 hover:bg-white/10 transition-colors" href="{{ route('shop.customers.account.orders.index') }}">
                            @lang('shop::app.components.layouts.header.desktop.bottom.orders')
                        </a>
                        <x-shop::form method="DELETE" action="{{ route('shop.customer.session.destroy') }}" id="customerLogout" />
                        <a class="px-4 py-2 hover:bg-white/10 transition-colors border-t border-white/10" href="{{ route('shop.customer.session.destroy') }}" onclick="event.preventDefault(); document.getElementById('customerLogout').submit();">
                            @lang('shop::app.components.layouts.header.desktop.bottom.logout')
                        </a>
                    </div>
                </x-slot>
            @endauth
        </x-shop::dropdown>
    </div>
</div>

{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.after') !!}
