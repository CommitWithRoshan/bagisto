<div class="flex items-center justify-between px-4 py-3 bg-spotify-surface/80 backdrop-blur-md lg:hidden">
    <div class="flex items-center gap-4">
        <v-mobile-category>
            <span class="icon-hamburger text-2xl text-white"></span>
        </v-mobile-category>

        <a href="{{ route('shop.home.index') }}">
            <img src="{{ core()->getCurrentChannel()->logo_url ?? bagisto_asset('images/logo.svg') }}" class="h-6" alt="Logo">
        </a>
    </div>

    <div class="flex items-center gap-4">
        <a href="{{ route('shop.search.index') }}" class="text-white">
            <span class="icon-search text-2xl"></span>
        </a>

        @guest('customer')
            <a href="{{ route('shop.customer.session.create') }}" class="text-white font-bold text-sm">
                @lang('shop::app.components.layouts.header.desktop.bottom.sign-in')
            </a>
        @endguest

        @auth('customer')
            <a href="{{ route('shop.customers.account.profile.index') }}" class="text-white">
                <span class="icon-users text-2xl"></span>
            </a>
        @endauth
    </div>
</div>
