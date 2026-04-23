<div class="flex min-h-[64px] w-full justify-between items-center px-8">
    <!-- Left Navigation Section -->
    <div class="flex items-center gap-4">
        <div class="flex gap-2">
            <button class="w-8 h-8 rounded-full bg-spotify-black/40 flex items-center justify-center text-white hover:bg-spotify-black/60 transition-all">
                <span class="icon-arrow-left"></span>
            </button>
            <button class="w-8 h-8 rounded-full bg-spotify-black/40 flex items-center justify-center text-white hover:bg-spotify-black/60 transition-all">
                <span class="icon-arrow-right"></span>
            </button>
        </div>
    </div>

    <!-- Right Navigation Section -->
    <div class="flex items-center gap-x-4">
        <!-- Search Bar -->
        <div class="relative w-[300px]">
            <form action="{{ route('shop.search.index') }}" role="search">
                <div class="icon-search absolute top-2.5 left-4 text-spotify-text-gray"></div>
                <input
                    type="text"
                    name="query"
                    value="{{ request('query') }}"
                    class="w-full bg-spotify-card border-0 rounded-full py-2 pl-12 pr-4 text-sm text-white placeholder-spotify-text-gray focus:ring-1 focus:ring-white transition-all hover:bg-spotify-hover"
                    placeholder="@lang('shop::app.components.layouts.header.desktop.bottom.search-text')"
                >
            </form>
        </div>

        <!-- User Profile Dropdown -->
        <x-shop::dropdown position="bottom-{{ core()->getCurrentLocale()->direction === 'ltr' ? 'right' : 'left' }}">
            <x-slot:toggle>
                <div class="w-8 h-8 rounded-full bg-spotify-card flex items-center justify-center cursor-pointer hover:scale-105 transition-transform overflow-hidden">
                    @auth('customer')
                        <span class="text-white text-xs font-bold">{{ substr(auth()->guard('customer')->user()->first_name, 0, 1) }}</span>
                    @else
                        <span class="icon-users text-white"></span>
                    @endauth
                </div>
            </x-slot>

            @guest('customer')
                <x-slot:content>
                    <div class="flex flex-col p-1">
                        <a href="{{ route('shop.customer.session.create') }}" class="px-4 py-3 text-sm text-white hover:bg-spotify-hover rounded-sm font-bold">@lang('shop::app.components.layouts.header.desktop.bottom.sign-in')</a>
                        <a href="{{ route('shop.customers.register.index') }}" class="px-4 py-3 text-sm text-spotify-text-gray hover:bg-spotify-hover rounded-sm font-bold">@lang('shop::app.components.layouts.header.desktop.bottom.sign-up')</a>
                    </div>
                </x-slot>
            @endguest

            @auth('customer')
                <x-slot:content class="!p-0 bg-spotify-card border border-spotify-hover shadow-xl">
                    <div class="flex flex-col p-1 w-48">
                        <a href="{{ route('shop.customers.account.profile.index') }}" class="px-4 py-3 text-sm text-white hover:bg-spotify-hover rounded-sm">@lang('shop::app.components.layouts.header.desktop.bottom.profile')</a>
                        <a href="{{ route('shop.customers.account.orders.index') }}" class="px-4 py-3 text-sm text-white hover:bg-spotify-hover rounded-sm">@lang('shop::app.components.layouts.header.desktop.bottom.orders')</a>
                        <div class="h-[1px] bg-spotify-hover my-1"></div>
                        <x-shop::form method="DELETE" action="{{ route('shop.customer.session.destroy') }}" id="customerLogout" />
                        <a href="#" onclick="event.preventDefault(); document.getElementById('customerLogout').submit();" class="px-4 py-3 text-sm text-white hover:bg-spotify-hover rounded-sm">@lang('shop::app.components.layouts.header.desktop.bottom.logout')</a>
                    </div>
                </x-slot>
            @endauth
        </x-shop::dropdown>
    </div>
</div>
