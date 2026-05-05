{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.before') !!}

<div class="flex min-h-[64px] w-full justify-between items-center px-8 gap-4">
    <!-- Navigation Buttons -->
    <div class="flex items-center gap-4">
        <div class="flex items-center gap-2">
            <button class="w-8 h-8 rounded-full bg-black/40 flex items-center justify-center text-white hover:bg-black/60 transition-all">
                <span class="icon-arrow-left text-xl"></span>
            </button>
            <button class="w-8 h-8 rounded-full bg-black/40 flex items-center justify-center text-white hover:bg-black/60 transition-all opacity-50 cursor-not-allowed">
                <span class="icon-arrow-right text-xl"></span>
            </button>
        </div>
    </div>

    <!-- Search Bar Section -->
    <div class="flex-1 flex justify-center max-w-[500px]">
        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.search_bar.before') !!}

        <div class="relative w-full">
            <form
                action="{{ route('shop.search.index') }}"
                class="flex items-center"
                role="search"
            >
                <div class="icon-search pointer-events-none absolute top-1/2 -translate-y-1/2 flex items-center text-xl text-spotify-text-gray ltr:left-3 rtl:right-3"></div>

                <input
                    type="text"
                    name="query"
                    value="{{ request('query') }}"
                    class="block w-full py-3 px-11 text-sm font-medium text-white transition-all border border-transparent rounded-full bg-spotify-hover hover:bg-[#2a2a2a] focus:ring-2 focus:ring-white outline-none"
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

    <!-- Right Navigation Links -->
    <div class="flex items-center gap-x-4">
        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.compare.before') !!}

        @if(core()->getConfigData('catalog.products.settings.compare_option'))
            <a
                href="{{ route('shop.compare.index') }}"
                class="w-10 h-10 flex items-center justify-center rounded-full text-spotify-text-gray hover:text-white hover:scale-105 transition-all"
                aria-label="@lang('shop::app.components.layouts.header.desktop.bottom.compare')"
            >
                <span class="text-2xl icon-compare" role="presentation"></span>
            </a>
        @endif

        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.compare.after') !!}

        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.mini_cart.before') !!}

        @if(core()->getConfigData('sales.checkout.shopping_cart.cart_page'))
            <div class="w-10 h-10 flex items-center justify-center rounded-full text-spotify-text-gray hover:text-white hover:scale-105 transition-all">
                @include('shop::checkout.cart.mini-cart')
            </div>
        @endif

        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.mini_cart.after') !!}

        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.profile.before') !!}

        <x-shop::dropdown position="bottom-{{ core()->getCurrentLocale()->direction === 'ltr' ? 'right' : 'left' }}">
            <x-slot:toggle>
                <div class="w-10 h-10 flex items-center justify-center rounded-full bg-black/40 text-spotify-text-gray hover:text-white hover:scale-105 transition-all cursor-pointer">
                    <span class="text-2xl icon-users" role="button" aria-label="@lang('shop::app.components.layouts.header.desktop.bottom.profile')" tabindex="0"></span>
                </div>
            </x-slot>

            @guest('customer')
                <x-slot:content class="bg-spotify-card border-none shadow-xl">
                    <div class="grid gap-2.5 p-4">
                        <p class="text-white font-bold">@lang('shop::app.components.layouts.header.desktop.bottom.welcome-guest')</p>
                        <div class="flex flex-col gap-2 mt-2">
                            <a href="{{ route('shop.customer.session.create') }}" class="px-4 py-2 bg-white text-black rounded-full font-bold text-center hover:scale-105 transition-all">
                                @lang('shop::app.components.layouts.header.desktop.bottom.sign-in')
                            </a>
                            <a href="{{ route('shop.customers.register.index') }}" class="px-4 py-2 border border-spotify-text-gray text-white rounded-full font-bold text-center hover:border-white transition-all">
                                @lang('shop::app.components.layouts.header.desktop.bottom.sign-up')
                            </a>
                        </div>
                    </div>
                </x-slot:content>
            @endguest

            @auth('customer')
                <x-slot:content class="bg-spotify-card border-none shadow-xl !p-0">
                    <div class="grid p-1">
                        <a class="px-3 py-2 text-sm text-spotify-text-gray hover:text-white hover:bg-spotify-hover rounded transition-all" href="{{ route('shop.customers.account.profile.index') }}">
                            @lang('shop::app.components.layouts.header.desktop.bottom.profile')
                        </a>
                        <a class="px-3 py-2 text-sm text-spotify-text-gray hover:text-white hover:bg-spotify-hover rounded transition-all" href="{{ route('shop.customers.account.orders.index') }}">
                            @lang('shop::app.components.layouts.header.desktop.bottom.orders')
                        </a>
                        @auth('customer')
                            <x-shop::form method="DELETE" action="{{ route('shop.customer.session.destroy') }}" id="customerLogout" />
                            <a class="px-3 py-2 text-sm text-spotify-text-gray hover:text-white hover:bg-spotify-hover rounded transition-all" href="{{ route('shop.customer.session.destroy') }}" onclick="event.preventDefault(); document.getElementById('customerLogout').submit();">
                                @lang('shop::app.components.layouts.header.desktop.bottom.logout')
                            </a>
                        @endauth
                    </div>
                </x-slot:content>
            @endauth
        </x-shop::dropdown>

        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.profile.after') !!}
    </div>
</div>

{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.after') !!}
