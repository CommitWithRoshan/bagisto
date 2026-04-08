{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.before') !!}

<div class="flex min-h-[64px] w-full justify-between items-center px-8 bg-spotify-surface sticky top-0 z-20">
    <!-- Navigation Arrows and Search -->
    <div class="flex items-center gap-4 flex-1">
        <div class="flex gap-2 mr-4">
            <button class="w-8 h-8 rounded-full bg-spotify-black flex items-center justify-center text-white opacity-60 cursor-not-allowed">
                <span class="icon-arrow-left"></span>
            </button>
            <button class="w-8 h-8 rounded-full bg-spotify-black flex items-center justify-center text-white opacity-60 cursor-not-allowed">
                <span class="icon-arrow-right"></span>
            </button>
        </div>

        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.search_bar.before') !!}

        <!-- Search Bar Container -->
        <div class="relative w-full max-w-[360px]">
            <form
                action="{{ route('shop.search.index') }}"
                class="flex items-center"
                role="search"
            >
                <div class="icon-search pointer-events-none absolute left-3 flex items-center text-gray-400 text-lg"></div>

                <input
                    type="text"
                    name="query"
                    value="{{ request('query') }}"
                    class="block w-full py-2.5 px-10 text-sm font-medium text-white transition-all border-none rounded-full bg-spotify-hover hover:bg-zinc-800 focus:bg-zinc-800 outline-none placeholder:text-gray-400"
                    minlength="{{ core()->getConfigData('catalog.products.search.min_query_length') }}"
                    maxlength="{{ core()->getConfigData('catalog.products.search.max_query_length') }}"
                    placeholder="@lang('shop::app.components.layouts.header.desktop.bottom.search-text')"
                    aria-label="@lang('shop::app.components.layouts.header.desktop.bottom.search-text')"
                    required
                >
            </form>
        </div>

        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.search_bar.after') !!}
    </div>

    <!-- Right Navigation Links -->
    <div class="flex items-center gap-6">
        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.compare.before') !!}

        <!-- Compare -->
        @if(core()->getConfigData('catalog.products.settings.compare_option'))
            <a
                href="{{ route('shop.compare.index') }}"
                aria-label="@lang('shop::app.components.layouts.header.desktop.bottom.compare')"
                class="text-gray-400 hover:text-white transition-all text-2xl"
            >
                <span class="icon-compare"></span>
            </a>
        @endif

        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.mini_cart.before') !!}

        <!-- Mini cart -->
        @if(core()->getConfigData('sales.checkout.shopping_cart.cart_page'))
            <div class="text-gray-400 hover:text-white transition-all scale-110">
                @include('shop::checkout.cart.mini-cart')
            </div>
        @endif

        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.profile.before') !!}

        <!-- user profile -->
        <x-shop::dropdown position="bottom-right">
            <x-slot:toggle>
                <div class="w-8 h-8 rounded-full bg-spotify-black flex items-center justify-center text-gray-400 hover:text-white transition-all cursor-pointer border border-transparent hover:border-gray-500">
                    <span class="icon-users text-xl"></span>
                </div>
            </x-slot>

            @guest('customer')
                <x-slot:content class="!bg-spotify-card !border-none shadow-2xl !p-1 w-48">
                    <div class="flex flex-col">
                        <a href="{{ route('shop.customer.session.create') }}" class="px-3 py-2 text-sm font-medium text-gray-200 hover:bg-spotify-hover rounded">
                            @lang('shop::app.components.layouts.header.desktop.bottom.sign-in')
                        </a>
                        <a href="{{ route('shop.customers.register.index') }}" class="px-3 py-2 text-sm font-medium text-gray-200 hover:bg-spotify-hover rounded">
                            @lang('shop::app.components.layouts.header.desktop.bottom.sign-up')
                        </a>
                    </div>
                </x-slot>
            @endguest

            @auth('customer')
                <x-slot:content class="!bg-spotify-card !border-none shadow-2xl !p-1 w-48">
                    <div class="flex flex-col">
                        <div class="px-3 py-2 text-xs font-bold text-gray-500 uppercase">
                            @lang('shop::app.components.layouts.header.desktop.bottom.welcome')’ {{ auth()->guard('customer')->user()->first_name }}
                        </div>
                        <a href="{{ route('shop.customers.account.profile.index') }}" class="px-3 py-2 text-sm font-medium text-gray-200 hover:bg-spotify-hover rounded">
                            @lang('shop::app.components.layouts.header.desktop.bottom.profile')
                        </a>
                        <a href="{{ route('shop.customers.account.orders.index') }}" class="px-3 py-2 text-sm font-medium text-gray-200 hover:bg-spotify-hover rounded">
                            @lang('shop::app.components.layouts.header.desktop.bottom.orders')
                        </a>

                        <div class="h-px bg-zinc-800 my-1"></div>

                        <x-shop::form method="DELETE" action="{{ route('shop.customer.session.destroy') }}" id="customerLogout" />
                        <a href="{{ route('shop.customer.session.destroy') }}" class="px-3 py-2 text-sm font-medium text-gray-200 hover:bg-spotify-hover rounded" onclick="event.preventDefault(); document.getElementById('customerLogout').submit();">
                            @lang('shop::app.components.layouts.header.desktop.bottom.logout')
                        </a>
                    </div>
                </x-slot>
            @endauth
        </x-shop::dropdown>

        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.profile.after') !!}
    </div>
</div>

{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.after') !!}
