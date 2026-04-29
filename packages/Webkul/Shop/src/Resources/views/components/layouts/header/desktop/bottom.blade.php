{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.before') !!}

<div class="flex w-full items-center justify-between">
    <!-- Search Bar Container -->
    <div class="relative w-full max-w-[500px]">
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

            <div class="icon-search pointer-events-none absolute top-1/2 -translate-y-1/2 flex items-center text-xl text-spotify-text-gray ltr:left-4 rtl:right-4"></div>

            <input
                type="text"
                name="query"
                value="{{ request('query') }}"
                class="block w-full py-3 text-sm font-medium text-white transition-all border-none rounded-full bg-spotify-hover px-12 hover:bg-[#2a2a2a] focus:ring-2 focus:ring-white outline-none"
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

    <!-- Right Navigation Links -->
    <div class="flex items-center gap-x-6">
        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.compare.before') !!}

        <!-- Compare -->
        @if(core()->getConfigData('catalog.products.settings.compare_option'))
            <a
                href="{{ route('shop.compare.index') }}"
                class="text-spotify-text-gray hover:text-white transition-all"
                aria-label="@lang('shop::app.components.layouts.header.desktop.bottom.compare')"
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
            <div class="text-spotify-text-gray hover:text-white transition-all">
                @include('shop::checkout.cart.mini-cart')
            </div>
        @endif

        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.mini_cart.after') !!}

        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.profile.before') !!}

        <!-- user profile -->
        <x-shop::dropdown position="bottom-{{ core()->getCurrentLocale()->direction === 'ltr' ? 'right' : 'left' }}">
            <x-slot:toggle>
                <span
                    class="inline-block text-2xl cursor-pointer icon-users text-spotify-text-gray hover:text-white transition-all"
                    role="button"
                    aria-label="@lang('shop::app.components.layouts.header.desktop.bottom.profile')"
                    tabindex="0"
                ></span>
            </x-slot>

            <!-- Guest Dropdown -->
            @guest('customer')
                <x-slot:content>
                    <div class="grid gap-2.5">
                        <p class="text-xl font-dmserif text-white">
                            @lang('shop::app.components.layouts.header.desktop.bottom.welcome-guest')
                        </p>

                        <p class="text-sm text-spotify-text-gray">
                            @lang('shop::app.components.layouts.header.desktop.bottom.dropdown-text')
                        </p>
                    </div>

                    <p class="w-full mt-3 border border-zinc-800"></p>

                    {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.customers_action.before') !!}

                    <div class="flex gap-4 mt-6">
                        <a
                            href="{{ route('shop.customer.session.create') }}"
                            class="block m-0 mx-auto text-base text-center bg-white text-black font-bold w-max rounded-full px-7 py-3 hover:scale-105 transition-all ltr:ml-0 rtl:mr-0"
                        >
                            @lang('shop::app.components.layouts.header.desktop.bottom.sign-in')
                        </a>

                        <a
                            href="{{ route('shop.customers.register.index') }}"
                            class="block m-0 mx-auto text-base text-center border border-spotify-text-gray text-white font-bold w-max rounded-full px-7 py-3 hover:border-white transition-all ltr:ml-0 rtl:mr-0"
                        >
                            @lang('shop::app.components.layouts.header.desktop.bottom.sign-up')
                        </a>
                    </div>

                    {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.customers_action.after') !!}
                </x-slot>
            @endguest

            <!-- Customers Dropdown -->
            @auth('customer')
                <x-slot:content class="!p-0 bg-spotify-card border border-zinc-800">
                    <div class="grid gap-2.5 p-5 pb-0">
                        <p class="text-xl font-dmserif text-white" v-pre>
                            @lang('shop::app.components.layouts.header.desktop.bottom.welcome')’
                            {{ auth()->guard('customer')->user()->first_name }}
                        </p>

                        <p class="text-sm text-spotify-text-gray">
                            @lang('shop::app.components.layouts.header.desktop.bottom.dropdown-text')
                        </p>
                    </div>

                    <p class="w-full mt-3 border border-zinc-800"></p>

                    <div class="mt-2.5 grid gap-1 pb-2.5">
                        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.profile_dropdown.links.before') !!}

                        <a
                            class="px-5 py-2 text-base cursor-pointer text-spotify-text-gray hover:text-white hover:bg-spotify-hover"
                            href="{{ route('shop.customers.account.profile.index') }}"
                        >
                            @lang('shop::app.components.layouts.header.desktop.bottom.profile')
                        </a>

                        <a
                            class="px-5 py-2 text-base cursor-pointer text-spotify-text-gray hover:text-white hover:bg-spotify-hover"
                            href="{{ route('shop.customers.account.orders.index') }}"
                        >
                            @lang('shop::app.components.layouts.header.desktop.bottom.orders')
                        </a>

                        @if (core()->getConfigData('customer.settings.wishlist.wishlist_option'))
                            <a
                                class="px-5 py-2 text-base cursor-pointer text-spotify-text-gray hover:text-white hover:bg-spotify-hover"
                                href="{{ route('shop.customers.account.wishlist.index') }}"
                            >
                                @lang('shop::app.components.layouts.header.desktop.bottom.wishlist')
                            </a>
                        @endif

                        <!--Customers logout-->
                        @auth('customer')
                            <x-shop::form
                                method="DELETE"
                                action="{{ route('shop.customer.session.destroy') }}"
                                id="customerLogout"
                            />

                            <a
                                class="px-5 py-2 text-base cursor-pointer text-spotify-text-gray hover:text-white hover:bg-spotify-hover"
                                href="{{ route('shop.customer.session.destroy') }}"
                                onclick="event.preventDefault(); document.getElementById('customerLogout').submit();"
                            >
                                @lang('shop::app.components.layouts.header.desktop.bottom.logout')
                            </a>
                        @endauth

                        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.profile_dropdown.links.after') !!}
                    </div>
                </x-slot>
            @endauth
        </x-shop::dropdown>

        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.profile.after') !!}
    </div>
</div>

{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.after') !!}
