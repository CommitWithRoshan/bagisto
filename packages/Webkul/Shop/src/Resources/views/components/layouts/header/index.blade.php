{!! view_render_event('bagisto.shop.layout.header.before') !!}

<header class="sticky top-0 z-10 bg-spotify-surface/80 backdrop-blur-md px-6 py-4 flex items-center justify-between">
    <div class="flex items-center gap-4">
        <!-- Navigation Buttons -->
        <div class="flex items-center gap-2 max-md:hidden">
            <button class="bg-black/40 text-white w-8 h-8 rounded-full flex items-center justify-center hover:bg-black/60 transition-colors">
                <span class="icon-arrow-left"></span>
            </button>
            <button class="bg-black/40 text-white w-8 h-8 rounded-full flex items-center justify-center hover:bg-black/60 transition-colors">
                <span class="icon-arrow-right"></span>
            </button>
        </div>

        <!-- Search Bar -->
        <div class="relative w-96 max-md:w-full">
            <form action="{{ route('shop.search.index') }}" class="relative group">
                <span class="icon-search absolute left-4 top-1/2 -translate-y-1/2 text-spotify-text-gray group-hover:text-white transition-colors"></span>
                <input
                    type="text"
                    name="query"
                    value="{{ request('query') }}"
                    placeholder="What do you want to play?"
                    class="w-full bg-spotify-hover text-white rounded-full py-3 px-12 text-sm border-none focus:ring-2 focus:ring-white transition-all placeholder:text-spotify-text-gray"
                >
            </form>
        </div>
    </div>

    <div class="flex items-center gap-4">
        <!-- User Menu -->
        <x-shop::dropdown position="bottom-{{ core()->getCurrentLocale()->direction === 'ltr' ? 'right' : 'left' }}">
            <x-slot:toggle>
                <button class="bg-black/40 hover:bg-black/60 rounded-full p-1 flex items-center gap-2 transition-colors pr-3">
                    <div class="w-7 h-7 rounded-full bg-spotify-card flex items-center justify-center overflow-hidden">
                        <span class="icon-users text-white"></span>
                    </div>
                    <span class="text-white text-sm font-bold max-md:hidden">
                        @auth('customer')
                            {{ auth()->guard('customer')->user()->first_name }}
                        @else
                            Guest
                        @endauth
                    </span>
                    <span class="icon-arrow-down text-white text-xs"></span>
                </button>
            </x-slot>

            <x-slot:content class="bg-spotify-card border-none shadow-xl min-w-[200px]">
                @guest('customer')
                    <div class="p-1">
                        <a href="{{ route('shop.customer.session.create') }}" class="flex items-center justify-between px-3 py-3 text-white hover:bg-spotify-hover rounded-sm transition-colors font-medium">
                            @lang('shop::app.components.layouts.header.desktop.bottom.sign-in')
                        </a>
                        <a href="{{ route('shop.customers.register.index') }}" class="flex items-center justify-between px-3 py-3 text-white hover:bg-spotify-hover rounded-sm transition-colors font-medium border-t border-spotify-hover">
                            @lang('shop::app.components.layouts.header.desktop.bottom.sign-up')
                        </a>
                    </div>
                @endguest

                @auth('customer')
                    <div class="p-1">
                        <a href="{{ route('shop.customers.account.profile.index') }}" class="flex items-center justify-between px-3 py-3 text-white hover:bg-spotify-hover rounded-sm transition-colors font-medium">
                            Account
                        </a>
                        <a href="{{ route('shop.customers.account.orders.index') }}" class="flex items-center justify-between px-3 py-3 text-white hover:bg-spotify-hover rounded-sm transition-colors font-medium">
                            Orders
                        </a>

                        <x-shop::form
                            method="DELETE"
                            action="{{ route('shop.customer.session.destroy') }}"
                            id="customerLogout"
                        />
                        <a
                            href="{{ route('shop.customer.session.destroy') }}"
                            onclick="event.preventDefault(); document.getElementById('customerLogout').submit();"
                            class="flex items-center justify-between px-3 py-3 text-white hover:bg-spotify-hover rounded-sm transition-colors font-medium border-t border-spotify-hover"
                        >
                            Log out
                        </a>
                    </div>
                @endauth
            </x-slot>
        </x-shop::dropdown>
    </div>
</header>

{!! view_render_event('bagisto.shop.layout.header.after') !!}
