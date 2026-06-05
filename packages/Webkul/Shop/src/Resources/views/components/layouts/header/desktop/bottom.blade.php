{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.before') !!}

<div class="flex h-16 w-full items-center justify-between px-6 bg-transparent">
    <!-- Left: Navigation Arrows -->
    <div class="flex items-center gap-x-4">
        <button
            class="w-8 h-8 flex items-center justify-center rounded-full bg-spotify-black/40 text-white hover:bg-spotify-black/60 transition-all"
            onclick="window.history.back()"
        >
            <span class="icon-arrow-left text-xl"></span>
        </button>
        <button
            class="w-8 h-8 flex items-center justify-center rounded-full bg-spotify-black/40 text-white hover:bg-spotify-black/60 transition-all"
            onclick="window.history.forward()"
        >
            <span class="icon-arrow-right text-xl"></span>
        </button>

        <!-- Search Bar (Spotify Style) -->
        <div class="relative ml-2">
            <form
                action="{{ route('shop.search.index') }}"
                class="flex items-center group"
                role="search"
            >
                <div class="absolute left-3 flex items-center pointer-events-none text-spotify-text-gray group-focus-within:text-white transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>

                <input
                    type="text"
                    name="query"
                    value="{{ request('query') }}"
                    class="block w-80 py-2.5 pl-10 pr-4 text-sm font-medium text-white transition-all border border-transparent rounded-full bg-spotify-hover hover:bg-spotify-hover/80 focus:bg-spotify-hover focus:ring-2 focus:ring-white outline-none"
                    placeholder="@lang('shop::app.components.layouts.header.desktop.bottom.search-text')"
                    aria-label="@lang('shop::app.components.layouts.header.desktop.bottom.search-text')"
                    required
                >
            </form>
        </div>
    </div>

    <!-- Right: Auth & Utility -->
    <div class="flex items-center gap-x-6">
        <!-- Locale/Currency Switcher (Simplified for Spotify Header) -->
        <div class="flex items-center gap-x-4">
            <x-shop::layouts.header.desktop.top />
        </div>

        <div class="flex items-center gap-x-4">
            @guest('customer')
                <a
                    href="{{ route('shop.customers.register.index') }}"
                    class="text-spotify-text-gray hover:text-white transition-all font-bold text-sm"
                >
                    @lang('shop::app.components.layouts.header.desktop.bottom.sign-up')
                </a>

                <a
                    href="{{ route('shop.customer.session.create') }}"
                    class="bg-white text-black px-8 py-3 rounded-full font-bold hover:scale-105 transition-all text-sm"
                >
                    @lang('shop::app.components.layouts.header.desktop.bottom.sign-in')
                </a>
            @endguest

            @auth('customer')
                <div class="flex items-center gap-x-4">
                    @if(core()->getConfigData('catalog.products.settings.compare_option'))
                        <a href="{{ route('shop.compare.index') }}" class="text-spotify-text-gray hover:text-white transition-all">
                            <span class="icon-compare text-2xl"></span>
                        </a>
                    @endif

                    @if(core()->getConfigData('sales.checkout.shopping_cart.cart_page'))
                        @include('shop::checkout.cart.mini-cart')
                    @endif

                    <x-shop::dropdown position="bottom-{{ core()->getCurrentLocale()->direction === 'ltr' ? 'right' : 'left' }}">
                        <x-slot:toggle>
                            <button class="w-8 h-8 rounded-full bg-spotify-black flex items-center justify-center text-white hover:scale-105 transition-all overflow-hidden border border-spotify-hover">
                                @if (auth()->guard('customer')->user()->image)
                                    <img src="{{ auth()->guard('customer')->user()->image_url }}" class="w-full h-full object-cover" />
                                @else
                                    <span class="icon-users text-xl"></span>
                                @endif
                            </button>
                        </x-slot>

                        <x-slot:content class="bg-spotify-hover border-none shadow-xl min-w-[200px] p-1">
                            <div class="flex flex-col">
                                <a href="{{ route('shop.customers.account.profile.index') }}" class="px-3 py-2.5 text-sm text-spotify-text-gray hover:text-white hover:bg-white/10 rounded transition-all flex items-center justify-between">
                                    @lang('shop::app.components.layouts.header.desktop.bottom.profile')
                                    <span class="icon-arrow-right text-xs"></span>
                                </a>
                                <a href="{{ route('shop.customers.account.orders.index') }}" class="px-3 py-2.5 text-sm text-spotify-text-gray hover:text-white hover:bg-white/10 rounded transition-all">
                                    @lang('shop::app.components.layouts.header.desktop.bottom.orders')
                                </a>
                                <div class="h-px bg-white/10 my-1 mx-1"></div>
                                <form method="POST" action="{{ route('shop.customer.session.destroy') }}" id="customerLogout">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full text-left px-3 py-2.5 text-sm text-spotify-text-gray hover:text-white hover:bg-white/10 rounded transition-all">
                                        @lang('shop::app.components.layouts.header.desktop.bottom.logout')
                                    </button>
                                </form>
                            </div>
                        </x-slot>
                    </x-shop::dropdown>
                </div>
            @endauth
        </div>
    </div>
</div>

{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.after') !!}
