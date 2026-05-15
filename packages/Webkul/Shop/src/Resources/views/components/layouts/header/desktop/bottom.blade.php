{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.before') !!}

<header class="sticky top-0 z-20 bg-spotify-surface/80 backdrop-blur-md px-6 py-4 flex items-center justify-between gap-4">
    <!-- Navigation Buttons -->
    <div class="flex items-center gap-2">
        <button class="bg-black/40 text-white p-2 rounded-full hover:bg-black/60 transition-colors">
            <span class="icon-arrow-left text-xl"></span>
        </button>
        <button class="bg-black/40 text-white p-2 rounded-full hover:bg-black/60 transition-colors">
            <span class="icon-arrow-right text-xl"></span>
        </button>
    </div>

    <!-- Search Bar (Compact) -->
    <div class="flex-1 max-w-md relative group">
        <form action="{{ route('shop.search.index') }}" role="search">
            <div class="icon-search absolute left-4 top-1/2 -translate-y-1/2 text-spotify-text-gray group-focus-within:text-white transition-colors"></div>
            <input
                type="text"
                name="query"
                placeholder="@lang('shop::app.components.layouts.header.desktop.bottom.search-text')"
                class="w-full bg-spotify-hover text-white pl-12 pr-4 py-2.5 rounded-full border border-transparent focus:border-white/20 outline-none text-sm transition-all"
                value="{{ request('query') }}"
            >
        </form>
    </div>

    <!-- Action Icons -->
    <div class="flex items-center gap-4">
        @if(core()->getConfigData('catalog.products.settings.compare_option'))
            <a href="{{ route('shop.compare.index') }}" class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-compare text-2xl"></span>
            </a>
        @endif

        @if(core()->getConfigData('sales.checkout.shopping_cart.cart_page'))
            @include('shop::checkout.cart.mini-cart')
        @endif

        <x-shop::dropdown position="bottom-{{ core()->getCurrentLocale()->direction === 'ltr' ? 'right' : 'left' }}">
            <x-slot:toggle>
                <div class="bg-black/40 p-1 rounded-full flex items-center gap-2 hover:bg-black/60 transition-colors cursor-pointer border border-transparent hover:border-white/10">
                    <div class="w-7 h-7 bg-spotify-green rounded-full flex items-center justify-center text-black font-bold text-xs">
                        {{ auth()->guard('customer')->check() ? strtoupper(substr(auth()->guard('customer')->user()->first_name, 0, 1)) : 'G' }}
                    </div>
                </div>
            </x-slot>

            @guest('customer')
                <x-slot:content>
                    <div class="p-1">
                        <a href="{{ route('shop.customer.session.create') }}" class="block px-4 py-3 text-sm font-bold text-white hover:bg-spotify-hover rounded transition-colors">
                            @lang('shop::app.components.layouts.header.desktop.bottom.sign-in')
                        </a>
                        <a href="{{ route('shop.customers.register.index') }}" class="block px-4 py-3 text-sm font-bold text-white hover:bg-spotify-hover rounded transition-colors">
                            @lang('shop::app.components.layouts.header.desktop.bottom.sign-up')
                        </a>
                    </div>
                </x-slot>
            @endguest

            @auth('customer')
                <x-slot:content>
                    <div class="p-1">
                        <a href="{{ route('shop.customers.account.profile.index') }}" class="block px-4 py-2 text-sm text-white hover:bg-spotify-hover rounded transition-colors">
                            @lang('shop::app.components.layouts.header.desktop.bottom.profile')
                        </a>
                        <a href="{{ route('shop.customers.account.orders.index') }}" class="block px-4 py-2 text-sm text-white hover:bg-spotify-hover rounded transition-colors">
                            @lang('shop::app.components.layouts.header.desktop.bottom.orders')
                        </a>
                        <div class="h-px bg-white/10 my-1"></div>
                        <x-shop::form method="DELETE" action="{{ route('shop.customer.session.destroy') }}" id="customerLogout" />
                        <a href="#" onclick="event.preventDefault(); document.getElementById('customerLogout').submit();" class="block px-4 py-2 text-sm text-white hover:bg-spotify-hover rounded transition-colors">
                            @lang('shop::app.components.layouts.header.desktop.bottom.logout')
                        </a>
                    </div>
                </x-slot>
            @endauth
        </x-shop::dropdown>
    </div>
</header>

{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.after') !!}
