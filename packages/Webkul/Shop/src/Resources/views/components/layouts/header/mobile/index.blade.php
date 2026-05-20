{!! view_render_event('bagisto.shop.components.layouts.header.mobile.before') !!}

<div class="flex items-center justify-between px-4 h-16 bg-spotify-surface/80 backdrop-blur-md lg:hidden">
    <div class="flex items-center gap-4">
        <button
            class="text-white text-2xl"
            @click="$refs.drawer.open()"
        >
            <span class="icon-hamburger"></span>
        </button>

        <a href="{{ route('shop.home.index') }}">
            <img
                src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}"
                width="100"
                height="22"
                alt="{{ config('app.name') }}"
                class="brightness-0 invert"
            >
        </a>
    </div>

    <div class="flex items-center gap-4">
        <a href="{{ route('shop.search.index') }}" class="text-white text-2xl">
            <span class="icon-search"></span>
        </a>

        @auth('customer')
            <a href="{{ route('shop.customers.account.profile.index') }}" class="w-8 h-8 bg-spotify-green rounded-full flex items-center justify-center text-black font-bold text-xs">
                {{ substr(auth()->guard('customer')->user()->first_name, 0, 1) }}
            </a>
        @else
            <a href="{{ route('shop.customer.session.create') }}" class="text-white text-2xl">
                <span class="icon-users"></span>
            </a>
        @endauth
    </div>

    <!-- Mobile Navigation Drawer -->
    <x-shop::drawer
        position="left"
        width="80%"
        ref="drawer"
    >
        <x-slot:header>
            <div class="flex items-center justify-between px-4 py-2 border-b border-gray-100">
                <img
                    src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}"
                    width="100"
                    height="22"
                    alt="{{ config('app.name') }}"
                >
            </div>
        </x-slot>

        <x-slot:content>
            <div class="flex flex-col p-4 gap-6">
                <a href="{{ route('shop.home.index') }}" class="flex items-center gap-4 text-lg font-bold">
                    <span class="icon-heart-fill"></span>
                    @lang('shop::app.customers.account.home')
                </a>

                <div class="border-t border-gray-100 pt-6">
                    <p class="text-sm font-bold text-gray-500 uppercase mb-4">Categories</p>
                    <v-mobile-category></v-mobile-category>
                </div>
            </div>
        </x-slot>
    </x-shop::drawer>
</div>

{!! view_render_event('bagisto.shop.components.layouts.header.mobile.after') !!}
