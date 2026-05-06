<div class="flex items-center justify-between px-4 py-3 shadow-sm lg:hidden bg-spotify-surface/80 backdrop-blur-md">
    <!-- Left Navigation -->
    <div class="flex items-center gap-x-1.5">
        <v-mobile-drawer></v-mobile-drawer>

        <a href="{{ route('shop.home.index') }}" class="max-h-[30px]">
            <img src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}" alt="{{ config('app.name') }}" class="h-6 w-auto">
        </a>
    </div>

    <!-- Right Navigation -->
    <div class="flex items-center gap-x-4">
        <a href="{{ route('shop.search.index') }}" class="text-white">
            <span class="icon-search text-2xl"></span>
        </a>

        @if(core()->getConfigData('sales.checkout.shopping_cart.cart_page'))
            @include('shop::checkout.cart.mini-cart')
        @endif

        @guest('customer')
            <a href="{{ route('shop.customer.session.create') }}" class="text-white">
                <span class="icon-users text-2xl"></span>
            </a>
        @endguest

        @auth('customer')
            <a href="{{ route('shop.customers.account.index') }}" class="text-white">
                <span class="icon-users text-2xl"></span>
            </a>
        @endauth
    </div>
</div>

@pushOnce('scripts')
    <script type="text/x-template" id="v-mobile-drawer-template">
        <x-shop::drawer position="left" width="280px">
            <x-slot:toggle>
                <span class="text-2xl cursor-pointer icon-hamburger text-white"></span>
            </x-slot>

            <x-slot:header class="bg-spotify-black border-none">
                <div class="flex items-center justify-between">
                    <a href="{{ route('shop.home.index') }}">
                        <img src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}" alt="{{ config('app.name') }}" class="h-6">
                    </a>
                </div>
            </x-slot>

            <x-slot:content class="!p-0 bg-spotify-black h-full">
                <div class="flex flex-col gap-1 p-2">
                    <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 p-3 text-white font-bold rounded hover:bg-white/10">
                        <span class="icon-heart-fill text-2xl"></span>
                        @lang('shop::app.customers.account.home')
                    </a>

                    <a href="{{ route('shop.search.index') }}" class="flex items-center gap-4 p-3 text-white font-bold rounded hover:bg-white/10">
                        <span class="icon-search text-2xl"></span>
                        @lang('shop::app.components.layouts.header.desktop.bottom.search')
                    </a>

                    <div class="h-px bg-white/10 my-2"></div>

                    @guest('customer')
                        <a href="{{ route('shop.customer.session.create') }}" class="p-3 text-white font-medium hover:bg-white/10 rounded">@lang('shop::app.components.layouts.header.desktop.bottom.sign-in')</a>
                        <a href="{{ route('shop.customers.register.index') }}" class="p-3 text-white font-medium hover:bg-white/10 rounded">@lang('shop::app.components.layouts.header.desktop.bottom.sign-up')</a>
                    @endguest

                    @auth('customer')
                         <a href="{{ route('shop.customers.account.profile.index') }}" class="p-3 text-white font-medium hover:bg-white/10 rounded">@lang('shop::app.components.layouts.header.desktop.bottom.profile')</a>
                         <a href="{{ route('shop.customers.account.orders.index') }}" class="p-3 text-white font-medium hover:bg-white/10 rounded">@lang('shop::app.components.layouts.header.desktop.bottom.orders')</a>
                    @endauth
                </div>
            </x-slot>
        </x-shop::drawer>
    </script>

    <script type="module">
        app.component('v-mobile-drawer', {
            template: '#v-mobile-drawer-template'
        });
    </script>
@endPushOnce
