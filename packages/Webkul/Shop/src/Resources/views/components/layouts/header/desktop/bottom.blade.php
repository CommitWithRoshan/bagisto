{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.before') !!}

<div class="flex h-16 w-full justify-between items-center px-8">
    <!-- Left Nagivation Section -->
    <div class="flex items-center gap-2">
        <button class="w-8 h-8 flex items-center justify-center bg-black/40 rounded-full text-white hover:bg-black/60 transition-colors">
            <span class="icon-arrow-left text-xl"></span>
        </button>
        <button class="w-8 h-8 flex items-center justify-center bg-black/40 rounded-full text-white hover:bg-black/60 transition-colors">
            <span class="icon-arrow-right text-xl"></span>
        </button>

        <div class="ml-4 relative group">
            <form action="{{ route('shop.search.index') }}" class="flex items-center">
                <div class="absolute left-3 text-spotify-text-gray group-focus-within:text-white transition-colors">
                    <span class="icon-search text-xl"></span>
                </div>
                <input
                    type="text"
                    name="query"
                    value="{{ request('query') }}"
                    class="bg-spotify-card border-none rounded-full py-2 pl-10 pr-4 w-80 text-sm text-white focus:ring-2 focus:ring-white transition-all placeholder:text-spotify-text-gray"
                    placeholder="@lang('shop::app.components.layouts.header.desktop.bottom.search-text')"
                >
            </form>
        </div>
    </div>

    <!-- Right Nagivation Section -->
    <div class="flex items-center gap-4">
        @guest('customer')
            <a href="{{ route('shop.customers.register.index') }}" class="text-spotify-text-gray font-bold hover:text-white hover:scale-105 transition-all px-4 py-2">
                @lang('shop::app.components.layouts.header.desktop.bottom.sign-up')
            </a>
            <a href="{{ route('shop.customer.session.create') }}" class="bg-white text-black font-bold px-8 py-3 rounded-full hover:scale-105 transition-all">
                @lang('shop::app.components.layouts.header.desktop.bottom.sign-in')
            </a>
        @endguest

        @auth('customer')
            <div class="flex items-center gap-4">
                <a href="{{ route('shop.checkout.cart.index') }}" class="relative w-8 h-8 flex items-center justify-center bg-black/40 rounded-full text-spotify-text-gray hover:text-white transition-colors">
                    <span class="icon-cart text-xl"></span>
                </a>

                <x-shop::dropdown position="bottom-{{ core()->getCurrentLocale()->direction === 'ltr' ? 'right' : 'left' }}">
                    <x-slot:toggle>
                        <button class="bg-black/40 p-1 pr-3 rounded-full flex items-center gap-2 hover:bg-spotify-hover transition-colors">
                            <div class="w-7 h-7 bg-spotify-green rounded-full flex items-center justify-center text-black font-bold text-xs">
                                {{ substr(auth()->guard('customer')->user()->first_name, 0, 1) }}
                            </div>
                            <span class="text-white text-sm font-bold truncate max-w-[100px]">
                                {{ auth()->guard('customer')->user()->first_name }}
                            </span>
                            <span class="icon-arrow-down text-white text-xs"></span>
                        </button>
                    </x-slot>

                    <x-slot:content class="!p-0 !bg-spotify-card !border-none !shadow-xl min-w-[200px]">
                        <div class="py-1">
                            <a href="{{ route('shop.customers.account.profile.index') }}" class="block px-4 py-3 text-sm text-spotify-text-gray hover:text-white hover:bg-white/10 transition-colors">
                                @lang('shop::app.components.layouts.header.desktop.bottom.profile')
                            </a>
                            <a href="{{ route('shop.customers.account.orders.index') }}" class="block px-4 py-3 text-sm text-spotify-text-gray hover:text-white hover:bg-white/10 transition-colors">
                                @lang('shop::app.components.layouts.header.desktop.bottom.orders')
                            </a>
                            <div class="border-t border-white/10 my-1"></div>
                            <x-shop::form
                                method="DELETE"
                                action="{{ route('shop.customer.session.destroy') }}"
                                id="customerLogout"
                            />
                            <a
                                href="{{ route('shop.customer.session.destroy') }}"
                                onclick="event.preventDefault(); document.getElementById('customerLogout').submit();"
                                class="block px-4 py-3 text-sm text-spotify-text-gray hover:text-white hover:bg-white/10 transition-colors"
                            >
                                @lang('shop::app.components.layouts.header.desktop.bottom.logout')
                            </a>
                        </div>
                    </x-slot>
                </x-shop::dropdown>
            </div>
        @endauth
    </div>
</div>

{!! view_render_event('bagisto.shop.components.layouts.header.desktop.bottom.after') !!}
