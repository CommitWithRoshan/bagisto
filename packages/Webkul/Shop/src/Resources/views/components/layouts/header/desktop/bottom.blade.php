{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.before') !!}

<div class="flex h-[64px] w-full justify-between items-center px-8 border-none">
    <!-- Navigation Buttons -->
    <div class="flex items-center gap-x-4">
        <button class="flex items-center justify-center w-8 h-8 rounded-full bg-spotify-black text-white hover:bg-spotify-hover transition-all">
            <span class="icon-arrow-left text-xl"></span>
        </button>
        <button class="flex items-center justify-center w-8 h-8 rounded-full bg-spotify-black text-white hover:bg-spotify-hover transition-all">
            <span class="icon-arrow-right text-xl"></span>
        </button>
    </div>

    <!-- Right Navigation Section -->
    <div class="flex items-center gap-x-6">
        <!-- Search Bar -->
        <div class="relative w-full max-w-[364px]">
            <form action="{{ route('shop.search.index') }}" class="flex items-center" role="search">
                <div class="icon-search pointer-events-none absolute top-1/2 -translate-y-1/2 flex items-center text-xl text-spotify-text-gray ltr:left-3 rtl:right-3"></div>
                <input
                    type="text"
                    name="query"
                    value="{{ request('query') }}"
                    class="block w-full py-2.5 text-sm font-medium text-white transition-all border border-white/5 rounded-full bg-spotify-card px-11 hover:bg-spotify-hover focus:bg-spotify-hover outline-none"
                    placeholder="@lang('shop::app.components.layouts.header.desktop.bottom.search-text')"
                >
            </form>
        </div>

        <!-- Language & Currency -->
        <div class="flex items-center gap-4 border-r border-white/10 pr-6">
            <x-shop::layouts.header.desktop.top />
        </div>

        <!-- Action Icons -->
        <div class="flex items-center gap-x-5">
            @if(core()->getConfigData('catalog.products.settings.compare_option'))
                <a href="{{ route('shop.compare.index') }}" class="text-spotify-text-gray hover:text-white transition-colors">
                    <span class="text-2xl icon-compare"></span>
                </a>
            @endif

            @if(core()->getConfigData('sales.checkout.shopping_cart.cart_page'))
                @include('shop::checkout.cart.mini-cart')
            @endif

            <x-shop::dropdown position="bottom-{{ core()->getCurrentLocale()->direction === 'ltr' ? 'right' : 'left' }}">
                <x-slot:toggle>
                    <span class="inline-block text-2xl cursor-pointer icon-users text-spotify-text-gray hover:text-white transition-colors" role="button"></span>
                </x-slot>

                @guest('customer')
                    <x-slot:content class="bg-spotify-card border-white/10">
                        <div class="grid gap-2.5 p-4">
                            <p class="text-white font-bold text-sm">@lang('shop::app.components.layouts.header.desktop.bottom.welcome-guest')</p>
                            <div class="flex flex-col gap-2 mt-2">
                                <a href="{{ route('shop.customer.session.create') }}" class="text-center py-2 rounded-full font-bold bg-white text-black hover:scale-105 transition-transform text-sm">
                                    @lang('shop::app.components.layouts.header.desktop.bottom.sign-in')
                                </a>
                            </div>
                        </div>
                    </x-slot:content>
                @endguest
            </x-shop::dropdown>
        </div>
    </div>
</div>

{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.after') !!}
