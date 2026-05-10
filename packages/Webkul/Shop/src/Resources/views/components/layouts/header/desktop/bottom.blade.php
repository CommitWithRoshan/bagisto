{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.before') !!}

<div class="flex w-full items-center justify-between px-[32px] py-4">
    <!-- Left: Navigation buttons -->
    <div class="flex items-center gap-4">
        <button class="w-8 h-8 flex items-center justify-center bg-black/40 rounded-full hover:bg-black/60 transition-colors">
            <span class="icon-arrow-left text-white"></span>
        </button>
        <button class="w-8 h-8 flex items-center justify-center bg-black/40 rounded-full hover:bg-black/60 transition-colors">
            <span class="icon-arrow-right text-white"></span>
        </button>

        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.search_bar.before') !!}
        <!-- Search Bar (Spotify style) -->
        <div class="relative ml-4">
            <form action="{{ route('shop.search.index') }}" class="flex items-center">
                <span class="icon-search absolute left-3 text-spotify-text-gray text-xl"></span>
                <input
                    type="text"
                    name="query"
                    value="{{ request('query') }}"
                    placeholder="@lang('shop::app.components.layouts.header.desktop.bottom.search-text')"
                    class="bg-spotify-hover text-white text-sm rounded-full py-2.5 pl-10 pr-4 w-[350px] focus:ring-2 focus:ring-white outline-none border-none placeholder:text-spotify-text-gray"
                >
                @if (core()->getConfigData('catalog.products.settings.image_search'))
                    <div class="absolute right-3 top-1/2 -translate-y-1/2">
                        @include('shop::search.images.index')
                    </div>
                @endif
            </form>
        </div>
        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.search_bar.after') !!}
    </div>

    <!-- Right: Auth & Cart -->
    <div class="flex items-center gap-6">
        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.compare.before') !!}
        <!-- Compare -->
        @if(core()->getConfigData('catalog.products.settings.compare_option'))
            <a href="{{ route('shop.compare.index') }}" class="text-spotify-text-gray hover:text-white transition-colors">
                <span class="icon-compare text-2xl"></span>
            </a>
        @endif
        {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.compare.after') !!}

        @guest('customer')
            {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.sign_up_button.before') !!}
            <a href="{{ route('shop.customers.register.index') }}" class="text-spotify-text-gray font-bold hover:scale-105 hover:text-white transition-all">
                @lang('shop::app.components.layouts.header.desktop.bottom.sign-up')
            </a>
            {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.sign_up_button.after') !!}

            {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.sign_in_button.before') !!}
            <a href="{{ route('shop.customer.session.create') }}" class="bg-white text-black px-8 py-3 rounded-full font-bold hover:scale-105 transition-all">
                @lang('shop::app.components.layouts.header.desktop.bottom.sign-in')
            </a>
            {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.sign_in_button.after') !!}
        @endguest

        @auth('customer')
            <div class="flex items-center gap-4">
                {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.mini_cart.before') !!}
                <!-- Mini cart -->
                @include('shop::checkout.cart.mini-cart')
                {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.mini_cart.after') !!}

                {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.profile.before') !!}
                <!-- Profile Dropdown -->
                <x-shop::dropdown position="bottom-right">
                    <x-slot:toggle>
                        <button class="w-8 h-8 flex items-center justify-center bg-black/40 rounded-full hover:scale-105 transition-all">
                            <span class="icon-users text-white text-xl"></span>
                        </button>
                    </x-slot>

                    <x-slot:content class="!p-0 bg-spotify-hover border-none shadow-xl">
                        <div class="p-1 min-w-[200px]">
                            <a href="{{ route('shop.customers.account.profile.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-sm hover:bg-white/10 text-sm font-medium text-white">
                                <span>@lang('shop::app.components.layouts.header.desktop.bottom.profile')</span>
                                <span class="icon-arrow-right text-xs"></span>
                            </a>
                            <a href="{{ route('shop.customers.account.orders.index') }}" class="flex items-center px-3 py-2.5 rounded-sm hover:bg-white/10 text-sm font-medium text-white">
                                @lang('shop::app.components.layouts.header.desktop.bottom.orders')
                            </a>
                            @if (core()->getConfigData('customer.settings.wishlist.wishlist_option'))
                                <a href="{{ route('shop.customers.account.wishlist.index') }}" class="flex items-center px-3 py-2.5 rounded-sm hover:bg-white/10 text-sm font-medium text-white">
                                    @lang('shop::app.components.layouts.header.desktop.bottom.wishlist')
                                </a>
                            @endif
                            <div class="h-px bg-white/10 my-1"></div>
                            <x-shop::form method="DELETE" action="{{ route('shop.customer.session.destroy') }}" id="customerLogout" />
                            <a href="{{ route('shop.customer.session.destroy') }}"
                               onclick="event.preventDefault(); document.getElementById('customerLogout').submit();"
                               class="flex items-center px-3 py-2.5 rounded-sm hover:bg-white/10 text-sm font-medium text-white">
                                @lang('shop::app.components.layouts.header.desktop.bottom.logout')
                            </a>
                        </div>
                    </x-slot>
                </x-shop::dropdown>
                {!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.profile.after') !!}
            </div>
        @endauth
    </div>
</div>

{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.after') !!}
